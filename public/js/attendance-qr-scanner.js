const registerAttendanceQrScanner = () => {
    window.Alpine.data('attendanceQrScanner', () => ({
        detector: null,
        frame: null,
        running: false,
        stream: null,
        status: 'Abre la cámara y apunta al código QR del usuario.',

        async start() {
            if (this.running) {
                return;
            }

            if (!('BarcodeDetector' in window)) {
                this.status = 'Este navegador no es compatible con la lectura QR. Usa una versión reciente de Chrome o Edge.';
                return;
            }

            if (!navigator.mediaDevices?.getUserMedia) {
                this.status = 'La cámara requiere una conexión segura (HTTPS) y permiso del navegador.';
                return;
            }

            this.running = true;

            try {
                this.detector = new BarcodeDetector({ formats: ['qr_code'] });
                this.stream = await navigator.mediaDevices.getUserMedia({
                    audio: false,
                    video: { facingMode: { ideal: 'environment' } },
                });
                this.$refs.video.srcObject = this.stream;
                await this.$refs.video.play();
                this.status = 'Buscando un código QR...';
                this.scan();
            } catch (error) {
                this.stop();
                this.status = `No se pudo abrir la cámara: ${error.message}`;
            }
        },

        async scan() {
            if (!this.running) {
                return;
            }

            try {
                const codes = await this.detector.detect(this.$refs.video);

                if (codes.length > 0) {
                    await this.submit(codes[0].rawValue);
                    return;
                }
            } catch (error) {
                this.stop();
                this.status = `No se pudo leer el código QR: ${error.message}`;
                return;
            }

            this.frame = requestAnimationFrame(() => this.scan());
        },

        async submit(code) {
            this.stop();
            this.status = 'Código leído; registrando movimiento...';

            try {
                const recorded = await this.$wire.recordQrAttendance(code);
                this.status = recorded
                    ? 'Movimiento registrado. Puedes escanear otro código.'
                    : 'No se registró el movimiento. Revisa el aviso.';
            } catch (error) {
                this.status = 'Ocurrió un error al registrar el movimiento. Revisa el aviso del sistema.';
            }
        },

        stop() {
            this.running = false;

            if (this.frame !== null) {
                cancelAnimationFrame(this.frame);
                this.frame = null;
            }

            this.stream?.getTracks().forEach((track) => track.stop());
            this.stream = null;
        },

        destroy() {
            this.stop();
        },
    }));
};

if (window.Alpine) {
    registerAttendanceQrScanner();
} else {
    document.addEventListener('alpine:init', registerAttendanceQrScanner, { once: true });
}

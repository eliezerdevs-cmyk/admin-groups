<div
    x-data="attendanceQrScanner"
    class="space-y-4"
>
    <p
        class="text-sm text-gray-600 dark:text-gray-300"
        x-text="status"
    ></p>

    <video
        x-ref="video"
        class="mx-auto max-h-96 w-full rounded-lg bg-black"
        playsinline
    ></video>

    <div class="flex justify-end gap-2">
        <x-filament::button
            type="button"
            color="primary"
            x-on:click="start()"
            x-bind:disabled="running"
        >
            Abrir cámara
        </x-filament::button>

        <x-filament::button
            type="button"
            color="gray"
            outlined
            x-on:click="stop()"
            x-bind:disabled="!running"
        >
            Detener
        </x-filament::button>
    </div>
</div>

<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            <span class="sr-only">Calendario de eventos</span>
        </x-slot>

        <style>
            .ec-calendar-wrapper {
                width: 100%;
                box-sizing: border-box;
            }

            .ec-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                margin-bottom: 1.5rem;
                flex-wrap: wrap;
            }

            .ec-month-title {
                margin: 0;
                font-family: Georgia, 'Times New Roman', Times, serif;
                font-size: 2.25rem;
                font-weight: 700;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                color: #0f172a;
                line-height: 1.1;
            }

            :is(.dark) .ec-month-title,
            .dark .ec-month-title {
                color: #f8fafc;
            }

            .ec-year-title {
                margin: 0;
                font-family: Georgia, 'Times New Roman', Times, serif;
                font-size: 2.25rem;
                font-weight: 400;
                color: #0f172a;
                line-height: 1.1;
            }

            :is(.dark) .ec-year-title,
            .dark .ec-year-title {
                color: #f8fafc;
            }

            .ec-month-picker-container {
                min-width: 180px;
                max-width: 240px;
                flex: 1 1 auto;
            }

            .ec-table-container {
                width: 100%;
                overflow-x: auto;
                background-color: #ffffff;
                border: 1.5px solid #94a3b8;
                border-radius: 6px;
                box-sizing: border-box;
            }

            :is(.dark) .ec-table-container,
            .dark .ec-table-container {
                background-color: #0f172a;
                border-color: #475569;
            }

            .ec-calendar-table {
                width: 100% !important;
                min-width: 750px;
                border-collapse: collapse !important;
                table-layout: fixed !important;
                margin: 0 !important;
            }

            .ec-weekday-header {
                width: 14.2857% !important;
                padding: 10px 4px !important;
                text-align: center !important;
                font-size: 0.8rem !important;
                font-weight: 600 !important;
                text-transform: capitalize !important;
                background-color: #dbeafe !important;
                color: #1e3a8a !important;
                border: 1px solid #94a3b8 !important;
                box-sizing: border-box;
            }

            :is(.dark) .ec-weekday-header,
            .dark .ec-weekday-header {
                background-color: #1e293b !important;
                color: #93c5fd !important;
                border-color: #475569 !important;
            }

            .ec-day-cell {
                width: 14.2857% !important;
                height: 110px !important;
                min-height: 110px !important;
                vertical-align: top !important;
                padding: 6px 8px !important;
                border: 1px solid #94a3b8 !important;
                position: relative !important;
                box-sizing: border-box;
                background-color: #ffffff;
                transition: background-color 0.15s ease;
            }

            :is(.dark) .ec-day-cell,
            .dark .ec-day-cell {
                background-color: #0f172a;
                border-color: #475569 !important;
            }

            .ec-day-cell.ec-other-month {
                background-color: #f8fafc !important;
                opacity: 0.55;
            }

            :is(.dark) .ec-day-cell.ec-other-month,
            .dark .ec-day-cell.ec-other-month {
                background-color: #090d16 !important;
                opacity: 0.35;
            }

            .ec-day-cell.ec-is-today {
                box-shadow: inset 0 0 0 2px #f59e0b;
                background-color: rgba(245, 158, 11, 0.05);
            }

            :is(.dark) .ec-day-cell.ec-is-today,
            .dark .ec-day-cell.ec-is-today {
                box-shadow: inset 0 0 0 2px #fbbf24;
                background-color: rgba(251, 191, 36, 0.08);
            }

            .ec-day-number-bar {
                display: flex;
                justify-content: flex-start;
                align-items: center;
                margin-bottom: 4px;
            }

            .ec-day-number {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 0.85rem;
                font-weight: 600;
                line-height: 1;
                color: #1e293b;
            }

            :is(.dark) .ec-day-number,
            .dark .ec-day-number {
                color: #e2e8f0;
            }

            .ec-other-month .ec-day-number {
                color: #94a3b8;
            }

            :is(.dark) .ec-other-month .ec-day-number,
            .dark .ec-other-month .ec-day-number {
                color: #64748b;
            }

            .ec-day-number.ec-today-number {
                background-color: #f59e0b;
                color: #ffffff !important;
                border-radius: 50%;
                width: 22px;
                height: 22px;
            }

            .ec-events-list {
                display: flex;
                flex-direction: column;
                gap: 3px;
                max-height: 72px;
                overflow-y: auto;
                overflow-x: hidden;
            }

            .ec-events-list::-webkit-scrollbar {
                width: 3px;
            }

            .ec-events-list::-webkit-scrollbar-thumb {
                background: #cbd5e1;
                border-radius: 3px;
            }

            :is(.dark) .ec-events-list::-webkit-scrollbar-thumb,
            .dark .ec-events-list::-webkit-scrollbar-thumb {
                background: #475569;
            }

            .ec-event-pill {
                display: block;
                width: 100%;
                text-align: left;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                font-size: 11px;
                font-weight: 500;
                padding: 2px 6px;
                border-radius: 4px;
                border: 1px solid rgba(245, 158, 11, 0.4);
                background-color: rgba(245, 158, 11, 0.15);
                color: #92400e;
                cursor: pointer;
                transition: all 0.15s ease;
                font-family: inherit;
                box-sizing: border-box;
            }

            .ec-event-pill:hover {
                background-color: rgba(245, 158, 11, 0.3);
                border-color: rgba(245, 158, 11, 0.7);
            }

            :is(.dark) .ec-event-pill,
            .dark .ec-event-pill {
                background-color: rgba(245, 158, 11, 0.2);
                color: #fcd34d;
                border-color: rgba(245, 158, 11, 0.35);
            }

            :is(.dark) .ec-event-pill:hover,
            .dark .ec-event-pill:hover {
                background-color: rgba(245, 158, 11, 0.35);
                border-color: rgba(245, 158, 11, 0.7);
            }

            .ec-event-details-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                gap: 1rem;
                font-size: 0.875rem;
                margin: 0;
            }

            .ec-detail-label {
                font-weight: 500;
                color: #64748b;
                margin-bottom: 0.25rem;
            }

            :is(.dark) .ec-detail-label,
            .dark .ec-detail-label {
                color: #94a3b8;
            }

            .ec-detail-value {
                color: #0f172a;
                margin: 0;
            }

            :is(.dark) .ec-detail-value,
            .dark .ec-detail-value {
                color: #f8fafc;
            }
        </style>

        <div class="ec-calendar-wrapper">
            <div class="ec-header">
                <div>
                    <h2 class="ec-month-title">{{ $this->getMonthName() }}</h2>
                </div>

                <div class="ec-month-picker-container">
                    <x-filament::input.wrapper>
                        <x-filament::input
                            type="month"
                            wire:model.live="month"
                        />
                    </x-filament::input.wrapper>
                </div>

                <div>
                    <span class="ec-year-title">{{ $this->getCalendarYear() }}</span>
                </div>
            </div>

            <div class="ec-table-container">
                <table class="ec-calendar-table">
                    <thead>
                        <tr>
                            @foreach (['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'] as $weekday)
                                <th class="ec-weekday-header">
                                    {{ $weekday }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($this->getCalendarWeeks() as $week)
                            <tr>
                                @foreach ($week as $day)
                                    <td class="ec-day-cell {{ $day['isCurrentMonth'] ? 'ec-current-month' : 'ec-other-month' }} {{ $day['date']->isToday() ? 'ec-is-today' : '' }}">
                                        {{-- Número del día --}}
                                        <div class="ec-day-number-bar">
                                            <span class="ec-day-number {{ $day['date']->isToday() ? 'ec-today-number' : '' }}">
                                                {{ $day['date']->format('j') }}
                                            </span>
                                        </div>

                                        {{-- Eventos --}}
                                        <div class="ec-events-list">
                                            @foreach ($day['events'] as $event)
                                                <button
                                                    type="button"
                                                    wire:click="selectEvent({{ $event->id }})"
                                                    class="ec-event-pill"
                                                    title="{{ $event->name }}"
                                                >
                                                    {{ $event->name }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if ($this->selectedEvent)
            <x-filament::section class="mt-6">
                <x-slot name="heading">
                    {{ $this->selectedEvent->name }}
                </x-slot>

                <dl class="ec-event-details-grid">
                    <div>
                        <dt class="ec-detail-label">Inicio</dt>
                        <dd class="ec-detail-value">{{ $this->selectedEvent->start_date->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="ec-detail-label">Fin</dt>
                        <dd class="ec-detail-value">{{ $this->selectedEvent->end_date->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="ec-detail-label">Estado</dt>
                        <dd class="ec-detail-value">
                            @if ($this->selectedEvent->is_cancelled)
                                <x-filament::badge color="danger">Cancelado</x-filament::badge>
                            @elseif ($this->selectedEvent->is_closed)
                                <x-filament::badge color="gray">Cerrado</x-filament::badge>
                            @else
                                <x-filament::badge color="success">Activo</x-filament::badge>
                            @endif
                        </dd>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <dt class="ec-detail-label">Descripción</dt>
                        <dd class="ec-detail-value" style="white-space: pre-line;">
                            {{ $this->selectedEvent->description ?: 'Sin descripción' }}
                        </dd>
                    </div>
                </dl>

                <x-slot name="footer">
                    <x-filament::button
                        type="button"
                        color="gray"
                        outlined
                        wire:click="clearSelectedEvent"
                    >
                        Cerrar detalle
                    </x-filament::button>
                </x-slot>
            </x-filament::section>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>

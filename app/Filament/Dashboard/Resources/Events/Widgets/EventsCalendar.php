<?php

namespace App\Filament\Dashboard\Resources\Events\Widgets;

use App\Models\Event;
use Filament\Widgets\Widget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Computed;

class EventsCalendar extends Widget
{
    protected string $view = 'filament.dashboard.widgets.events-calendar';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 1;

    public string $month;

    public ?int $selectedEventId = null;

    public function mount(): void
    {
        $this->month = now()->format('Y-m');
    }

    protected function rules(): array
    {
        return [
            'month' => ['required', 'date_format:Y-m'],
        ];
    }

    public function updatedMonth(): void
    {
        $this->validateOnly('month');
        $this->selectedEventId = null;
    }

    public function getMonthName(): string
    {
        return Carbon::createFromFormat('!Y-m', $this->month)
            ->locale('es')
            ->translatedFormat('F');
    }

    public function getCalendarYear(): string
    {
        return Carbon::createFromFormat('!Y-m', $this->month)->format('Y');
    }

    public function getCalendarWeeks(): array
    {
        $month = Carbon::createFromFormat('!Y-m', $this->month)->startOfMonth();
        $monthEnd = $month->copy()->endOfMonth();
        $events = $this->visibleEventsQuery()
            ->where('start_date', '<=', $monthEnd->copy()->endOfDay())
            ->where('end_date', '>=', $month->copy()->startOfDay())
            ->orderBy('start_date')
            ->get();
        $eventsByDate = [];

        foreach ($events as $event) {
            $eventStart = $event->start_date->copy()->startOfDay();
            $eventEnd = $event->end_date->copy()->startOfDay();

            if ($eventStart->lt($month)) {
                $eventStart = $month->copy();
            }

            if ($eventEnd->gt($monthEnd)) {
                $eventEnd = $monthEnd->copy();
            }

            for ($date = $eventStart->copy(); $date->lte($eventEnd); $date->addDay()) {
                $eventsByDate[$date->toDateString()][] = $event;
            }
        }

        $gridStart = $month->copy()->startOfWeek(Carbon::SUNDAY);
        $gridEnd = $monthEnd->copy()->endOfWeek(Carbon::SATURDAY);
        $cells = [];

        for ($date = $gridStart->copy(); $date->lte($gridEnd); $date->addDay()) {
            $calendarDate = $date->copy();
            $isCurrentMonth = $calendarDate->format('Y-m') === $this->month;

            $cells[] = [
                'date' => $calendarDate,
                'isCurrentMonth' => $isCurrentMonth,
                'events' => $isCurrentMonth
                    ? collect($eventsByDate[$calendarDate->toDateString()] ?? [])
                    : collect(),
            ];
        }

        return array_chunk($cells, 7);
    }

    public function selectEvent(int $eventId): void
    {
        $this->validateOnly('month');

        $month = Carbon::createFromFormat('!Y-m', $this->month)->startOfMonth();
        $event = $this->visibleEventsQuery()
            ->whereKey($eventId)
            ->where('start_date', '<=', $month->copy()->endOfMonth()->endOfDay())
            ->where('end_date', '>=', $month->copy()->startOfDay())
            ->first();

        $this->selectedEventId = $event?->getKey();
    }

    public function clearSelectedEvent(): void
    {
        $this->selectedEventId = null;
    }

    #[Computed]
    public function selectedEvent(): ?Event
    {
        if (! $this->selectedEventId) {
            return null;
        }

        return $this->visibleEventsQuery()->find($this->selectedEventId);
    }

    private function visibleEventsQuery(): Builder
    {
        $user = auth()->user();
        $query = Event::query();

        if (! $user) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereHas('activity.users', fn (Builder $query): Builder => $query->whereKey($user->getKey()));
    }
}

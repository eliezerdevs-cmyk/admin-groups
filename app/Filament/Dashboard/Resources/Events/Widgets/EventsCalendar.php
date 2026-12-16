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
        $eventsByDate = $this->visibleEventsQuery()
            ->whereBetween('start_date', [$month, $month->copy()->endOfMonth()])
            ->orderBy('start_date')
            ->get()
            ->groupBy(fn (Event $event): string => $event->start_date->toDateString());

        $gridStart = $month->copy()->startOfWeek(Carbon::MONDAY);
        $gridEnd = $month->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);
        $cells = [];

        for ($date = $gridStart->copy(); $date->lte($gridEnd); $date->addDay()) {
            $calendarDate = $date->copy();
            $isCurrentMonth = $calendarDate->format('Y-m') === $this->month;

            $cells[] = [
                'date' => $calendarDate,
                'isCurrentMonth' => $isCurrentMonth,
                'events' => $isCurrentMonth
                    ? $eventsByDate->get($calendarDate->toDateString(), collect())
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
            ->whereBetween('start_date', [$month, $month->copy()->endOfMonth()])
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

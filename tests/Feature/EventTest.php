<?php

namespace Tests\Feature;

use App\Filament\Dashboard\Resources\Events\Widgets\EventsCalendar;
use App\Models\Activity;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Tests\TestCase;

class EventTest extends TestCase
{
    use RefreshDatabase;

    public function test_event_dates_and_statuses_are_cast_and_soft_deletion_is_supported(): void
    {
        $event = Event::create([
            'name' => 'Reunión anual',
            'description' => 'Descripción del evento',
            'start_date' => '2026-12-01 09:00:00',
            'end_date' => '2026-12-01 10:00:00',
            'is_closed' => true,
            'is_cancelled' => false,
        ]);

        $this->assertInstanceOf(Carbon::class, $event->start_date);
        $this->assertInstanceOf(Carbon::class, $event->end_date);
        $this->assertTrue($event->is_closed);
        $this->assertFalse($event->is_cancelled);

        $event->delete();

        $this->assertSoftDeleted('events', ['id' => $event->id]);
        $this->assertNull(Event::find($event->id));
        $this->assertNotNull(Event::withTrashed()->find($event->id));
    }

    public function test_calendar_only_shows_events_for_activities_assigned_to_the_user(): void
    {
        $user = User::factory()->create();
        $userActivity = Activity::create([
            'name' => 'Actividad del usuario',
            'active' => true,
        ]);
        $otherActivity = Activity::create([
            'name' => 'Otra actividad',
            'active' => true,
        ]);
        $user->activities()->attach($userActivity);

        $visibleEvent = Event::create([
            'name' => 'Evento de su actividad',
            'activity_id' => $userActivity->id,
            'start_date' => now()->startOfMonth()->setTime(9, 0),
            'end_date' => now()->startOfMonth()->setTime(10, 0),
        ]);
        $hiddenEvent = Event::create([
            'name' => 'Evento de otra actividad',
            'activity_id' => $otherActivity->id,
            'start_date' => now()->startOfMonth()->setTime(11, 0),
            'end_date' => now()->startOfMonth()->setTime(12, 0),
        ]);

        Livewire::actingAs($user)
            ->test(EventsCalendar::class)
            ->assertSee($visibleEvent->name)
            ->assertDontSee($hiddenEvent->name)
            ->call('selectEvent', $hiddenEvent->id)
            ->assertSet('selectedEventId', null);
    }

    public function test_calendar_shows_multi_day_events_on_each_day_in_their_range(): void
    {
        $user = User::factory()->create();
        $activity = Activity::create([
            'name' => 'Actividad del usuario',
            'active' => true,
        ]);
        $user->activities()->attach($activity);
        $event = Event::create([
            'name' => 'Encuentro de varios días',
            'activity_id' => $activity->id,
            'start_date' => '2026-11-30 20:00:00',
            'end_date' => '2026-12-02 02:00:00',
        ]);

        $calendar = Livewire::actingAs($user)
            ->test(EventsCalendar::class)
            ->set('month', '2026-12');

        $days = collect($calendar->instance()->getCalendarWeeks())
            ->flatten(1)
            ->keyBy(fn (array $day): string => $day['date']->toDateString());

        $this->assertSame(
            [$event->id],
            $days->get('2026-12-01')['events']->pluck('id')->all(),
        );
        $this->assertSame(
            [$event->id],
            $days->get('2026-12-02')['events']->pluck('id')->all(),
        );

        $calendar
            ->call('selectEvent', $event->id)
            ->assertSet('selectedEventId', $event->id);
    }
}

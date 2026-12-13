<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $event->start_date);
        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $event->end_date);
        $this->assertTrue($event->is_closed);
        $this->assertFalse($event->is_cancelled);

        $event->delete();

        $this->assertSoftDeleted('events', ['id' => $event->id]);
        $this->assertNull(Event::find($event->id));
        $this->assertNotNull(Event::withTrashed()->find($event->id));
    }
}

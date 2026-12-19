<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Revival;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RevivalTest extends TestCase
{
    use RefreshDatabase;

    public function test_revival_is_related_to_an_event_and_casts_confirmation(): void
    {
        $event = Event::create([
            'name' => 'Evento de prueba',
            'start_date' => '2026-12-15 09:00:00',
            'end_date' => '2026-12-15 10:00:00',
        ]);

        $revival = Revival::create([
            'full_name' => 'Persona de prueba',
            'group_church' => 'Iglesia central',
            'age' => 28,
            'minister' => 'Ministro de prueba',
            'emergency_number' => '+52 555 123 4567',
            'confirmed' => true,
            'event_id' => $event->id,
        ]);

        $this->assertSame($event->id, $revival->event->id);
        $this->assertTrue($revival->confirmed);
        $this->assertTrue($event->revivals->contains($revival));
    }
}

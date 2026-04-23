<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventCreationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_event_page_can_be_rendered_for_guests(): void
    {
        $response = $this->get('/create-event');

        $response->assertOk();
    }

    public function test_guest_event_submission_redirects_to_login_and_keeps_draft(): void
    {
        $response = $this->post('/events', [
            'title' => 'Salon Tech',
            'start_date' => '2026-05-25',
            'start_time' => '18:00',
            'end_date' => '2026-05-25',
            'end_time' => '20:00',
            'city' => 'Casablanca',
            'location' => 'Technopark',
            'description' => 'Networking et conférences.',
            'commissionCheck' => '1',
        ]);

        $response
            ->assertRedirect('/login')
            ->assertSessionHas('event_draft');

        $this->assertDatabaseCount('events', 0);
    }

    public function test_authenticated_user_can_create_an_event(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post('/events', [
                'title' => 'Salon Tech',
                'start_date' => '2026-05-25',
                'start_time' => '18:00',
                'end_date' => '2026-05-25',
                'end_time' => '20:00',
                'city' => 'Casablanca',
                'location' => 'Technopark',
                'description' => 'Networking et conférences.',
                'commissionCheck' => '1',
            ]);

        $event = Event::first();

        $this->assertNotNull($event);
        $this->assertSame($user->id, $event->user_id);
        $this->assertSame('Salon Tech', $event->title);

        $response->assertRedirect(route('events.show', $event, false));
    }
}

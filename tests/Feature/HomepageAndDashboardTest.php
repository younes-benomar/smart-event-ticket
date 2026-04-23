<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_lists_cities_and_renders_city_event_cards(): void
    {
        $organizer = User::factory()->create();

        $organizer->events()->create([
            'title' => 'Forum Agadir',
            'description' => 'Networking',
            'city' => 'Agadir',
            'location' => 'Marina',
            'start_time' => now()->addDays(3),
            'end_time' => now()->addDays(3)->addHours(2),
            'price' => 0,
        ]);

        $organizer->events()->create([
            'title' => 'Startup Rabat',
            'description' => 'Pitch session',
            'city' => 'Rabat',
            'location' => 'Technopolis',
            'start_time' => now()->addDays(5),
            'end_time' => now()->addDays(5)->addHours(3),
            'price' => 120,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSeeText('Agadir');
        $response->assertSeeText('Rabat');
        $response->assertSeeText('Forum Agadir');
        $response->assertSeeText('Startup Rabat');
        $response->assertSee('data-city-panel="Agadir"', false);
        $response->assertSee('data-city-panel="Rabat"', false);
    }

    public function test_dashboard_shows_share_code_and_qr_target_for_created_event(): void
    {
        $user = User::factory()->create();

        $event = $user->events()->create([
            'title' => 'Salon QR',
            'description' => 'Demo',
            'city' => 'Casablanca',
            'location' => 'Technopark',
            'start_time' => now()->addDay(),
            'end_time' => now()->addDay()->addHours(2),
            'price' => 0,
        ]);

        $response = $this
            ->actingAs($user)
            ->get('/dashboard');

        $response->assertOk();
        $response->assertSeeText($event->share_code);
        $response->assertSee(route('events.show', $event), false);
        $response->assertSee('data-qr-code', false);
    }
}

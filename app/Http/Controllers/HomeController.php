<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $cities = collect(config('cities.morocco', []))->values();
        $featuredCities = collect(config('cities.featured', []));
        $eventFallbackImages = config('cities.event_fallback_images', []);

        if (! Schema::hasTable('events')) {
            return view('welcome', [
                'cities' => $cities,
                'defaultCity' => $cities->first() ?? 'Casablanca',
                'events' => collect(),
                'todayEvents' => collect(),
                'featuredCities' => $featuredCities,
                'eventFallbackImages' => $eventFallbackImages,
            ]);
        }

        $upcomingEvents = Event::query()
            ->where('end_time', '>=', now()->startOfDay())
            ->orderBy('start_time')
            ->get();

        $events = $upcomingEvents->isNotEmpty()
            ? $upcomingEvents
            : Event::query()->orderByDesc('start_time')->get();

        $cities = $cities
            ->merge(
                $events->pluck('city')
                    ->filter()
                    ->map(fn ($city) => trim((string) $city))
            )
            ->unique(fn ($city) => Str::lower(Str::ascii((string) $city)))
            ->sortBy(fn ($city) => Str::lower(Str::ascii((string) $city)))
            ->values();

        $defaultCity = $events->pluck('city')->filter()->first()
            ?? $cities->first()
            ?? 'Casablanca';

        $todayEvents = $events
            ->filter(fn (Event $event) => $event->start_time?->isToday())
            ->sortBy('start_time')
            ->take(4)
            ->values();

        if ($todayEvents->isEmpty()) {
            $todayEvents = $events->take(4)->values();
        }

        return view('welcome', [
            'cities' => $cities,
            'defaultCity' => $defaultCity,
            'events' => $events,
            'todayEvents' => $todayEvents,
            'featuredCities' => $featuredCities,
            'eventFallbackImages' => $eventFallbackImages,
        ]);
    }
}

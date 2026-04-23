<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('dashboard', compact('events'));
    }

    public function create(): View
    {
        $draft = session('event_draft', []);
        $cities = collect(config('cities.morocco', []))->values();

        return view('events.create', compact('draft', 'cities'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_date' => ['required', 'date'],
            'end_time' => ['required', 'date_format:H:i'],
            'city' => ['required', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'commissionCheck' => ['accepted'],
        ]);

        $startTime = Carbon::createFromFormat('Y-m-d H:i', "{$validatedData['start_date']} {$validatedData['start_time']}");
        $endTime = Carbon::createFromFormat('Y-m-d H:i', "{$validatedData['end_date']} {$validatedData['end_time']}");

        if ($endTime->lessThanOrEqualTo($startTime)) {
            return back()
                ->withErrors(['end_time' => 'The end date and time must be after the start date and time.'])
                ->withInput();
        }

        if (! $request->user()) {
            $request->session()->put('event_draft', [
                'title' => $validatedData['title'],
                'start_date' => $validatedData['start_date'],
                'start_time' => $validatedData['start_time'],
                'end_date' => $validatedData['end_date'],
                'end_time' => $validatedData['end_time'],
                'city' => $validatedData['city'],
                'location' => $validatedData['location'] ?? null,
                'description' => $validatedData['description'] ?? null,
                'requires_approval' => $request->boolean('requires_approval'),
                'commissionCheck' => true,
            ]);

            $request->session()->put('url.intended', route('events.create'));

            return redirect()
                ->route('login')
                ->with('status', 'Connectez-vous pour publier votre événement. Votre brouillon a été conservé.');
        }

        $imagePath = $request->file('image')?->store('events', 'public');

        $event = $request->user()->events()->create([
            'title' => $validatedData['title'],
            'description' => $validatedData['description'] ?? null,
            'city' => $validatedData['city'],
            'location' => $validatedData['location'] ?? null,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'price' => 0,
            'image' => $imagePath,
            'requires_approval' => $request->boolean('requires_approval'),
        ]);

        $request->session()->forget('event_draft');

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Event created successfully.');
    }

    public function show(Event $event): View
    {
        $event->loadMissing('user', 'category');

        return view('events.show', compact('event'));
    }
}

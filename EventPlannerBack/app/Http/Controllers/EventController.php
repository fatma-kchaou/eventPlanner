<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateEventRequest;
use App\Http\Requests\CreateEventRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Requests\CreateCategoryRequest;
class EventController extends Controller
{
    
    public function index(): JsonResponse
    {
        $events = Event::where('status', 'active')
            ->with(['category', 'participants'])
            ->latest()
            ->paginate(6);

        return response()->json([
            'success' => true,
            'data' => $events
        ], 200);
    }

   
    public function store(CreateEventRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $validated['created_by'] = auth()->id();

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('event_images', 'public');
        }

        $event = Event::create($validated);

        return response()->json([
            'success' => true,
            'data' => $event->load('category')
        ], 201);
    }
    
    public function show(string $id): JsonResponse
    {
        $event = Event::with(['category', 'participants'])->find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Événement non trouvé'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $event
        ], 200);
    }

   
    public function update(UpdateEventRequest $request, string $id): JsonResponse
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Événement non trouvé'
            ], 404);
        }

         $validated = $request->validated();

        if (array_key_exists('is_free', $validated)) {
            $validated['is_free'] = filter_var(
                $validated['is_free'],
                FILTER_VALIDATE_BOOLEAN
            );
        }

        if (isset($validated['is_free']) && $validated['is_free'] === true) {
            $validated['price'] = 0;
        }

       if ($request->hasFile('image')) {
            if ($event->image && Storage::disk('public')->exists($event->image)) {
                Storage::disk('public')->delete($event->image);
            }
            $validated['image'] = $request->file('image')->store('event_images', 'public');
        }

        $event->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Événement mis à jour avec succès',
            'data' => $event->fresh()->load('category')
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Événement non trouvé'
            ], 404);
        }

        if ($event->image && Storage::disk('public')->exists($event->image)) {
            Storage::disk('public')->delete($event->image);
        }

        $event->delete();

        return response()->json([
            'success' => true,
            'message' => 'Événement supprimé avec succès'
        ], 200);
    }
    public function register(Request $request, $id): JsonResponse
    {
        $event = Event::with('participants')->find($id);

        if (!$event) {
            return response()->json([
                'message' => 'Event not found'
            ], 404);
        }

        $user = auth()->user();

        if ($event->participants()->where('user_id', $user->id)->exists()) {
            return response()->json([
                'message' => 'You have already booked this event'
            ], 400);
        }

        if ($event->booked >= $event->capacity) {
            return response()->json([
                'message' => 'Event is full'
            ], 400);
        }

        $event->participants()->attach($user->id);

        $event->increment('booked');

        return response()->json([
            'message' => 'Booking successful'
        ], 200);
    }

    public function unregister(Request $request, $eventId): JsonResponse
    {
        $event = Event::find($eventId);

        if (!$event) {
            return response()->json(['message' => 'Event not found'], 404);
        }

        $registration = Registration::where('user_id', auth()->id())
            ->where('event_id', $eventId)
            ->first();

        if (!$registration) {
            return response()->json(['message' => 'Registration not found'], 404);
        }

        $registration->delete();

        if ($event->booked > 0) {
            $event->decrement('booked');
        }

        return response()->json(['success' => true]);
    }

 
    public function archive(string $id): JsonResponse
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Événement non trouvé'
            ], 404);
        }

        $event->update(['status' => 'archived']);

        return response()->json([
            'success' => true,
            'message' => 'Événement archivé avec succès',
            'data' => $event
        ], 200);
    }

}

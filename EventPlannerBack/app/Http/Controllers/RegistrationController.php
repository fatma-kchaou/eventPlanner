<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RegistrationController extends Controller
{
    public function index(): JsonResponse
    {
        $registrations = Registration::with(['user', 'event'])->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $registrations
        ]);
    }

    public function store(Request $request, $eventId): JsonResponse
    {
        $event = Event::find($eventId);

        if (!$event || $event->status !== 'active') {
            return response()->json(['success' => false], 404);
        }

        if (Registration::where('event_id', $eventId)->where('user_id', auth()->id())->exists()) {
            return response()->json(['success' => false], 422);
        }

        if (Registration::where('event_id', $eventId)->count() >= $event->capacity) {
            return response()->json(['success' => false], 403);
        }

        $registration = Registration::create([
            'user_id' => auth()->id(),
            'event_id' => $eventId
        ]);

        return response()->json([
            'success' => true,
            'data' => $registration->load('event', 'user')
        ], 201);
    }

    public function unregister($eventId): JsonResponse
    {
        $registration = Registration::where('user_id', auth()->id())
            ->where('event_id', $eventId)
            ->first();

        if (!$registration) {
            return response()->json(['success' => false], 404);
        }

        $registration->delete();

        return response()->json(['success' => true]);
    }

    public function show(string $id): JsonResponse
    {
        $registration = Registration::with(['user', 'event'])->find($id);

        if (!$registration) {
            return response()->json(['success' => false], 404);
        }

        if (auth()->user()->role !== 'admin' && $registration->user_id !== auth()->id()) {
            return response()->json(['success' => false], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $registration
        ]);
    }

    public function deleteByAdmin(string $id): JsonResponse
    {
        $registration = Registration::find($id);

        if (!$registration) {
            return response()->json(['success' => false], 404);
        }

        $registration->delete();

        return response()->json(['success' => true]);
    }

    public function userRegistrations($userId): JsonResponse
    {
        $registrations = Registration::with('event.category')
            ->where('user_id', $userId)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $registrations
        ]);
    }

    public function eventRegistrations($eventId): JsonResponse
    {
        $registrations = Registration::with('user')
            ->where('event_id', $eventId)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $registrations
        ]);
    }

    public function myRegistrations(): JsonResponse
    {
       $registrations = Registration::with(['user:id,email', 'event:id,title'])
       ->where('user_id', auth()->id())->latest()->get();



        return response()->json([
            'success' => true,
            'data' => $registrations
        ]);
    }
}

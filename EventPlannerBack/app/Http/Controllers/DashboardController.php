<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
   
    public function index(): JsonResponse
    {
        try {
            $stats = [
                'events_count' => Event::count(),
                'categories_count' => Category::count(),
                'registrations_count' => Registration::count(),
                'users_count' => User::count(),
            ];

            $recent_events = Event::orderBy('start_date', 'desc')
                ->take(5)
                ->get(['id', 'title', 'start_date', 'status', 'price']);

            $recent_events = $recent_events->map(function ($event) {
                return [
                    'id' => $event->id,
                    'title' => $event->title,
                    'start_date' => $event->start_date,
                    'status' => $event->status,
                    'price' => $event->price,
                    'is_free' => $event->price == 0,
                ];
            });

            return response()->json([
                'stats' => $stats,
                'recent_events' => $recent_events
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Impossible de charger le dashboard',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}

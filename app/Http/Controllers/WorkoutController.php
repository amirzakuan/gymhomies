<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\User;
use App\Models\WorkoutSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class WorkoutController extends Controller
{
    /**
     * Display the dashboard with user's workout sessions
     */
    public function index()
    {
        $user = Auth::user();
        $workoutSessions = $user->workoutSessions()->latest()->get();

        $weekStart = Carbon::now()->startOfWeek(Carbon::MONDAY)->startOfDay();
        $weekEnd = $weekStart->copy()->addDays(6)->endOfDay();
        $weeklySessions = $user->workoutSessions()
            ->whereBetween('created_at', [$weekStart, $weekEnd])
            ->latest()
            ->get();
        $weeklyExerciseCounts = collect(range(0, 6))->mapWithKeys(function (int $day) use ($weekStart, $weeklySessions) {
            $date = $weekStart->copy()->addDays($day);

            return [$date->format('D') => $weeklySessions->filter(
                fn (WorkoutSession $session) => $session->created_at->isSameDay($date)
            )->count()];
        });
        $weeklySessionsByDate = $weeklySessions->groupBy(
            fn (WorkoutSession $session): string => $session->created_at->toDateString()
        );

        $activeDates = $user->workoutSessions()
            ->pluck('created_at')
            ->map(fn ($date) => Carbon::parse($date)->toDateString())
            ->unique()
            ->values()
            ->all();
        $streakDate = Carbon::today();
        if (! in_array($streakDate->toDateString(), $activeDates, true)) {
            $streakDate->subDay();
        }
        $streak = 0;
        while (in_array($streakDate->toDateString(), $activeDates, true)) {
            $streak++;
            $streakDate->subDay();
        }

        $stats = [
            'total_users' => User::count(),
            'total_admins' => User::where('is_admin', true)->count(),
            'total_workouts' => WorkoutSession::count(),
            'total_exercises' => Exercise::count(),
        ];

        return view('dashboard', [
            'workoutSessions' => $workoutSessions,
            'stats' => $stats,
            'weeklyExerciseCounts' => $weeklyExerciseCounts,
            'weeklySessionsByDate' => $weeklySessionsByDate,
            'weeklySessionCount' => $weeklySessions->count(),
            'streak' => $streak,
            'weekStart' => $weekStart,
        ]);
    }

    /**
     * Display the manual exercise logging form
     */
    public function showExercise()
    {
        return view('exercise-form');
    }

    /**
     * Display the AI Pose Detection camera view
     */
    public function showPoseDetector()
    {
        return view('exercise-pose');
    }

    /**
     * Store a new workout session (Supports both standard Forms and JavaScript AJAX)
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'exercise_name' => 'required|string|max:255',
                'sets'          => 'required|integer|min:1',
                'reps'          => 'required|integer|min:1',
                'weight'        => 'nullable|numeric|min:0',
                'notes'         => 'nullable|string',
            ]);

            $workout = Auth::user()->workoutSessions()->create($validated);

            // If saved via JavaScript Fetch / AJAX from the camera detector
            if ($request->expectsJson() || $request->wantsJson() || $request->isJson()) {
                return response()->json([
                    'status'  => 'success',
                    'message' => 'Workout saved successfully!',
                    'data'    => $workout,
                ], 201);
            }

            // Standard Blade form redirect fallback
            return redirect()->route('dashboard')->with('success', 'Workout saved!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson() || $request->wantsJson() || $request->isJson()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Validation failed',
                    'errors'  => $e->errors(),
                ], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            if ($request->expectsJson() || $request->wantsJson() || $request->isJson()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => $e->getMessage(),
                ], 500);
            }
            throw $e;
        }
    }
}

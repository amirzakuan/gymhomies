<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\User;
use App\Models\WorkoutSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkoutController extends Controller
{
    /**
     * Display the dashboard with user's workout sessions
     */
    public function index()
    {
        $workoutSessions = Auth::user()->workoutSessions()->latest()->get();

        $stats = [
            'total_users' => User::count(),
            'total_admins' => User::where('is_admin', true)->count(),
            'total_workouts' => WorkoutSession::count(),
            'total_exercises' => Exercise::count(),
        ];

        return view('dashboard', ['workoutSessions' => $workoutSessions, 'stats' => $stats]);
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

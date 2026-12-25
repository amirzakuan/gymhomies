<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function users()
    {
        $users = User::orderBy('name')->get();

        return view('admin.users', ['users' => $users]);
    }

    public function createAdminForm()
    {
        return view('admin.create-admin');
    }

    public function storeAdmin(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'username' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'is_admin' => true,
        ]);

        return redirect()->route('admin.users')->with('success', 'New admin created successfully.');
    }

    public function editUser(User $user)
    {
        return view('admin.user-edit', ['user' => $user]);
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'age' => 'nullable|integer|min:13|max:120',
            'fitness_goal' => 'nullable|string|max:255',
            'is_admin' => 'boolean',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $validated['fitness_goal'] = $validated['fitness_goal'] ?: 'form_correction';

        if ($request->hasFile('profile_picture')) {
            if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            $validated['profile_picture'] = $request->file('profile_picture')->store('profiles', 'public');
        }

        $user->update($validated);

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    public function deleteUser(User $user)
    {
        if (Auth::id() === $user->id) {
            return redirect()->route('admin.users')->with('error', 'You cannot delete your own admin account.');
        }

        if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
            Storage::disk('public')->delete($user->profile_picture);
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }

    public function exercises()
    {
        $exercises = Exercise::orderBy('name')->get();

        return view('admin.exercises', ['exercises' => $exercises]);
    }

    public function deleteExercise(Exercise $exercise)
    {
        $exercise->delete();

        return redirect()->route('admin.exercises')->with('success', 'Exercise deleted successfully.');
    }

    public function storeExercise(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        Exercise::create($validated);

        return redirect()->route('admin.exercises')->with('success', 'Exercise added successfully.');
    }
}

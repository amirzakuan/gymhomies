<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WorkoutSession;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_users_and_create_exercise(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'is_admin' => true,
        ]);

        $member = User::factory()->create([
            'name' => 'Member User',
            'email' => 'member@example.com',
            'is_admin' => false,
        ]);

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertOk()
            ->assertSeeText('Member User');

        $this->actingAs($admin)
            ->post('/admin/exercises', [
                'name' => 'Barbell Row',
                'category' => 'Back',
                'description' => 'Pull the bar toward your torso with control.',
            ])
            ->assertRedirect('/admin/exercises');

        $this->assertDatabaseHas('exercises', [
            'name' => 'Barbell Row',
            'category' => 'Back',
        ]);
    }

    public function test_dashboard_shows_weekly_exercises_and_current_streak_for_admin(): void
    {
        Carbon::setTestNow('2026-09-05 12:00:00');
        $admin = User::factory()->create(['is_admin' => true]);

        foreach (['2026-09-01', '2026-09-03', '2026-09-04'] as $date) {
            $session = WorkoutSession::create([
                'user_id' => $admin->id,
                'exercise_name' => 'Squat',
                'sets' => 3,
                'reps' => 10,
            ]);
            $session->timestamps = false;
            $session->created_at = Carbon::parse($date.' 09:00:00');
            $session->updated_at = Carbon::parse($date.' 09:00:00');
            $session->save();
        }

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewHas('weeklySessionCount', 3)
            ->assertViewHas('streak', 2)
            ->assertViewHas('weeklyExerciseCounts', fn ($counts) => $counts->get('Mon') === 0
                && $counts->get('Tue') === 1
                && $counts->get('Wed') === 0
                && $counts->get('Thu') === 1
                && $counts->get('Fri') === 1
                && $counts->get('Sat') === 0
                && $counts->get('Sun') === 0)
            ->assertViewHas('weeklySessionsByDate', fn ($sessionsByDate) => $sessionsByDate->get('2026-09-01')->first()->exercise_name === 'Squat')
            ->assertSee('data-workout-day="2026-09-01"', false)
            ->assertSee('data-workout-details="2026-09-01"', false);

        Carbon::setTestNow();
    }

    public function test_profile_picture_can_be_served_without_a_public_storage_link(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'profile_picture' => 'profiles/avatar.png',
        ]);
        Storage::disk('public')->put('profiles/avatar.png', 'profile image');

        $this->actingAs($user)
            ->get(route('profile.picture', $user))
            ->assertOk();
    }

    public function test_profile_picture_upload_updates_the_user_record(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $image = UploadedFile::fake()->createWithContent(
            'avatar.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='),
        );

        $this->actingAs($user)
            ->post('/profile/update', [
                'name' => $user->name,
                'age' => $user->age,
                'fitness_goal' => '',
                'profile_picture' => $image,
            ])
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertNotNull($user->profile_picture);
        Storage::disk('public')->assertExists($user->profile_picture);
    }

    public function test_camera_workout_can_save_dumbbell_weight(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson('/workout/save', [
                'exercise_name' => 'Bicep Curl (AI Detected)',
                'sets' => 1,
                'reps' => 12,
                'weight' => 15.5,
            ])
            ->assertCreated()
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('workout_sessions', [
            'user_id' => $user->id,
            'exercise_name' => 'Bicep Curl (AI Detected)',
            'weight' => 15.5,
        ]);
    }
}

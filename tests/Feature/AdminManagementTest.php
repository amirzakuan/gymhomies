<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}

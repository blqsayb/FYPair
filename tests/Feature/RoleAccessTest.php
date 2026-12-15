<?php

namespace Tests\Feature;

use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_cannot_access_supervisor_or_coordinator_routes(): void
    {
        $this->seed(UserSeeder::class);
        $student = User::where('role', 'student')->first();

        $this->actingAs($student)
            ->get('/supervisor')
            ->assertForbidden();

        $this->actingAs($student)
            ->get('/coordinator')
            ->assertForbidden();
    }

    public function test_supervisor_cannot_access_student_or_coordinator_routes(): void
    {
        $this->seed(UserSeeder::class);
        $supervisor = User::where('role', 'supervisor')->first();

        $this->actingAs($supervisor)->get('/student/screening')->assertForbidden();
        $this->actingAs($supervisor)->get('/coordinator/users')->assertForbidden();
    }

    public function test_coordinator_can_access_own_dashboard(): void
    {
        $this->seed(UserSeeder::class);
        $coordinator = User::where('role', 'coordinator')->first();

        $this->actingAs($coordinator)
            ->get('/coordinator')
            ->assertOk()
            ->assertViewIs('coordinator.dashboard');
    }

    public function test_student_dashboard_renders_for_student(): void
    {
        $this->seed(UserSeeder::class);
        $student = User::where('role', 'student')->first();

        $this->actingAs($student)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewIs('student.dashboard');
    }

    public function test_login_redirects_by_role(): void
    {
        $this->seed(UserSeeder::class);

        $supervisor = User::where('role', 'supervisor')->first();
        $response = $this->post('/login', [
            'email' => $supervisor->email,
            'password' => 'password',
        ]);
        $response->assertRedirect('/supervisor');
        $this->post('/logout');

        $coordinator = User::where('role', 'coordinator')->first();
        $response = $this->post('/login', [
            'email' => $coordinator->email,
            'password' => 'password',
        ]);
        $response->assertRedirect('/coordinator');
    }

    public function test_registration_creates_student_only(): void
    {
        $response = $this->post('/register', [
            'name' => 'New Student',
            'email' => 'new.student@student.example',
            'staff_or_student_id' => '2023999001',
            'program' => 'Bachelor of Computer Science (Hons.)',
            'course_stage' => 'CSP600',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => 'new.student@student.example',
            'role' => 'student',
            'course_stage' => 'CSP600',
        ]);
    }

    public function test_project_progress_recompute(): void
    {
        $this->seed(UserSeeder::class);
        $student = User::where('role', 'student')->first();
        $supervisor = User::where('role', 'supervisor')->first();

        $project = Project::create([
            'student_id' => $student->id,
            'supervisor_id' => $supervisor->id,
            'title' => 'Recompute test',
            'course_code' => 'CSP600',
            'status' => ProjectStatus::Active,
        ]);

        $m1 = \App\Models\Milestone::create(['title' => 'M1', 'course_code' => 'CSP600', 'due_date' => now()->addDays(7)]);
        $m2 = \App\Models\Milestone::create(['title' => 'M2', 'course_code' => 'CSP600', 'due_date' => now()->addDays(14)]);
        $m3 = \App\Models\Milestone::create(['title' => 'M3', 'course_code' => 'CSP650', 'due_date' => now()->addDays(20)]);

        $project->submissions()->create([
            'milestone_id' => $m1->id,
            'student_id' => $student->id,
            'status' => 'approved',
        ]);

        $project->recomputeProgress();

        // CSP600 has 2 milestones, 1 approved → 50%. m3 belongs to CSP650 and must not count.
        $this->assertSame(50, $project->refresh()->overall_progress);
    }
}

<?php

namespace App\Http\Controllers\Coordinator;

use App\Http\Controllers\Controller;
use App\Http\Requests\Coordinator\UserStoreRequest;
use App\Http\Requests\Coordinator\UserUpdateRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $role = $request->input('role', 'student');

        $users = User::where('role', $role)
            ->with('supervisorProfile')
            ->orderBy('name')
            ->paginate(25);

        return view('coordinator.users', compact('users', 'role'));
    }

    public function store(UserStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'staff_or_student_id' => $data['staff_or_student_id'] ?? null,
            'program' => $data['program'] ?? null,
            'course_stage' => ($data['role'] === 'student' && isset($data['course_stage'])) ? $data['course_stage'] : null,
            'email_notifications_enabled' => true,
        ]);

        if ($data['role'] === 'supervisor') {
            $user->supervisorProfile()->create([
                'expertise_areas' => $data['expertise_areas'] ?? '',
                'research_interests' => $data['research_interests'] ?? null,
                'bio' => $data['bio'] ?? null,
                'max_capacity' => (int) ($data['max_capacity'] ?? 5),
                'current_load' => 0,
            ]);
        }

        return back()->with('status', "Account created for {$user->name}.");
    }

    public function update(UserUpdateRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        $user->fill(collect($data)->except(['password', 'max_capacity', 'course_stage'])->all());
        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        if ($user->isStudent() && ($data['course_stage'] ?? false)) {
            $user->course_stage = $data['course_stage'];
        }
        if ($user->role->value === 'supervisor' && isset($data['max_capacity'])) {
            $user->supervisorProfile->max_capacity = max(1, (int) $data['max_capacity']);
            $user->supervisorProfile->save();
        }
        $user->save();

        return back()->with('status', "Account for {$user->name} updated.");
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['delete' => 'You cannot delete your own account.']);
        }

        $name = $user->name;
        $user->delete();

        return back()->with('status', "Account for {$name} deleted.");
    }
}

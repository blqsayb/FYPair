<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class DemoLoginController extends Controller
{
    private const DEMO_ACCOUNTS = [
        'student' => ['email' => '2026258369@student.uitm.edu.my', 'role' => Role::Student],
        'student-csp600' => ['email' => '2023105238@student.uitm.edu.my', 'role' => Role::Student],
        'supervisor' => ['email' => 'faizal@uitm.edu.my', 'role' => Role::Supervisor],
        'coordinator' => ['email' => 'coordinator@uitm.edu.my', 'role' => Role::Coordinator],
    ];

    /**
     * One-click seeded-account login for local demos only.
     * The route is only registered when APP_ENV=local.
     */
    public function login(string $role): RedirectResponse
    {
        abort_unless(app()->environment('local'), 404);

        $account = self::DEMO_ACCOUNTS[$role] ?? null;
        abort_if($account === null, 404);

        $user = User::where('email', $account['email'])
            ->where('role', $account['role'])
            ->firstOrFail();

        Auth::login($user);
        session()->regenerate();

        return redirect()->intended(match ($user->role) {
            Role::Supervisor => route('supervisor.dashboard'),
            Role::Coordinator => route('coordinator.dashboard'),
            default => route('dashboard'),
        });
    }
}

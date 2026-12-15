<?php

namespace App\Http\Controllers\Auth;

use App\Enums\CourseCode;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * Students self-register. Supervisor and coordinator accounts are
     * created by the FYP coordinator from the admin panel (or the seeder).
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'staff_or_student_id' => ['required', 'string', 'max:40'],
            'program' => ['required', 'string', 'max:120'],
            'course_stage' => ['required', 'in:'.implode(',', array_column(CourseCode::cases(), 'value'))],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => Role::Student,
            'staff_or_student_id' => $request->staff_or_student_id,
            'program' => $request->program,
            'course_stage' => $request->course_stage,
            'email_notifications_enabled' => true,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}

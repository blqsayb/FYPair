<x-guest-layout>
    <section class="auth-card">
        <h1 class="text-2xl">Create your student account</h1>
        <p style="color: var(--color-ink-2); margin: 0.25rem 0 1.5rem; font-size: var(--text-sm);">
            Registration is for FSKM students taking CSP600 or CSP650. Supervisor and coordinator accounts are created by the FYP coordinator.
        </p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="field">
                <label for="name">Full name</label>
                <input id="name" class="input" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            </div>

            <div class="field">
                <label for="email">Email address</label>
                <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
            </div>

            <div class="field">
                <label for="staff_or_student_id">Student ID</label>
                <input id="staff_or_student_id" class="input" type="text" name="staff_or_student_id" value="{{ old('staff_or_student_id') }}" required>
            </div>

            <div class="field">
                <label for="program">Programme</label>
                <select id="program" class="select" name="program" required>
                    @foreach (\App\Models\User::PROGRAMS as $program)
                        <option value="{{ $program }}" {{ old('program') === $program ? 'selected' : '' }}>{{ $program }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="course_stage">FYP course stage</label>
                <select id="course_stage" class="select" name="course_stage" required>
                    <option value="CSP600" {{ old('course_stage') === 'CSP600' ? 'selected' : '' }}>CSP600 — Project Proposal</option>
                    <option value="CSP650" {{ old('course_stage') === 'CSP650' ? 'selected' : '' }}>CSP650 — Final Project</option>
                </select>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" class="input" type="password" name="password" required autocomplete="new-password">
            </div>

            <div class="field">
                <label for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" class="input" type="password" name="password_confirmation" required autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-accent" style="width: 100%;">Create account</button>
        </form>
    </section>

    <p style="text-align: center; margin-top: var(--space-md); font-size: var(--text-sm);">
        Already registered? <a href="{{ route('login') }}">Sign in</a>
    </p>
</x-guest-layout>

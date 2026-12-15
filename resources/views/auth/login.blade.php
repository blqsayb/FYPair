<x-guest-layout>
    <section class="auth-card">
        <h1 class="text-2xl">Welcome back</h1>
        <p style="color: var(--color-ink-2); margin: 0.25rem 0 1.5rem; font-size: var(--text-sm);">
            Sign in to continue your FYP journey.
        </p>

        <form method="POST" action="{{ route('login') }}" id="login-form">
            @csrf

            <div class="field">
                <label for="email">Email address</label>
                <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" class="input" type="password" name="password" required autocomplete="current-password">
            </div>

            <div class="field" style="flex-direction: row; align-items: center; gap: 0.5rem;">
                <input id="remember" type="checkbox" name="remember">
                <label for="remember" style="margin: 0; font-weight: 400;">Remember me</label>
            </div>

            <div style="display: flex; align-items: center; justify-content: space-between; gap: var(--space-sm); flex-wrap: wrap; margin-top: var(--space-md);">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="font-size: var(--text-sm);">Forgot your password?</a>
                @endif

                <button type="submit" class="btn btn-accent">Sign in</button>
            </div>
        </form>
    </section>

    <p style="text-align: center; margin-top: var(--space-md); font-size: var(--text-sm);">
        New student? <a href="{{ route('register') }}">Create an account</a>
    </p>

    @if (app()->environment('local'))
        <section class="auth-card" style="margin-top: var(--space-md);">
            <p style="font-size: var(--text-xs); color: var(--color-ink-3); letter-spacing: 0.08em; text-transform: uppercase; margin: 0 0 var(--space-2xs); text-align: center;">
                Demo accounts · one-click login
            </p>
            <div style="display: flex; gap: var(--space-2xs); justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('demo.login', 'student-csp600') }}" class="btn btn-sm btn-secondary">Student (CSP600)</a>
                <a href="{{ route('demo.login', 'student') }}" class="btn btn-sm btn-secondary">Student (CSP650)</a>
                <a href="{{ route('demo.login', 'supervisor') }}" class="btn btn-sm btn-secondary">Supervisor</a>
                <a href="{{ route('demo.login', 'coordinator') }}" class="btn btn-sm btn-secondary">FYP Coordinator</a>
            </div>
        </section>
    @endif
</x-guest-layout>

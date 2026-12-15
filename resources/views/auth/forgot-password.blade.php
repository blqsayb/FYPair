<x-guest-layout>
    <section class="auth-card">
        <h1 class="text-2xl">Reset your password</h1>
        <p style="color: var(--color-ink-2); margin: 0.25rem 0 1.5rem; font-size: var(--text-sm);">
            Enter your email address and we will send you a reset link.
        </p>

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="field">
                <label for="email">Email address</label>
                <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <button type="submit" class="btn btn-accent" style="width: 100%;">Send reset link</button>
        </form>
    </section>
</x-guest-layout>

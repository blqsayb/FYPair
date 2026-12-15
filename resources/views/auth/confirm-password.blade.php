<x-guest-layout>
    <section class="auth-card">
        <h1 class="text-2xl">Confirm your password</h1>
        <p style="color: var(--color-ink-2); margin: 0.25rem 0 1.5rem; font-size: var(--text-sm);">
            This is a secure area of the application. Please confirm your password before continuing.
        </p>

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <div class="field">
                <label for="password">Password</label>
                <input id="password" class="input" type="password" name="password" required autocomplete="current-password" autofocus>
            </div>

            <button type="submit" class="btn btn-accent" style="width: 100%;">Confirm</button>
        </form>
    </section>
</x-guest-layout>

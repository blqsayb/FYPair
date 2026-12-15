<x-guest-layout>
    <section class="auth-card">
        <h1 class="text-2xl">Verify your email address</h1>
        <p style="color: var(--color-ink-2); margin: 0.25rem 0 1.5rem; font-size: var(--text-sm);">
            @if (session('status') === 'verification-link-sent')
                A new verification link has been sent to the email address you provided during registration.
            @else
                Thanks for signing up! Before continuing, please verify your email address by clicking the link we just emailed you.
                If you didn't receive the email, we will gladly send you another.
            @endif
        </p>

        <div class="stack">
            @if (session('status') === 'verification-link-sent')
                <p class="text-sm" style="color: var(--color-ok);">
                    Check your inbox and follow the link to activate notifications.
                </p>
            @endif

            <div style="display: flex; gap: var(--space-sm); flex-wrap: wrap;">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Resend verification email</button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Sign out</button>
                </form>
            </div>
        </div>
    </section>
</x-guest-layout>

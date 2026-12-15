<x-guest-layout>
    <section class="auth-card">
        <h1 class="text-2xl">Choose a new password</h1>

        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token ?? request()->route('token') }}">

            <div class="field">
                <label for="email">Email address</label>
                <input id="email" class="input" type="email" name="email" value="{{ old('email', $email ?? '') }}" required autofocus>
            </div>

            <div class="field">
                <label for="password">New password</label>
                <input id="password" class="input" type="password" name="password" required autocomplete="new-password">
            </div>

            <div class="field">
                <label for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" class="input" type="password" name="password_confirmation" required autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-accent" style="width: 100%;">Reset password</button>
        </form>
    </section>
</x-guest-layout>

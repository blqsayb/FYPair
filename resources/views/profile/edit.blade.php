<x-app-layout title="Profile">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Your profile</h1>
            <p class="lede">Account details and notification preferences.</p>
        </div>
    </header>

    <section class="grid-2">
        <div class="panel" style="margin: 0;">
            <h2 class="text-xl">Profile photo</h2>
            <div style="display: flex; gap: var(--space-md); align-items: center; flex-wrap: wrap;">
                <x-avatar :user="$user" :size="72" />
                <div class="stack" style="flex: 1; min-width: 12rem;">
                    <form method="POST" action="{{ route('profile.photo.update') }}" enctype="multipart/form-data" style="display: flex; gap: var(--space-2xs); flex-wrap: wrap; align-items: center;">
                        @csrf
                        <input class="input" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp" required style="flex: 1 1 10rem; margin-bottom: 0;">
                        <button type="submit" class="btn btn-sm btn-accent">Upload</button>
                    </form>
                    @if ($user->profile_photo_path)
                        <form method="POST" action="{{ route('profile.photo.destroy') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-secondary">Remove photo</button>
                        </form>
                    @else
                        <p class="text-sm" style="color: var(--color-ink-3); margin: 0;">JPG, PNG or WEBP up to 1 MB. Shown beside your name across FYPair.</p>
                    @endif
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" class="panel" style="margin: 0;">
            @csrf
            @method('PATCH')

            <div class="field">
                <label for="name">Full name</label>
                <input id="name" class="input" type="text" name="name" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="field">
                <label for="email">Email address</label>
                <input id="email" class="input" type="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>

            @if ($user->isStudent())
                <div class="field">
                    <label for="program">Programme</label>
                    <select id="program" class="select" name="program">
                        @foreach (\App\Models\User::PROGRAMS as $program)
                            <option value="{{ $program }}" {{ old('program', $user->program) === $program ? 'selected' : '' }}>{{ $program }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="course_stage">FYP course stage</label>
                    <select id="course_stage" class="select" name="course_stage">
                        <option value="CSP600" {{ old('course_stage', $user->course_stage?->value) === 'CSP600' ? 'selected' : '' }}>CSP600 — Project Proposal</option>
                        <option value="CSP650" {{ old('course_stage', $user->course_stage?->value) === 'CSP650' ? 'selected' : '' }}>CSP650 — Final Project</option>
                    </select>
                </div>
            @endif

            <div class="field">
                <label for="email_notifications_enabled" style="font-weight: 400; display: flex; gap: 0.5rem; align-items: center; cursor: pointer;">
                    <input id="email_notifications_enabled" type="checkbox" name="email_notifications_enabled" {{ old('email_notifications_enabled', $user->email_notifications_enabled) ? 'checked' : '' }}>
                    Email me notifications (requests, deadlines, feedback, announcements)
                </label>
            </div>

            <button type="submit" class="btn btn-accent">Save changes</button>
        </form>

        <div class="panel" style="margin: 0;">
            <h2 class="text-xl">Account</h2>
            <div class="stack text-sm" style="color: var(--color-ink-2);">
                <p style="margin: 0;">
                    <strong style="color: var(--color-ink);">{{ $user->role->label() }}</strong><br>
                    @if ($user->staff_or_student_id)
                        <span class="num">{{ $user->staff_or_student_id }}</span>
                    @endif
                </p>
                @if ($user->isStudent())
                    <p style="margin: 0;">
                        {{ $user->course_stage?->label() }}<br>{{ $user->program }}
                    </p>
                @endif

                <hr class="divider">

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <div class="field">
                        <label for="current_password">Current password</label>
                        <input id="current_password" class="input" type="password" name="current_password" required autocomplete="current-password">
                    </div>
                    <div class="field">
                        <label for="new_password">New password</label>
                        <input id="new_password" class="input" type="password" name="password" required autocomplete="new-password">
                    </div>
                    <div class="field">
                        <label for="new_password_confirmation">Confirm new password</label>
                        <input id="new_password_confirmation" class="input" type="password" name="password_confirmation" required autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn btn-secondary">Change password</button>
                </form>
            </div>
        </div>
    </section>
</x-app-layout>

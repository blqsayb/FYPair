@props(['title' => 'Dashboard'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} · FYPair</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @php($user = auth()->user())
    @php($unreadMsgs = \App\Models\Message::where('receiver_id', $user->id)->where('is_read', false)->count())
    @php($unread = $user->unreadNotificationsCount())
    @php($initial = strtoupper(substr(trim($user->name), 0, 1)) ?: 'F')

    <div class="shell">
        <nav class="rail" aria-label="Main navigation" x-data="{ navOpen: false }">
            <div class="rail-bar">
                <div class="rail-brand">
                    <span class="rail-logo" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/>
                            <path d="M12 12l8-4.5"/>
                            <path d="M12 12v9"/>
                            <path d="M12 12L4 7.5"/>
                        </svg>
                    </span>
                    <div class="rail-brand-text">
                        <a href="{{ url('/') }}" class="rail-mark">FYP<span>air</span></a>
                        <div class="rail-sub">FSKM · UiTM Jasin</div>
                    </div>
                </div>
                <button
                    type="button"
                    class="rail-toggle"
                    @click="navOpen = !navOpen"
                    :aria-expanded="navOpen.toString()"
                    aria-controls="rail-nav"
                >
                    <span x-text="navOpen ? 'Close' : 'Menu'">Menu</span>
                </button>
            </div>

            <div id="rail-nav" class="rail-nav" :class="{ 'is-open': navOpen }">
                <div class="rail-label">Main</div>
                <div class="rail-section">
                    @if ($user->isStudent())
                        <a href="{{ route('dashboard') }}" class="rail-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                                <span>Dashboard</span>
                            </span>
                        </a>
                        <a href="{{ route('student.screening.index') }}" class="rail-link {{ request()->routeIs('student.screening.*') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                                <span>Topic screening</span>
                            </span>
                        </a>
                        <a href="{{ route('student.recommendations.index') }}" class="rail-link {{ request()->routeIs('student.recommendations.*') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6"/><path d="M22 11h-6"/></svg>
                                <span>Supervisor match</span>
                            </span>
                        </a>
                        <a href="{{ route('student.requests.index') }}" class="rail-link {{ request()->routeIs('student.requests.*') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 2 11 13"/><path d="m22 2-7 20-4-9-9-4Z"/></svg>
                                <span>Requests</span>
                            </span>
                        </a>
                        <a href="{{ route('student.milestones.index') }}" class="rail-link {{ request()->routeIs('student.milestones.*') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                                <span>Milestones</span>
                            </span>
                        </a>
                        <a href="{{ route('student.consultations.index') }}" class="rail-link {{ request()->routeIs('student.consultations.*') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/></svg>
                                <span>Consultations</span>
                            </span>
                        </a>
                    @elseif ($user->isSupervisor())
                        <a href="{{ route('supervisor.dashboard') }}" class="rail-link {{ request()->routeIs('supervisor.dashboard') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                                <span>Dashboard</span>
                            </span>
                        </a>
                        <a href="{{ route('supervisor.requests.index') }}" class="rail-link {{ request()->routeIs('supervisor.requests.*') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>
                                <span>Requests</span>
                            </span>
                            @php($pending = $user->supervisorRequestsReceived()->where('status', 'pending')->count())
                            @if ($pending > 0)
                                <span class="rail-badge num">{{ $pending }}</span>
                            @endif
                        </a>
                        <a href="{{ route('supervisor.submissions.index') }}" class="rail-link {{ request()->routeIs('supervisor.submissions.*') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                <span>Submissions</span>
                            </span>
                        </a>
                        <a href="{{ route('supervisor.slots.index') }}" class="rail-link {{ request()->routeIs('supervisor.slots.*', 'supervisor.consultations.*') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/></svg>
                                <span>Consultations</span>
                            </span>
                        </a>
                        <a href="{{ route('supervisor.profile.edit') }}" class="rail-link {{ request()->routeIs('supervisor.profile.*') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                <span>Expertise profile</span>
                            </span>
                        </a>
                    @else
                        <a href="{{ route('coordinator.dashboard') }}" class="rail-link {{ request()->routeIs('coordinator.dashboard') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                                <span>Dashboard</span>
                            </span>
                        </a>
                        <a href="{{ route('coordinator.users.index') }}" class="rail-link {{ request()->routeIs('coordinator.users.*') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                <span>Users</span>
                            </span>
                        </a>
                        <a href="{{ route('coordinator.allocation.index') }}" class="rail-link {{ request()->routeIs('coordinator.allocation.*') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 3h5v5"/><path d="M8 3H3v5"/><path d="M12 22v-8.3a4 4 0 0 0-1.172-2.872L3 3"/><path d="m15 9 6-6"/></svg>
                                <span>Allocation</span>
                            </span>
                        </a>
                        <a href="{{ route('coordinator.milestones.index') }}" class="rail-link {{ request()->routeIs('coordinator.milestones.*') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                                <span>Milestones</span>
                            </span>
                        </a>
                        <a href="{{ route('coordinator.announcements.index') }}" class="rail-link {{ request()->routeIs('coordinator.announcements.*') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>
                                <span>Announcements</span>
                            </span>
                        </a>
                        <a href="{{ route('coordinator.past-fyps.index') }}" class="rail-link {{ request()->routeIs('coordinator.past-fyps.*') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="5" rx="1"/><path d="M4 9v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9"/><path d="M10 13h4"/></svg>
                                <span>Past FYP archive</span>
                            </span>
                        </a>
                    @endif
                </div>

                <div class="rail-label">Workspace</div>
                <div class="rail-section">
                    <a href="{{ route('messages.index') }}" class="rail-link {{ request()->routeIs('messages.*') ? 'is-active' : '' }}">
                        <span class="rail-link-inner">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                            <span>Messages</span>
                        </span>
                        @if ($unreadMsgs > 0)
                            <span class="rail-badge num">{{ $unreadMsgs }}</span>
                        @endif
                    </a>
                    <a href="{{ route('notifications.index') }}" class="rail-link {{ request()->routeIs('notifications.*') ? 'is-active' : '' }}">
                        <span class="rail-link-inner">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                            <span>Notifications</span>
                        </span>
                        @if ($unread > 0)
                            <span class="rail-badge num">{{ $unread }}</span>
                        @endif
                    </a>
                    <a href="{{ route('profile.edit') }}" class="rail-link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">
                        <span class="rail-link-inner">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 0 0-16 0"/></svg>
                            <span>Profile</span>
                        </span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rail-link w-full text-left cursor-pointer bg-transparent border-0">
                            <span class="rail-link-inner">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                <span>Sign out</span>
                            </span>
                        </button>
                    </form>
                </div>

                <div class="rail-footer">
                    <x-avatar :user="$user" :size="36" />
                    <div class="rail-footer-meta">
                        <span class="rail-footer-name">{{ $user->name }}</span>
                        <span class="block truncate">{{ $user->role->label() }}</span>
                    </div>
                </div>
            </div>
        </nav>

        <div class="workspace">
            <header class="topbar">
                <div class="topbar-welcome">
                    <span class="topbar-eyebrow">Welcome,</span>
                    <span class="topbar-name">{{ $user->name }}</span>
                </div>
                <div class="topbar-actions">
                    <span class="topbar-date num">{{ now()->format('D, d M Y') }}</span>
                    <span class="topbar-role">{{ $user->role->label() }}</span>
                    <a href="{{ route('messages.index') }}" class="icon-btn" aria-label="Messages">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        @if ($unreadMsgs > 0)
                            <span class="icon-btn-dot" aria-hidden="true"></span>
                        @endif
                    </a>
                    <a href="{{ route('notifications.index') }}" class="icon-btn" aria-label="Notifications">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                        @if ($unread > 0)
                            <span class="icon-btn-dot" aria-hidden="true"></span>
                        @endif
                    </a>
                </div>
            </header>

            <main class="main">
                @if (session('status'))
                    <div class="notice notice-ok" role="status">{{ session('status') }}</div>
                @endif

                @if (session('warning'))
                    <div class="notice notice-warn" role="alert">{{ session('warning') }}</div>
                @endif

                @if ($errors->any())
                    <div class="notice notice-danger" role="alert">
                        <strong>Something needs attention.</strong>
                        <ul class="mt-1 list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>

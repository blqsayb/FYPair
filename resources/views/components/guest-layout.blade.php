<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Sign in' }} · FYPair</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts')
</head>
<body>
    <div class="auth-wrap">
        <header class="auth-masthead">
            <a href="{{ url('/') }}" class="wordmark">FYP<span>air</span></a>
            <p class="issue">Faculty of Computer &amp; Mathematical Sciences · UiTM Jasin</p>
            <div class="rules" aria-hidden="true"></div>
        </header>

        @if (session('status'))
            <div class="notice notice-ok" role="status">{{ session('status') }}</div>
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

        <footer class="auth-foot">
            FYPair — FYP Supervisor Recommendation &amp; Progress Monitoring · CSP600 / CSP650
        </footer>
    </div>
</body>
</html>

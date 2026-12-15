<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FYPair · FYP Supervisor Recommendation &amp; Progress Monitoring</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
</head>
<body>
    <header class="auth-masthead" style="padding-top: var(--space-xl);">
        <a href="<?php echo e(url('/')); ?>" class="wordmark">FYP<span>air</span></a>
        <p class="issue">Faculty of Computer &amp; Mathematical Sciences · UiTM Jasin</p>
        <div class="rules" aria-hidden="true"></div>
    </header>

    <main>
        <section class="welcome-hero">
            <h1>Find the right supervisor before the semester finds you.</h1>
            <p class="lede">
                FYPair pairs your proposed final-year project with the FSKM lecturers best
                placed to supervise it — and keeps your CSP600 / CSP650 milestones on track
                from proposal to defence.
            </p>
            <div style="display: flex; gap: var(--space-sm); flex-wrap: wrap;">
                <?php if(auth()->check()): ?>
                    <?php ($home = auth()->user()->isStudent() ? route('dashboard') : (auth()->user()->isSupervisor() ? route('supervisor.dashboard') : route('coordinator.dashboard'))); ?>
                    <a href="<?php echo e($home); ?>" class="btn btn-accent">Go to your dashboard</a>
                <?php else: ?>
                    <a href="<?php echo e(route('register')); ?>" class="btn btn-accent">Register as a student</a>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-secondary">Sign in</a>
                <?php endif; ?>
            </div>
        </section>

        <section class="welcome-cols">
            <div>
                <h3 class="text-xl">How it works</h3>
                <div class="welcome-feat">
                    <strong>Screen your topic.</strong>
                    <p>Semantic comparison against the archive of past FSKM final-year projects flags near-duplicate titles before you commit.</p>
                </div>
                <div class="welcome-feat">
                    <strong>Get matched.</strong>
                    <p>Your title, abstract and keywords are matched against each lecturer's research interests and supervision capacity.</p>
                </div>
                <div class="welcome-feat">
                    <strong>One request at a time.</strong>
                    <p>Send a supervision request to a single lecturer and track its status — approved or declined with remarks.</p>
                </div>
                <div class="welcome-feat">
                    <strong>Stay on schedule.</strong>
                    <p>Milestone deadlines, consultation bookings, feedback and announcements, with reminders by email and in-app.</p>
                </div>
            </div>

            <aside class="panel panel-lavender">
                <h3 class="text-xl">For lecturers</h3>
                <p class="text-sm" style="color: var(--color-ink-2);">
                    Maintain your expertise profile and supervision quota, review incoming
                    requests with the AI match score beside them, and monitor every
                    supervisee's milestone progress from one dashboard.
                </p>
                <hr class="divider">
                <h3 class="text-xl">For the coordinator</h3>
                <p class="text-sm" style="color: var(--color-ink-2);">
                    Oversee cohort-wide allocation, spot at-risk students before deadlines
                    slip, manage milestones and publish announcements to any role.
                </p>
            </aside>
        </section>
    </main>

    <footer class="auth-foot" style="padding-top: var(--space-lg);">
        FYPair — CSP600 Project Proposal &amp; CSP650 Final Project · Faculty of Computer &amp; Mathematical Sciences, UiTM Jasin
    </footer>
</body>
</html>
<?php /**PATH C:\laragon\www\FYPair\resources\views/welcome.blade.php ENDPATH**/ ?>
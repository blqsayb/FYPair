<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e($title ?? 'Sign in'); ?> · FYPair</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</head>
<body>
    <div class="auth-wrap">
        <header class="auth-masthead">
            <a href="<?php echo e(url('/')); ?>" class="wordmark">FYP<span>air</span></a>
            <p class="issue">Faculty of Computer &amp; Mathematical Sciences · UiTM Jasin</p>
            <div class="rules" aria-hidden="true"></div>
        </header>

        <?php if(session('status')): ?>
            <div class="notice notice-ok" role="status"><?php echo e(session('status')); ?></div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="notice notice-danger" role="alert">
                <strong>Something needs attention.</strong>
                <ul class="mt-1 list-disc pl-5">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php echo e($slot); ?>


        <footer class="auth-foot">
            FYPair — FYP Supervisor Recommendation &amp; Progress Monitoring · CSP600 / CSP650
        </footer>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\FYPair\resources\views/components/guest-layout.blade.php ENDPATH**/ ?>
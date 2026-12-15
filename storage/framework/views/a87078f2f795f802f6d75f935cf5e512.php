<?php if (isset($component)) { $__componentOriginalcb8170ac00b272413fe5b25f86fc5e3a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcb8170ac00b272413fe5b25f86fc5e3a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.guest-layout','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('guest-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <section class="auth-card">
        <h1 class="text-2xl">Welcome back</h1>
        <p style="color: var(--color-ink-2); margin: 0.25rem 0 1.5rem; font-size: var(--text-sm);">
            Sign in to continue your FYP journey.
        </p>

        <form method="POST" action="<?php echo e(route('login')); ?>" id="login-form">
            <?php echo csrf_field(); ?>

            <div class="field">
                <label for="email">Email address</label>
                <input id="email" class="input" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus autocomplete="username">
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
                <?php if(Route::has('password.request')): ?>
                    <a href="<?php echo e(route('password.request')); ?>" style="font-size: var(--text-sm);">Forgot your password?</a>
                <?php endif; ?>

                <button type="submit" class="btn btn-accent">Sign in</button>
            </div>
        </form>
    </section>

    <p style="text-align: center; margin-top: var(--space-md); font-size: var(--text-sm);">
        New student? <a href="<?php echo e(route('register')); ?>">Create an account</a>
    </p>

    <?php if(app()->environment('local')): ?>
        <section class="auth-card" style="margin-top: var(--space-md);">
            <p style="font-size: var(--text-xs); color: var(--color-ink-3); letter-spacing: 0.08em; text-transform: uppercase; margin: 0 0 var(--space-2xs); text-align: center;">
                Demo accounts · one-click login
            </p>
            <div style="display: flex; gap: var(--space-2xs); justify-content: center; flex-wrap: wrap;">
                <a href="<?php echo e(route('demo.login', 'student-csp600')); ?>" class="btn btn-sm btn-secondary">Student (CSP600)</a>
                <a href="<?php echo e(route('demo.login', 'student')); ?>" class="btn btn-sm btn-secondary">Student (CSP650)</a>
                <a href="<?php echo e(route('demo.login', 'supervisor')); ?>" class="btn btn-sm btn-secondary">Supervisor</a>
                <a href="<?php echo e(route('demo.login', 'coordinator')); ?>" class="btn btn-sm btn-secondary">FYP Coordinator</a>
            </div>
        </section>
    <?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcb8170ac00b272413fe5b25f86fc5e3a)): ?>
<?php $attributes = $__attributesOriginalcb8170ac00b272413fe5b25f86fc5e3a; ?>
<?php unset($__attributesOriginalcb8170ac00b272413fe5b25f86fc5e3a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcb8170ac00b272413fe5b25f86fc5e3a)): ?>
<?php $component = $__componentOriginalcb8170ac00b272413fe5b25f86fc5e3a; ?>
<?php unset($__componentOriginalcb8170ac00b272413fe5b25f86fc5e3a); ?>
<?php endif; ?>
<?php /**PATH C:\laragon\www\FYPair\resources\views/auth/login.blade.php ENDPATH**/ ?>
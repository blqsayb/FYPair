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
        <h1 class="text-2xl">Verify your email address</h1>
        <p style="color: var(--color-ink-2); margin: 0.25rem 0 1.5rem; font-size: var(--text-sm);">
            <?php if(session('status') === 'verification-link-sent'): ?>
                A new verification link has been sent to the email address you provided during registration.
            <?php else: ?>
                Thanks for signing up! Before continuing, please verify your email address by clicking the link we just emailed you.
                If you didn't receive the email, we will gladly send you another.
            <?php endif; ?>
        </p>

        <div class="stack">
            <?php if(session('status') === 'verification-link-sent'): ?>
                <p class="text-sm" style="color: var(--color-ok);">
                    Check your inbox and follow the link to activate notifications.
                </p>
            <?php endif; ?>

            <div style="display: flex; gap: var(--space-sm); flex-wrap: wrap;">
                <form method="POST" action="<?php echo e(route('verification.send')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-secondary">Resend verification email</button>
                </form>

                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-secondary">Sign out</button>
                </form>
            </div>
        </div>
    </section>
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
<?php /**PATH C:\laragon\www\FYPair\resources\views/auth/verify-email.blade.php ENDPATH**/ ?>
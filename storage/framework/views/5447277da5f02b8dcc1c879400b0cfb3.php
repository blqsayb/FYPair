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
        <h1 class="text-2xl">Create your student account</h1>
        <p style="color: var(--color-ink-2); margin: 0.25rem 0 1.5rem; font-size: var(--text-sm);">
            Registration is for FSKM students taking CSP600 or CSP650. Supervisor and coordinator accounts are created by the FYP coordinator.
        </p>

        <form method="POST" action="<?php echo e(route('register')); ?>">
            <?php echo csrf_field(); ?>

            <div class="field">
                <label for="name">Full name</label>
                <input id="name" class="input" type="text" name="name" value="<?php echo e(old('name')); ?>" required autofocus autocomplete="name">
            </div>

            <div class="field">
                <label for="email">Email address</label>
                <input id="email" class="input" type="email" name="email" value="<?php echo e(old('email')); ?>" required autocomplete="username">
            </div>

            <div class="field">
                <label for="staff_or_student_id">Student ID</label>
                <input id="staff_or_student_id" class="input" type="text" name="staff_or_student_id" value="<?php echo e(old('staff_or_student_id')); ?>" required>
            </div>

            <div class="field">
                <label for="program">Programme</label>
                <select id="program" class="select" name="program" required>
                    <?php $__currentLoopData = \App\Models\User::PROGRAMS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $program): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($program); ?>" <?php echo e(old('program') === $program ? 'selected' : ''); ?>><?php echo e($program); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="field">
                <label for="course_stage">FYP course stage</label>
                <select id="course_stage" class="select" name="course_stage" required>
                    <option value="CSP600" <?php echo e(old('course_stage') === 'CSP600' ? 'selected' : ''); ?>>CSP600 — Project Proposal</option>
                    <option value="CSP650" <?php echo e(old('course_stage') === 'CSP650' ? 'selected' : ''); ?>>CSP650 — Final Project</option>
                </select>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" class="input" type="password" name="password" required autocomplete="new-password">
            </div>

            <div class="field">
                <label for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" class="input" type="password" name="password_confirmation" required autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-accent" style="width: 100%;">Create account</button>
        </form>
    </section>

    <p style="text-align: center; margin-top: var(--space-md); font-size: var(--text-sm);">
        Already registered? <a href="<?php echo e(route('login')); ?>">Sign in</a>
    </p>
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
<?php /**PATH C:\laragon\www\FYPair\resources\views/auth/register.blade.php ENDPATH**/ ?>
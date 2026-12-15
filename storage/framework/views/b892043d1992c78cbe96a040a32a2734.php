<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Profile']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Profile']); ?>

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
                <?php if (isset($component)) { $__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.avatar','data' => ['user' => $user,'size' => 72]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('avatar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user),'size' => 72]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b)): ?>
<?php $attributes = $__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b; ?>
<?php unset($__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b)): ?>
<?php $component = $__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b; ?>
<?php unset($__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b); ?>
<?php endif; ?>
                <div class="stack" style="flex: 1; min-width: 12rem;">
                    <form method="POST" action="<?php echo e(route('profile.photo.update')); ?>" enctype="multipart/form-data" style="display: flex; gap: var(--space-2xs); flex-wrap: wrap; align-items: center;">
                        <?php echo csrf_field(); ?>
                        <input class="input" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp" required style="flex: 1 1 10rem; margin-bottom: 0;">
                        <button type="submit" class="btn btn-sm btn-accent">Upload</button>
                    </form>
                    <?php if($user->profile_photo_path): ?>
                        <form method="POST" action="<?php echo e(route('profile.photo.destroy')); ?>">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-sm btn-secondary">Remove photo</button>
                        </form>
                    <?php else: ?>
                        <p class="text-sm" style="color: var(--color-ink-3); margin: 0;">JPG, PNG or WEBP up to 1 MB. Shown beside your name across FYPair.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <form method="POST" action="<?php echo e(route('profile.update')); ?>" class="panel" style="margin: 0;">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>

            <div class="field">
                <label for="name">Full name</label>
                <input id="name" class="input" type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>" required>
            </div>

            <div class="field">
                <label for="email">Email address</label>
                <input id="email" class="input" type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" required>
            </div>

            <?php if($user->isStudent()): ?>
                <div class="field">
                    <label for="program">Programme</label>
                    <select id="program" class="select" name="program">
                        <?php $__currentLoopData = \App\Models\User::PROGRAMS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $program): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($program); ?>" <?php echo e(old('program', $user->program) === $program ? 'selected' : ''); ?>><?php echo e($program); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="field">
                    <label for="course_stage">FYP course stage</label>
                    <select id="course_stage" class="select" name="course_stage">
                        <option value="CSP600" <?php echo e(old('course_stage', $user->course_stage?->value) === 'CSP600' ? 'selected' : ''); ?>>CSP600 — Project Proposal</option>
                        <option value="CSP650" <?php echo e(old('course_stage', $user->course_stage?->value) === 'CSP650' ? 'selected' : ''); ?>>CSP650 — Final Project</option>
                    </select>
                </div>
            <?php endif; ?>

            <div class="field">
                <label for="email_notifications_enabled" style="font-weight: 400; display: flex; gap: 0.5rem; align-items: center; cursor: pointer;">
                    <input id="email_notifications_enabled" type="checkbox" name="email_notifications_enabled" <?php echo e(old('email_notifications_enabled', $user->email_notifications_enabled) ? 'checked' : ''); ?>>
                    Email me notifications (requests, deadlines, feedback, announcements)
                </label>
            </div>

            <button type="submit" class="btn btn-accent">Save changes</button>
        </form>

        <div class="panel" style="margin: 0;">
            <h2 class="text-xl">Account</h2>
            <div class="stack text-sm" style="color: var(--color-ink-2);">
                <p style="margin: 0;">
                    <strong style="color: var(--color-ink);"><?php echo e($user->role->label()); ?></strong><br>
                    <?php if($user->staff_or_student_id): ?>
                        <span class="num"><?php echo e($user->staff_or_student_id); ?></span>
                    <?php endif; ?>
                </p>
                <?php if($user->isStudent()): ?>
                    <p style="margin: 0;">
                        <?php echo e($user->course_stage?->label()); ?><br><?php echo e($user->program); ?>

                    </p>
                <?php endif; ?>

                <hr class="divider">

                <form method="POST" action="<?php echo e(route('password.update')); ?>">
                    <?php echo csrf_field(); ?>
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
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4619374cef299e94fd7263111d0abc69)): ?>
<?php $attributes = $__attributesOriginal4619374cef299e94fd7263111d0abc69; ?>
<?php unset($__attributesOriginal4619374cef299e94fd7263111d0abc69); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4619374cef299e94fd7263111d0abc69)): ?>
<?php $component = $__componentOriginal4619374cef299e94fd7263111d0abc69; ?>
<?php unset($__componentOriginal4619374cef299e94fd7263111d0abc69); ?>
<?php endif; ?>
<?php /**PATH C:\laragon\www\FYPair\resources\views/profile/edit.blade.php ENDPATH**/ ?>
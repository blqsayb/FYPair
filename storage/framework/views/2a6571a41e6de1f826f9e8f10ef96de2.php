<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Supervisor match']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Supervisor match']); ?>

    <header class="page-head">
        <div>
            <h1 class="text-3xl">AI supervisor recommendations</h1>
            <p class="lede">
                Your topic is matched against each lecturer's research interests, expertise
                and supervision capacity. Match scores are semantic — a higher score means
                a closer research fit, not a guarantee of acceptance.
            </p>
        </div>
    </header>

    <?php if($hasProject ?? false): ?>
        <div class="notice notice-warn" role="note">
            You already have a supervisor and an active project — these matches are for
            reference only. You cannot send a new supervision request.
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('student.recommendations.check')); ?>" class="panel" style="max-width: 46rem;">
        <?php echo csrf_field(); ?>

        <div class="field">
            <label for="title">Proposed project title</label>
            <input id="title" class="input" type="text" name="title" value="<?php echo e(old('title', $query['title'] ?? '')); ?>" required maxlength="300">
        </div>

        <div class="field">
            <label for="abstract">Short description / abstract</label>
            <textarea id="abstract" class="textarea" name="abstract" maxlength="4000"><?php echo e(old('abstract', $query['abstract'] ?? '')); ?></textarea>
        </div>

        <div class="field">
            <label for="keywords">Keywords</label>
            <input id="keywords" class="input" type="text" name="keywords" value="<?php echo e(old('keywords', $query['keywords'] ?? '')); ?>" maxlength="300">
        </div>

        <button type="submit" class="btn btn-accent">Recommend supervisors</button>
    </form>

    <?php if(! is_null($recommendations)): ?>
        <?php if($offline ?? false): ?>
            <div class="notice notice-warn" role="alert">
                The AI matching service is offline. Start it with
                <code>cd python-service && venv\Scripts\activate && uvicorn main:app --port 8001</code>,
                then try again.
            </div>
        <?php else: ?>
            <section style="max-width: 52rem;">
                <h2 class="text-2xl" style="margin-top: var(--space-lg);">Recommended supervisors</h2>

                <?php if($recommendations->isEmpty()): ?>
                    <p class="text-sm" style="color: var(--color-ink-3);">No supervisors available to match.</p>
                <?php else: ?>
                    <?php $__currentLoopData = $recommendations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $rec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="panel <?php echo e($i === 0 ? 'panel-lavender' : ''); ?>" style="margin-top: var(--space-sm);">
                            <div style="display: flex; justify-content: space-between; gap: var(--space-sm); flex-wrap: wrap; align-items: baseline;">
                                <div style="display: flex; gap: var(--space-sm); align-items: center; min-width: 0;">
                                    <?php if (isset($component)) { $__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.avatar','data' => ['user' => $rec['supervisor'],'size' => 56]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('avatar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($rec['supervisor']),'size' => 56]); ?>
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
                                    <div>
                                        <h3 class="text-xl" style="margin-bottom: 0;">
                                            <?php echo e($rec['supervisor']->name); ?>

                                            <?php if($i === 0): ?>
                                                <span class="badge badge-accent" style="margin-left: var(--space-2xs);">Best match</span>
                                            <?php endif; ?>
                                        </h3>
                                        <?php $__currentLoopData = $rec['profile']->expertiseTags(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="tag"><?php echo e($tag); ?></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                                <div style="text-align: right; min-width: 7rem;">
                                    <span class="score" style="font-size: var(--text-xl); <?php echo e($rec['available_slots'] > 0 ? '' : 'color: var(--color-ink-3);'); ?>">
                                        <?php echo e(number_format($rec['score'], 1)); ?>%
                                    </span>
                                    <span class="score-bar"><span style="width: <?php echo e((int) $rec['score']); ?>%;"></span></span>
                                    <span class="badge <?php echo e($rec['available_slots'] > 0 ? 'badge-ok' : 'badge-danger'); ?>">
                                        <?php echo e($rec['available_slots'] > 0 ? $rec['available_slots'] . ' slot' . ($rec['available_slots'] > 1 ? 's' : '') . ' left' : 'Full'); ?>

                                    </span>
                                </div>
                            </div>

                            <?php if($rec['profile']->bio): ?>
                                <p class="text-sm" style="color: var(--color-ink-2); margin-top: var(--space-xs); margin-bottom: 0;">
                                    <?php echo e($rec['profile']->bio); ?>

                                </p>
                            <?php endif; ?>

                            <div style="margin-top: var(--space-sm);">
                                <?php if(($hasProject ?? false)): ?>
                                    <span class="badge badge-neutral">Supervision locked — you already have a supervisor</span>
                                <?php elseif($rec['available_slots'] > 0): ?>
                                    <a href="<?php echo e(route('student.requests.create', $rec['supervisor'])); ?>" class="btn btn-sm <?php echo e($i === 0 ? 'btn-accent' : 'btn-secondary'); ?>">Request supervision</a>
                                <?php else: ?>
                                    <span class="text-sm" style="color: var(--color-ink-3);">Supervision quota full.</span>
                                <?php endif; ?>
                                <span class="text-sm" style="color: var(--color-ink-3); margin-left: var(--space-sm);">
                                    Load <?php echo e($rec['profile']->current_load); ?>/<?php echo e($rec['profile']->max_capacity); ?>

                                </span>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    <?php endif; ?>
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
<?php /**PATH C:\laragon\www\FYPair\resources\views/student/recommendations.blade.php ENDPATH**/ ?>
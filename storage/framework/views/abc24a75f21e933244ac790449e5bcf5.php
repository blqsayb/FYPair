<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Dashboard']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Dashboard']); ?>

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Supervision dashboard</h1>
            <p class="lede">
                <?php if($profile): ?>
                    Load <span class="num" style="font-weight: 600;"><?php echo e($profile->current_load); ?>/<?php echo e($profile->max_capacity); ?></span>
                    · <?php echo e($profile->availableSlots()); ?> slot(s) remaining
                <?php endif; ?>
            </p>
        </div>
        <a href="<?php echo e(route('supervisor.requests.index')); ?>" class="btn btn-accent">
            Review requests
            <?php if($pendingRequests > 0): ?>
                (<?php echo e($pendingRequests); ?> pending)
            <?php endif; ?>
        </a>
    </header>

    <?php if($projects->isEmpty()): ?>
        <section class="panel panel-lavender">
            <h2 class="text-xl">No supervisees yet</h2>
            <p class="text-sm" style="color: var(--color-ink-2); margin: 0;">
                Approve a supervision request and the student will appear here with their
                milestone progress.
            </p>
        </section>
    <?php else: ?>
        <section class="panel">
            <h2 class="text-xl">Your supervisees</h2>
            <div class="tbl-wrap">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Project</th>
                            <th class="num">Progress</th>
                            <th class="num">Overdue</th>
                            <th class="num">Pending review</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <strong><?php echo e($project->student->name); ?></strong><br>
                                    <span class="num" style="color: var(--color-ink-3);"><?php echo e($project->student->staff_or_student_id); ?></span>
                                </td>
                                <td style="max-width: 30ch;"><?php echo e($project->title); ?><br><span class="badge badge-neutral"><?php echo e($project->course_code->value); ?></span></td>
                                <td class="num" style="min-width: 7rem;">
                                    <span style="font-weight: 600;"><?php echo e($project->overall_progress); ?>%</span>
                                    <span class="meter"><span style="width: <?php echo e($project->overall_progress); ?>%;"></span></span>
                                </td>
                                <td class="num">
                                    <?php if($project->overdue_milestones > 0): ?>
                                        <span class="badge badge-danger"><?php echo e($project->overdue_milestones); ?></span>
                                    <?php else: ?>
                                        <span style="color: var(--color-ink-3);">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="num">
                                    <?php ($pending = $project->submissions->where('status.value', 'pending')->count()); ?>
                                    <?php if($pending > 0): ?>
                                        <a href="<?php echo e(route('supervisor.submissions.index')); ?>"><span class="badge badge-warn"><?php echo e($pending); ?></span></a>
                                    <?php else: ?>
                                        <span style="color: var(--color-ink-3);">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </section>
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
<?php /**PATH C:\laragon\www\FYPair\resources\views/supervisor/dashboard.blade.php ENDPATH**/ ?>
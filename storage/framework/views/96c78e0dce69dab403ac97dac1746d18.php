<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Cohort dashboard']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Cohort dashboard']); ?>

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Cohort overview</h1>
            <p class="lede">CSP600 &amp; CSP650 progress, allocation health and at-risk students across the faculty.</p>
        </div>
        <div style="display: flex; gap: var(--space-sm); flex-wrap: wrap;">
            <a href="<?php echo e(route('coordinator.reports.progress.csv')); ?>" class="btn btn-secondary">Export CSV</a>
            <a href="<?php echo e(route('coordinator.reports.progress.pdf')); ?>" class="btn btn-secondary">Export PDF</a>
        </div>
    </header>

    <section class="grid-2">
        <div class="panel panel-sky">
            <span class="panel-kicker">Cohort</span>
            <h2 class="text-xl">Matching status</h2>
            <div class="tbl-wrap">
                <table class="tbl">
                    <thead><tr><th></th><th class="num">Students</th></tr></thead>
                    <tbody>
                        <tr><td>Matched with a supervisor</td><td class="num"><strong><?php echo e($stats['matched']); ?></strong></td></tr>
                        <tr><td>Request pending</td><td class="num"><?php echo e($stats['pending']); ?></td></tr>
                        <tr><td>Not yet requested</td><td class="num"><?php echo e($stats['unmatched']); ?></td></tr>
                        <tr><td>Total students</td><td class="num"><?php echo e($stats['total_students']); ?></td></tr>
                    </tbody>
                </table>
            </div>
            <p class="text-sm" style="margin-bottom: 0;">
                <a href="<?php echo e(route('coordinator.allocation.index')); ?>">Manage allocation →</a>
            </p>
        </div>

        <div class="panel panel-lavender">
            <span class="panel-kicker">Stages</span>
            <h2 class="text-xl">By course stage</h2>
            <div class="tbl-wrap">
                <table class="tbl">
                    <thead><tr><th>Stage</th><th class="num">Students</th><th class="num">Matched</th><th class="num">Avg progress</th></tr></thead>
                    <tbody>
                        <?php $__currentLoopData = $stats['stages']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($code); ?></td>
                                <td class="num"><?php echo e($row['students']); ?></td>
                                <td class="num"><?php echo e($row['matched']); ?></td>
                                <td class="num"><?php echo e($row['avg_progress']); ?>%</td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="panel">
        <h2 class="text-xl">Supervisor workload</h2>
        <div class="tbl-wrap">
            <table class="tbl">
                <thead><tr><th>Supervisor</th><th class="num">Load</th><th class="num">Capacity</th><th>Utilisation</th></tr></thead>
                <tbody>
                    <?php $__currentLoopData = $supervisorLoad; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($row['name']); ?></td>
                            <td class="num"><?php echo e($row['load']); ?></td>
                            <td class="num"><?php echo e($row['capacity']); ?></td>
                            <td style="min-width: 10rem;">
                                <span class="num text-sm" style="font-weight: 600;"><?php echo e($row['utilisation']); ?>%</span>
                                <span class="meter"><span style="width: <?php echo e($row['utilisation']); ?>%; <?php echo e($row['utilisation'] >= 100 ? 'background: var(--color-danger);' : ''); ?>"></span></span>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel <?php echo e($atRisk->isEmpty() ? 'panel-mint' : 'panel-rose'); ?>">
        <h2 class="text-xl">At-risk students</h2>
        <?php if($atRisk->isEmpty()): ?>
            <p class="text-sm" style="color: var(--color-ok); margin: 0;">
                No students with overdue milestones right now.
            </p>
        <?php else: ?>
            <div class="tbl-wrap">
                <table class="tbl">
                    <thead><tr><th>Student</th><th>Stage</th><th>Supervisor</th><th class="num">Overdue milestones</th></tr></thead>
                    <tbody>
                        <?php $__currentLoopData = $atRisk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><strong><?php echo e($row['student']->name); ?></strong><br><span class="num" style="color: var(--color-ink-3);"><?php echo e($row['student']->staff_or_student_id); ?></span></td>
                                <td><?php echo e($row['student']->course_stage?->value); ?></td>
                                <td><?php echo e($row['student']->studentProject->supervisor->name); ?></td>
                                <td class="num"><span class="badge badge-danger"><?php echo e($row['overdue']); ?></span></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="panel">
        <h2 class="text-xl">Upcoming deadlines</h2>
        <div class="tbl-wrap">
            <table class="tbl">
                <thead><tr><th>Milestone</th><th>Stage</th><th class="col-end">Due</th></tr></thead>
                <tbody>
                    <?php $__currentLoopData = $upcomingMilestones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $milestone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><strong><?php echo e($milestone->title); ?></strong></td>
                            <td><span class="badge badge-neutral"><?php echo e($milestone->course_code->value); ?></span></td>
                            <td class="col-end num">
                                <span class="due-date num">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/></svg>
                                    <?php echo e($milestone->due_date->format('d M Y')); ?>

                                </span>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <p class="text-sm" style="margin-bottom: 0;">
            <a href="<?php echo e(route('coordinator.milestones.index')); ?>">Manage milestones →</a>
            · <?php echo e($overdueMilestoneCount); ?> milestone deadline(s) already passed.
        </p>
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
<?php /**PATH C:\laragon\www\FYPair\resources\views/coordinator/dashboard.blade.php ENDPATH**/ ?>
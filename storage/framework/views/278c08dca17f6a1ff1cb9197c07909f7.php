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
            <h1 class="text-3xl">Good <?php echo e(now()->format('H') < 12 ? 'morning' : (now()->format('H') < 18 ? 'afternoon' : 'evening')); ?>, <?php echo e(strtok($user->name, ' ')); ?>.</h1>
            <p class="lede">
                <?php echo e($user->course_stage?->label() ?? 'FYP'); ?> · <?php echo e($user->program); ?> ·
                <span class="num"><?php echo e($user->staff_or_student_id); ?></span>
            </p>
        </div>
    </header>

    <?php if(! $project && ! $activeRequest): ?>
        <section class="panel panel-lavender">
            <span class="panel-kicker">Getting started</span>
            <h2 class="text-xl">Start here — three steps to a supervisor</h2>
            <div class="stack">
                <p class="text-sm" style="color: var(--color-ink-2);">
                    You don't have a supervisor yet. The recommended path:
                </p>
                <ol class="stack text-sm" style="list-style: decimal; padding-left: 1.25rem;">
                    <li><a href="<?php echo e(route('student.screening.index')); ?>">Screen your topic</a> against past FYPs to avoid near-duplicates.</li>
                    <li><a href="<?php echo e(route('student.recommendations.index')); ?>">Get supervisor recommendations</a> based on your topic's semantic match.</li>
                    <li><a href="<?php echo e(route('student.requests.index')); ?>">Send one request</a> to your chosen supervisor.</li>
                </ol>
            </div>
        </section>
    <?php elseif(! $project && $activeRequest): ?>
        <section class="panel panel-peach">
            <h2 class="text-xl">Your request is <?php echo e($activeRequest->status->value); ?></h2>
            <div class="stack">
                <p class="text-sm">
                    <strong><?php echo e($activeRequest->proposed_title); ?></strong><br>
                    Sent to <?php echo e($activeRequest->supervisor->name); ?>

                    <?php if($activeRequest->responded_at): ?>
                        · responded <?php echo e($activeRequest->responded_at->format('d M Y')); ?>

                    <?php endif; ?>
                </p>
                <?php if($activeRequest->status->value === 'rejected'): ?>
                    <div class="notice notice-warn" style="margin-bottom: 0;">
                        Declined<?php echo e($activeRequest->remarks ? ': ' . $activeRequest->remarks : ''); ?>.
                        You may now <a href="<?php echo e(route('student.requests.index')); ?>">send a new request</a>.
                    </div>
                <?php else: ?>
                    <p class="text-sm" style="color: var(--color-ink-3);">
                        While your request is <?php echo e($activeRequest->status->value); ?>, you cannot send another. Milestones and consultations unlock once a supervisor approves.
                    </p>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if($project): ?>
        <section class="grid-2">
            <div class="panel panel-sky">
                <span class="panel-kicker"><?php echo e($project->course_code->value); ?></span>
                <h2 class="text-xl">Your project</h2>
                <div class="stack text-sm">
                    <div>
                        <strong><?php echo e($project->title); ?></strong><br>
                        <?php echo e($project->course_code->label()); ?> · supervised by
                        <a href="<?php echo e(route('messages.index', ['with' => $project->supervisor_id])); ?>"><?php echo e($project->supervisor->name); ?></a>
                    </div>
                    <div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-3xs);">
                            <span style="color: var(--color-ink-3);">Overall progress</span>
                            <span class="num" style="font-weight: 600;"><?php echo e($project->overall_progress); ?>%</span>
                        </div>
                        <div class="meter"><span style="width: <?php echo e($project->overall_progress); ?>%;"></span></div>
                    </div>
                    <p><a href="<?php echo e(route('student.milestones.index')); ?>">Milestones &amp; submissions →</a></p>
                </div>
            </div>

            <div class="panel panel-peach">
                <span class="panel-kicker">Schedule</span>
                <h2 class="text-xl">Next consultation</h2>
                <?php if($nextConsultation): ?>
                    <div class="stack text-sm">
                        <p>
                            <strong><?php echo e($nextConsultation->slot->slot_date->format('D, d M Y')); ?></strong><br>
                            <?php echo e($nextConsultation->slot->start_time->format('H:i')); ?>–<?php echo e($nextConsultation->slot->end_time->format('H:i')); ?>

                            · <?php echo e($nextConsultation->slot->mode->label()); ?>

                        </p>
                        <?php if($nextConsultation->agenda): ?>
                            <p style="color: var(--color-ink-2);">Agenda: <?php echo e($nextConsultation->agenda); ?></p>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <p class="text-sm" style="color: var(--color-ink-2);">
                        No consultation booked. <a href="<?php echo e(route('student.consultations.index')); ?>">Browse your supervisor's slots →</a>
                    </p>
                <?php endif; ?>
            </div>
        </section>

        <section class="panel">
            <div class="panel-head">
                <h2 class="text-xl">Upcoming milestones</h2>
                <?php if($upcomingMilestones->isNotEmpty()): ?>
                    <a href="<?php echo e(route('student.milestones.index')); ?>" class="text-sm">All milestones →</a>
                <?php endif; ?>
            </div>
            <?php if($upcomingMilestones->isEmpty()): ?>
                <p class="text-sm" style="color: var(--color-ink-3); margin: 0;">No upcoming milestones.</p>
            <?php else: ?>
                <div class="milestone-list">
                    <?php $__currentLoopData = $upcomingMilestones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $milestone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php ($daysLeft = (int) now()->startOfDay()->diffInDays($milestone->due_date->copy()->startOfDay(), false)); ?>
                        <div class="milestone-item">
                            <div class="milestone-title-group">
                                <span class="milestone-dot <?php echo e($daysLeft < 0 ? 'is-overdue' : ($daysLeft <= 7 ? 'is-soon' : '')); ?>" aria-hidden="true"></span>
                                <span><?php echo e($milestone->title); ?></span>
                            </div>
                            <div class="due-group">
                                <?php if($daysLeft < 0): ?>
                                    <span class="badge badge-danger">Overdue</span>
                                <?php elseif($daysLeft === 0): ?>
                                    <span class="badge badge-warn">Due today</span>
                                <?php elseif($daysLeft === 1): ?>
                                    <span class="badge badge-warn">Tomorrow</span>
                                <?php elseif($daysLeft <= 7): ?>
                                    <span class="badge badge-warn num">In <?php echo e($daysLeft); ?> days</span>
                                <?php else: ?>
                                    <span class="badge badge-accent num">In <?php echo e($daysLeft); ?> days</span>
                                <?php endif; ?>
                                <span class="due-date num">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/></svg>
                                    <?php echo e($milestone->due_date->format('d M Y')); ?>

                                </span>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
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
<?php /**PATH C:\laragon\www\FYPair\resources\views/student/dashboard.blade.php ENDPATH**/ ?>
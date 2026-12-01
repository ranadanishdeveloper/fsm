<?php $__env->startSection('page-title'); ?>
    <?php echo e(__('Work Order Status')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a>
        </li>
        <li class="breadcrumb-item active">
            <?php echo e(__('Work Order Status')); ?>

        </li>
    </ul>
<?php $__env->stopSection(); ?>

<?php
    $pipelines = [];
    foreach ($stages as $stage) {
        $pipelines[] = 'applicant-' . $stage->id;
    }
?>

<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane show active" id="kanban-1" role="tabpanel">
                            <div class="pc-kanban-wrapper" data-plugin="dragula" data-containers='<?php echo json_encode($pipelines); ?>'>

                                <?php $__currentLoopData = $stages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="pc-kanban-column kanban-column">
                                        <div class="pc-kanban-header">
                                            <h4>
                                                <?php echo e($stage->title); ?>

                                                <span class="countTodo counts">
                                                    (<?php echo e($stage->requests->count()); ?>)
                                                </span>
                                            </h4>
                                        </div>
                                        <div class="pc-kanban-body">
                                            <div class="pc-kanban-cards secondary" id="applicant-<?php echo e($stage->id); ?>"
                                                data-stageId="<?php echo e($stage->id); ?>">

                                                <?php $__currentLoopData = $stage->requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                                    <div class="card border" data-applicantId="<?php echo e($request->id); ?>">
                                                        <div class="card-body px-3 py-3">

                                                            <div class="float-end">
                                                                <?php if(Gate::check('show work order') || Gate::check('edit work order') || Gate::check('delete work order')): ?>
                                                                    <div class="dropdown">
                                                                        <a class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
                                                                            href="#" data-bs-toggle="dropdown"
                                                                            aria-haspopup="true" aria-expanded="false">
                                                                            <i class="ti ti-dots f-18"></i>
                                                                        </a>
                                                                        <div
                                                                            class="dropdown-menu dropdown-menu-end drop-kanban">

                                                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('show work order')): ?>
                                                                                <a class="dropdown-item tn-link-secondary text-secondary"
                                                                                    href="<?php echo e(route('workorder.show', encrypt($request->id))); ?>"
                                                                                    data-bs-toggle="tooltip"
                                                                                    data-bs-original-title="<?php echo e(__('Work Order Detail')); ?>">
                                                                                    <i class="ti ti-eye me-1"></i>
                                                                                    <?php echo e(__('View')); ?>

                                                                                </a>
                                                                            <?php endif; ?>

                                                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit work order')): ?>
                                                                                <a class="dropdown-item btn-link-secondary text-secondary"
                                                                                    href="<?php echo e(route('workorder.edit', encrypt($request->id))); ?>"
                                                                                    data-bs-toggle="tooltip"
                                                                                    data-bs-original-title="<?php echo e(__('Edit')); ?>">
                                                                                    <i data-feather="edit"></i>
                                                                                    <?php echo e(__('Edit')); ?>

                                                                                </a>
                                                                            <?php endif; ?>

                                                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete work order')): ?>
                                                                                <?php echo Form::open([
                                                                                    'method' => 'DELETE',
                                                                                    'route' => ['workorder.destroy', encrypt($request->id)],
                                                                                    'class' => 'd-inline w-100',
                                                                                ]); ?>

                                                                                <a class="dropdown-item common_confirm_dialog"
                                                                                    data-actions="<?php echo e(__('Work Order')); ?>"
                                                                                    href="#">
                                                                                    <i class="ti ti-trash me-1"></i>
                                                                                    <?php echo e(__('Delete')); ?>

                                                                                </a>
                                                                                <?php echo Form::close(); ?>

                                                                            <?php endif; ?>

                                                                        </div>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>

                                                            <div class="link-secondary text-sm mt-1">
                                                                <strong><?php echo e($request->wo_detail); ?></strong>
                                                            </div>
                                                            <div class="link-secondary text-sm mt-1">
                                                                <span><?php echo e(__('Client')); ?> :</span>
                                                                <?php echo e(optional($request->clients)->name ?? '-'); ?>

                                                            </div>
                                                            <div class="link-secondary text-sm mt-1">
                                                                <span><?php echo e(__('Asset')); ?> :</span>
                                                                <?php echo e(optional($request->assets)->name ?? '-'); ?>

                                                            </div>
                                                            <div class="link-secondary text-sm mt-1">
                                                                <span><?php echo e(__('Assign')); ?> :</span>
                                                                <?php echo e(optional($request->assigned)->name ?? '-'); ?>

                                                            </div>
                                                            <div class="link-secondary text-sm mt-1">
                                                                <span><?php echo e(__('Due Date')); ?> :</span>
                                                                <?php echo e(dateFormat($request->due_date)); ?>

                                                            </div>

                                                        </div>
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script-page'); ?>
    <script src="<?php echo e(asset('assets/js/plugins/dragula.min.js')); ?>"></script>
    <script>
        var tc = document.querySelectorAll('.pc-kanban-body');
        for (var t = 0; t < tc.length; t++) {
            new SimpleBar(tc[t]);
        }

        ! function(a) {
            "use strict";
            var t = function() {
                this.$body = a("body")
            };
            t.prototype.init = function() {
                a('[data-plugin="dragula"]').each(function() {
                    var t = a(this).data("containers"),
                        n = [];
                    if (t)
                        for (var i = 0; i < t.length; i++) n.push(a("#" + t[i])[0]);
                    else n = [a(this)[0]];

                    var r = a(this).data("handleclass");
                    r ? dragula(n, {
                        moves: function(a, t, n) {
                            return n.classList.contains(r)
                        }
                    }) : dragula(n).on('drop', function(el, targetResult, sourceResult, sibling) {

                        var applicantOrder = [];
                        $("#" + targetResult.id + " > div").each(function() {
                            applicantOrder[$(this).index()] = $(this).attr('data-applicantId');
                        });

                        var applicantId = $(el).attr('data-applicantId');
                        var stageId = $(targetResult).attr('data-stageId');


                        let sourceCount = $("#" + sourceResult.id + " > div").length;
                        $("#" + sourceResult.id).closest('.kanban-column').find('.countTodo').text(
                            "(" + sourceCount + ")");

                    
                        let targetCount = $("#" + targetResult.id + " > div").length;
                        $("#" + targetResult.id).closest('.kanban-column').find('.countTodo').text(
                            "(" + targetCount + ")");

                        $.ajax({
                            url: '<?php echo e(route('workorder.change.status')); ?>',
                            type: 'POST',
                            data: {
                                applicantId: applicantId,
                                stageId: stageId,
                                applicantOrder: applicantOrder,
                                "_token": $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(data) {
                                toastrs("Success!",
                                    "Work Order Status updated successfully.", "success"
                                );
                            },
                            error: function() {
                                toastrs("Error!", "Status update failed.", "error");
                            }
                        });
                    });
                });
            };
            a.Dragula = new t;
            a.Dragula.Constructor = t;
        }(window.jQuery);

        ! function(a) {
            "use strict";
            a.Dragula.init()
        }(window.jQuery);
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/itechleadz-solutions/Pictures/FSM/main_file/resources/views/workorder/kanban.blade.php ENDPATH**/ ?>
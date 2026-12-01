<?php $__env->startSection('page-title'); ?>
    <?php echo e(__('Work Order')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#"><?php echo e(__('Work Order')); ?></a>
        </li>
    </ul>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center g-2">
                        <div class="col">
                            <h5><?php echo e(__('Workorder List')); ?></h5>
                        </div>

                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-hover advance-datatable">
                            <thead>
                                <tr>
                                    <th><?php echo e(__('ID')); ?></th>
                                    <th><?php echo e(__('Detail')); ?></th>
                                    <th><?php echo e(__('Type')); ?></th>
                                    <th><?php echo e(__('Client')); ?></th>
                                    <th><?php echo e(__('Asset')); ?></th>
                                    <th><?php echo e(__('Due Date')); ?></th>
                                    <th><?php echo e(__('Priority')); ?></th>
                                    <th><?php echo e(__('Status')); ?></th>
                                    <th><?php echo e(__('Assign')); ?></th>
                                    <th><?php echo e(__('Total')); ?></th>
                                    <th><?php echo e(__('Action')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $workorders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $workorder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e(workOrderPrefix() . $workorder->wo_id); ?></td>
                                        <td><?php echo e($workorder->wo_detail); ?></td>
                                        <td><?php echo e(!empty($workorder->types) ? $workorder->types->type : '-'); ?></td>
                                        <td><?php echo e(!empty($workorder->clients) ? $workorder->clients->name : '-'); ?></td>
                                        <td><?php echo e(!empty($workorder->assets) ? $workorder->assets->name : '-'); ?></td>
                                        <td><?php echo e(dateFormat($workorder->due_date)); ?></td>
                                        <td>
                                            <?php if($workorder->priority == 'low'): ?>
                                                <span
                                                    class="badge text-bg-primary"><?php echo e(\App\Models\WORequest::priority()[$workorder->priority]); ?></span>
                                            <?php elseif($workorder->priority == 'medium'): ?>
                                                <span
                                                    class="badge text-bg-info"><?php echo e(\App\Models\WORequest::priority()[$workorder->priority]); ?></span>
                                            <?php elseif($workorder->priority == 'high'): ?>
                                                <span
                                                    class="badge text-bg-warning"><?php echo e(\App\Models\WORequest::priority()[$workorder->priority]); ?></span>
                                            <?php elseif($workorder->priority == 'critical'): ?>
                                                <span
                                                    class="badge text-bg-danger"><?php echo e(\App\Models\WORequest::priority()[$workorder->priority]); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($workorder->status == 'pending'): ?>
                                                <span
                                                    class="badge text-bg-warning"><?php echo e(\App\Models\Workorder::status()[$workorder->status]); ?></span>
                                            <?php elseif($workorder->status == 'on_hold'): ?>
                                                <span
                                                    class="badge text-bg-primary"><?php echo e(\App\Models\Workorder::status()[$workorder->status]); ?></span>
                                            <?php elseif($workorder->status == 'approved' || $workorder->status == 'completed'): ?>
                                                <span
                                                    class="badge text-bg-success"><?php echo e(\App\Models\Workorder::status()[$workorder->status]); ?></span>
                                            <?php else: ?>
                                                <span
                                                    class="badge text-bg-danger"><?php echo e(\App\Models\Workorder::status()[$workorder->status]); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo e(!empty($workorder->assigned) ? $workorder->assigned->name : '-'); ?></td>
                                        <td><?php echo e(priceFormat($workorder->getWorkorderTotalAmount())); ?></td>

                                        <td>
                                            <div class="cart-action" style="display:flex; align-items:center; gap:4px;">


                                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('duplicate work order')): ?>
                                                    <?php echo Form::open([
                                                        'method' => 'POST',
                                                        'route' => ['workorder.duplicate', encrypt($workorder->id)],
                                                        'class' => 'd-inline',
                                                    ]); ?>

                                                    <a class="avtar avtar-xs btn-link-success text-success duplicate_dialog"
                                                        data-bs-toggle="tooltip" data-bs-original-title="<?php echo e(__('Duplicate')); ?>"
                                                        href="#">
                                                        <i data-feather="copy"></i>
                                                    </a>
                                                    <?php echo Form::close(); ?>

                                                <?php endif; ?>


                                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('show work order')): ?>
                                                    <a class="avtar avtar-xs btn-link-warning text-warning"
                                                        data-bs-toggle="tooltip" data-bs-original-title="<?php echo e(__('Detail')); ?>"
                                                        href="<?php echo e(route('workorder.show', encrypt($workorder->id))); ?>">
                                                        <i data-feather="eye"></i>
                                                    </a>
                                                <?php endif; ?>


                                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit work order')): ?>
                                                    <a class="avtar avtar-xs btn-link-secondary text-secondary"
                                                        data-bs-toggle="tooltip" data-bs-original-title="<?php echo e(__('Edit')); ?>"
                                                        href="<?php echo e(route('workorder.edit', encrypt($workorder->id))); ?>">
                                                        <i data-feather="edit"></i>
                                                    </a>
                                                <?php endif; ?>


                                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete work order')): ?>
                                                    <?php echo Form::open([
                                                        'method' => 'DELETE',
                                                        'route' => ['workorder.destroy', encrypt($workorder->id)],
                                                        'class' => 'd-inline',
                                                    ]); ?>

                                                    <a class="avtar avtar-xs btn-link-danger text-danger common_confirm_dialog"
                                                        data-bs-toggle="tooltip" data-bs-original-title="<?php echo e(__('Delete')); ?>"
                                                        data-actions="<?php echo e(__('Work Order')); ?>" href="#">
                                                        <i data-feather="trash-2"></i>
                                                    </a>
                                                    <?php echo Form::close(); ?>

                                                <?php endif; ?>


                                                <?php if(Gate::check('archive work order')): ?>
                                                    <?php echo Form::open([
                                                        'method' => 'GET',
                                                        'route' => ['workorder.archive', encrypt($workorder->id)],
                                                        'class' => 'd-inline',
                                                    ]); ?>

                                                    <a class="avtar avtar-xs btn-link-secondary text-secondary common_confirm_dialog"
                                                        data-bs-toggle="tooltip"
                                                        data-bs-original-title="<?php echo e(__('Archive')); ?>"
                                                        data-actions="<?php echo e(__('Archive')); ?>" href="#">
                                                        <i class="fas fa-archive" style="font-size:16px;"></i>
                                                    </a>
                                                    <?php echo Form::close(); ?>

                                                <?php endif; ?>

                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script-page'); ?>
    <script>
        $(document).on("click", ".duplicate_dialog", function(e) {
            e.preventDefault();
            var title = $(this).attr("data-dialog-title");
            if (title == undefined) {
                title = "Are you sure you want to duplicate this record?";
            }
            var text = $(this).attr("data-dialog-text");
            if (text == undefined) {
                text = "A new duplicate copy will be created. Do you want to confirm?";
            }
            var dialogForm = $(this).closest("form");
            Swal.fire({
                title: title,
                text: text,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, Duplicate it!",
            }).then((data) => {
                if (data.isConfirmed) {
                    dialogForm.submit();
                }
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/itechleadz-solutions/Pictures/FSM/main_file/resources/views/workorder/index.blade.php ENDPATH**/ ?>
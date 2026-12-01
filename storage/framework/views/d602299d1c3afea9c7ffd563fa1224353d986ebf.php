<?php $__env->startSection('page-title'); ?>
    <?php echo e(__('Leave')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">
                <?php echo e(__('Leave')); ?>

            </a>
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
                            <h5><?php echo e(__('Leave List')); ?></h5>
                        </div>
                        <div class="col-auto">
                            <?php if(Gate::check('create leave')): ?>
                                <a class="btn btn-secondary customModal" href="#" data-size="md"
                                    data-url="<?php echo e(route('leave.create')); ?>" data-title="<?php echo e(__('Create Leave')); ?>">
                                    <i class="ti ti-circle-plus align-text-bottom"></i>
                                    <?php echo e(__('Create Leave')); ?>

                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-hover advance-datatable">
                            <thead>
                                <tr>
                                    <th><?php echo e(__('Employee')); ?></th>
                                    <th><?php echo e(__('Start Date')); ?></th>
                                    <th><?php echo e(__('End Date')); ?></th>
                                    <th><?php echo e(__('Reason')); ?></th>
                                    <th><?php echo e(__('status')); ?></th>
                                    <?php if(Gate::check('edit leave') || Gate::check('delete leave')): ?>
                                        <th><?php echo e(__('Action')); ?></th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $leaves; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leave): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($leave->employees->name); ?> </td>
                                        <td><?php echo e(dateFormat($leave->start_date)); ?> </td>
                                        <td><?php echo e(!empty($leave->end_date) ? dateFormat($leave->end_date) : '-'); ?>


                                        <td><?php echo e(!empty($leave->reason) ? $leave->reason : '-'); ?>

                                        <td>
                                            <?php if($leave->status == 'approved'): ?>
                                                <span
                                                    class="badge text-bg-success"><?php echo e(\App\Models\Leave::status()[$leave->status]); ?></span>
                                            <?php elseif($leave->status == 'pending'): ?>
                                                <span
                                                    class="badge text-bg-info"><?php echo e(\App\Models\Leave::status()[$leave->status]); ?></span>
                                            <?php elseif($leave->status == 'rejected'): ?>
                                                <span
                                                    class="badge text-bg-danger"><?php echo e(\App\Models\Leave::status()[$leave->status]); ?></span>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <?php if(Gate::check('edit leave') || Gate::check('delete leave')): ?>
                                            <td>
                                                <div class="cart-action">
                                                    <?php echo Form::open(['method' => 'DELETE', 'route' => ['leave.destroy', encrypt($leave->id)]]); ?>

                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit leave')): ?>
                                                        <a class="avtar avtar-xs btn-link-secondary text-secondary customModal"
                                                            data-bs-toggle="tooltip" data-size="md"
                                                            data-bs-original-title="<?php echo e(__('Edit')); ?>" href="#"
                                                            data-url="<?php echo e(route('leave.edit', encrypt($leave->id))); ?>"
                                                            data-title="<?php echo e(__('Edit leave')); ?>"> <i
                                                                data-feather="edit"></i></a>
                                                    <?php endif; ?>
                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete leave')): ?>
                                                        <a class=" avtar avtar-xs btn-link-danger text-danger confirm_dialog"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-original-title="<?php echo e(__('Detete')); ?>" href="#"> <i
                                                                data-feather="trash-2"></i></a>
                                                    <?php endif; ?>
                                                    <?php echo Form::close(); ?>

                                                </div>

                                            </td>
                                        <?php endif; ?>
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

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/itechleadz-solutions/Pictures/FSM/main_file/resources/views/leave/index.blade.php ENDPATH**/ ?>
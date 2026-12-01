<?php $__env->startSection('page-title'); ?>
    <?php echo e(__('Archived WO Requests')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a>
        </li>
        <li class="breadcrumb-item">
            <a href="<?php echo e(route('wo-request.index')); ?>"><?php echo e(__('Work Order Request')); ?></a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#"><?php echo e(__('Archived')); ?></a>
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
                            
                        </div>
                        <div class="col-auto">
                            <a href="<?php echo e(route('wo-request.index')); ?>" class="btn btn-secondary">
                                <i class="ti ti-arrow-left align-text-bottom"></i>
                                <?php echo e(__('Back to Active List')); ?>

                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-hover" id="archive-workrequest-table">
                            <thead>
                                <tr>
                                    <th><?php echo e(__('Request')); ?></th>
                                    <th><?php echo e(__('Client')); ?></th>
                                    <th><?php echo e(__('Asset')); ?></th>
                                    <th><?php echo e(__('Due Date')); ?></th>
                                    <th><?php echo e(__('Priority')); ?></th>
                                    <th><?php echo e(__('Status')); ?></th>
                                    <th><?php echo e(__('Assign')); ?></th>
                                    <th><?php echo e(__('Action')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $woRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $woRequest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="text-truncate" style="max-width:100px;">
                                            <?php echo e($woRequest->request_detail); ?>

                                        </td>
                                        <td><?php echo e(!empty($woRequest->clients) ? $woRequest->clients->name : '-'); ?></td>
                                        <td><?php echo e(!empty($woRequest->assets) ? $woRequest->assets->name : '-'); ?></td>
                                        <td><?php echo e(dateFormat($woRequest->due_date)); ?></td>

                                        <td>
                                            <?php if($woRequest->priority == 'low'): ?>
                                                <span
                                                    class="badge text-bg-primary"><?php echo e(\App\Models\WORequest::priority()[$woRequest->priority]); ?></span>
                                            <?php elseif($woRequest->priority == 'medium'): ?>
                                                <span
                                                    class="badge text-bg-info"><?php echo e(\App\Models\WORequest::priority()[$woRequest->priority]); ?></span>
                                            <?php elseif($woRequest->priority == 'high'): ?>
                                                <span
                                                    class="badge text-bg-warning"><?php echo e(\App\Models\WORequest::priority()[$woRequest->priority]); ?></span>
                                            <?php elseif($woRequest->priority == 'critical'): ?>
                                                <span
                                                    class="badge text-bg-danger"><?php echo e(\App\Models\WORequest::priority()[$woRequest->priority]); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($woRequest->status == 'pending'): ?>
                                                <span
                                                    class="badge text-bg-warning"><?php echo e(\App\Models\WORequest::status()[$woRequest->status]); ?></span>
                                            <?php elseif($woRequest->status == 'in_progress'): ?>
                                                <span
                                                    class="badge text-bg-primary"><?php echo e(\App\Models\WORequest::status()[$woRequest->status]); ?></span>
                                            <?php elseif($woRequest->status == 'completed'): ?>
                                                <span
                                                    class="badge text-bg-success"><?php echo e(\App\Models\WORequest::status()[$woRequest->status]); ?></span>
                                            <?php elseif($woRequest->status == 'cancel'): ?>
                                                <span
                                                    class="badge text-bg-danger"><?php echo e(\App\Models\WORequest::status()[$woRequest->status]); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo e(!empty($woRequest->assigned) ? $woRequest->assigned->name : '-'); ?></td>
                                        <td>
                                            <div class="cart-action">
                                                <?php if(Gate::check('archive wo request')): ?>
                                                    <?php echo Form::open([
                                                        'method' => 'GET',
                                                        'route' => ['wo-request.unarchive', encrypt($woRequest->id)],
                                                        'class' => 'd-inline',
                                                    ]); ?>

                                                    <a class="avtar avtar-xs btn-link-secondary text-secondary common_confirm_dialog"
                                                        data-bs-toggle="tooltip"
                                                        data-bs-original-title="<?php echo e(__('Unarchive')); ?>"
                                                        data-actions="<?php echo e(__('Unarchive')); ?>" href="#">
                                                        <i class="fas fa-box-open" style="font-size:16px;"></i>
                                                    </a>
                                                    <?php echo Form::close(); ?>

                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            <i class="fas fa-archive me-2"></i>
                                            <?php echo e(__('No archived WO Requests found.')); ?>

                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/itechleadz-solutions/Pictures/FSM/main_file/resources/views/wo_request/arachive-file.blade.php ENDPATH**/ ?>
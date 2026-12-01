<?php $__env->startSection('page-title'); ?>
    <?php echo e(__('Work Order Request')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#"><?php echo e(__('Work Order Request')); ?></a>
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
                            <h5><?php echo e(__('WO Request List')); ?></h5>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-hover advance-datatable">
                            <thead>
                                <tr>
                                    <th><?php echo e(__('Request')); ?></th>
                                    <th><?php echo e(__('Client')); ?></th>
                                    <th><?php echo e(__('Asset')); ?></th>
                                    <th><?php echo e(__('Due Date')); ?></th>
                                    <th><?php echo e(__('Priority')); ?></th>
                                    <th><?php echo e(__('Status')); ?></th>
                                    <th><?php echo e(__('Assign')); ?></th>
                                    <?php if(Gate::check('show wo request') ||
                                            Gate::check('edit wo request') ||
                                            Gate::check('delete wo request') ||
                                            Gate::check('archive wo request')): ?>
                                        <th><?php echo e(__('Action')); ?></th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $woRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $woRequest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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


                                        <?php if(Gate::check('show wo request') ||
                                                Gate::check('edit wo request') ||
                                                Gate::check('delete wo request') ||
                                                Gate::check('archive wo request')): ?>
                                            <td>
                                                <div class="cart-action">


                                                    <?php echo Form::open([
                                                        'method' => 'DELETE',
                                                        'route' => ['wo-request.destroy', encrypt($woRequest->id)],
                                                        'id' => 'delete-form-' . $woRequest->id,
                                                        'style' => 'display:none;',
                                                    ]); ?>

                                                    <?php echo Form::close(); ?>



                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('show wo request')): ?>
                                                        <a class="avtar avtar-xs btn-link-warning text-warning customModal"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-original-title="<?php echo e(__('Details')); ?>" data-size="lg"
                                                            data-url="<?php echo e(route('wo-request.show', encrypt($woRequest->id))); ?>"
                                                            data-title="<?php echo e(__('WO Request Detail')); ?>" href="#">
                                                            <i data-feather="eye"></i>
                                                        </a>
                                                    <?php endif; ?>


                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit wo request')): ?>
                                                        <a class="avtar avtar-xs btn-link-secondary text-secondary customModal"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-original-title="<?php echo e(__('Edit')); ?>" data-size="lg"
                                                            data-url="<?php echo e(route('wo-request.edit', encrypt($woRequest->id))); ?>"
                                                            data-title="<?php echo e(__('Edit WO Request')); ?>" href="#">
                                                            <i data-feather="edit"></i>
                                                        </a>
                                                    <?php endif; ?>


                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete wo request')): ?>
                                                        <a class="avtar avtar-xs btn-link-danger text-danger confirm_dialog"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-original-title="<?php echo e(__('Delete')); ?>"
                                                            data-form-id="delete-form-<?php echo e($woRequest->id); ?>" href="#">
                                                            <i data-feather="trash-2"></i>
                                                        </a>
                                                    <?php endif; ?>


                                                    <?php if(Gate::check('archive wo request')): ?>
                                                        <?php echo Form::open([
                                                            'method' => 'GET',
                                                            'route' => ['wo-request.archive', encrypt($woRequest->id)],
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

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/itechleadz-solutions/Pictures/FSM/main_file/resources/views/wo_request/index.blade.php ENDPATH**/ ?>
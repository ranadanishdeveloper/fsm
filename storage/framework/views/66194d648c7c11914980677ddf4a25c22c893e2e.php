<?php $__env->startSection('page-title'); ?>
    <?php echo e(__('Expense')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
    <li class="breadcrumb-item" aria-current="page"><?php echo e(__('Expense')); ?></li>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('card-action-btn'); ?>
    <?php if(Gate::check('manage expense')): ?>
        <a class="btn btn-secondary  customModal" href="#" data-size="lg" data-url="<?php echo e(route('expense.create')); ?>"
            data-title="<?php echo e(__('Create Expense')); ?>"> <i class="ti ti-circle-plus align-text-bottom"></i>
            <?php echo e(__('Create Expense')); ?>

        </a>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-12">
            <div class="card table-card">
                <div class="card-header">
                    <div class="row align-items-center g-2">
                        <div class="col">
                            <h5><?php echo e(__('Expense List')); ?></h5>
                        </div>
                        <div class="col-auto">
                            <?php if(Gate::check('create expense')): ?>
                                <a class="btn btn-secondary  customModal" href="#" data-size="lg"
                                    data-url="<?php echo e(route('expense.create')); ?>" data-title="<?php echo e(__('Create Expense')); ?>"> <i
                                        class="ti ti-circle-plus align-text-bottom"></i>
                                    <?php echo e(__('Create Expense')); ?>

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
                                    <th><?php echo e(__('Date')); ?></th>
                                    <th><?php echo e(__('Title')); ?></th>
                                    <th><?php echo e(__('Type')); ?></th>
                                    <th><?php echo e(__('Amount')); ?></th>
                                    <th><?php echo e(__('Created By')); ?></th>
                                    <th><?php echo e(__('Notes')); ?></th>
                                    <?php if(Gate::check('edit expense') || Gate::check('delete expense')): ?>
                                        <th><?php echo e(__('Action')); ?></th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td> <?php echo e(dateFormat($expense->date)); ?> </td>
                                        <td><?php echo e($expense->title); ?> </td>
                                        <td><?php echo e(!empty($expense->types) ? $expense->types->title : '-'); ?> </td>
                                        <td><?php echo e(priceFormat($expense->amount)); ?> </td>
                                        <td><?php echo e(!empty($expense->createdBy) ? $expense->createdBy->name : '-'); ?></td>
                                        <td>
                                            <span
                                                class="short-text"><?php echo e(\Illuminate\Support\Str::limit($expense->notes, 50)); ?></span>
                                            <span class="full-text d-none"
                                                style="white-space: pre-wrap;"><?php echo e($expense->notes ?? '-'); ?></span>
                                            <?php if(strlen($expense->notes) > 50): ?>
                                                <a href="javascript:void(0);"
                                                    onclick="this.previousElementSibling.classList.toggle('d-none'); this.previousElementSibling.previousElementSibling.classList.toggle('d-none'); this.innerText = this.innerText === 'More' ? 'Less' : 'More';">
                                                    <?php echo e(__('More')); ?>

                                                </a>
                                            <?php endif; ?>
                                        </td>
                                        <?php if(Gate::check('edit expense') || Gate::check('delete expense')): ?>
                                            <td>
                                                <div class="cart-action">
                                                    <?php echo Form::open(['method' => 'DELETE', 'route' => ['expense.destroy', encrypt($expense->id)]]); ?>

                                                    <?php if(!empty($expense->receipt)): ?>
                                                        <a class="avtar avtar-xs btn-link-primary text-primary"
                                                            href="<?php echo e(asset('/storage/upload/expense/' . $expense->receipt)); ?> "
                                                            target="_blank" data-bs-toggle="tooltip"
                                                            data-bs-original-title="<?php echo e(__('Receipt')); ?>"> <i
                                                                data-feather="file"></i> </a>
                                                    <?php endif; ?>

                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit expense')): ?>
                                                        <a class="avtar avtar-xs btn-link-secondary text-secondary customModal data-bs-toggle="tooltip"
                                                            data-bs-original-title="<?php echo e(__('Edit')); ?>" href="#"
                                                            data-size="lg"
                                                            data-url="<?php echo e(route('expense.edit', encrypt($expense->id))); ?>"
                                                            data-title="<?php echo e(__('Edit Expense')); ?>"> <i
                                                                data-feather="edit"></i></a>
                                                    <?php endif; ?>
                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete expense')): ?>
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

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/itechleadz-solutions/Pictures/FSM/main_file/resources/views/expense/index.blade.php ENDPATH**/ ?>
<?php $__env->startSection('page-title'); ?>
    <?php echo e(__('Invoice')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">
                <?php echo e(__('Invoice')); ?>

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
                            <h5><?php echo e(__('Invoice List')); ?></h5>
                        </div>
                        <div class="col-auto">
                            <?php if(Gate::check('create invoice')): ?>
                                <a class="btn btn-secondary customModal" href="#" data-size="lg"
                                    data-url="<?php echo e(route('invoice.create')); ?>" data-title="<?php echo e(__('Create Invoice')); ?>">
                                    <i class="ti ti-circle-plus align-text-bottom"></i>
                                    <?php echo e(__('Create Invoice')); ?>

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
                                    <th><?php echo e(__('ID')); ?></th>
                                    <th><?php echo e(__('Client')); ?></th>
                                    <th><?php echo e(__('Workorder')); ?></th>
                                    <th><?php echo e(__('Invoice Date')); ?></th>
                                    <th><?php echo e(__('Due Date')); ?></th>
                                    <th><?php echo e(__('Status')); ?></th>
                                    <th><?php echo e(__('Total')); ?></th>
                                    <?php if(Gate::check('show invoice') ||
                                            Gate::check('edit invoice') ||
                                            Gate::check('delete invoice') ||
                                            Gate::check('payment accept reject')): ?>
                                        <th><?php echo e(__('Action')); ?></th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><a
                                                href="<?php echo e(route('invoice.show', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id))); ?>"><?php echo e(invoicePrefix() . $invoice->invoice_id); ?></a>
                                        </td>
                                        <td><?php echo e(!empty($invoice->clients) ? $invoice->clients->name : '-'); ?> </td>
                                        <td><a
                                                href="<?php echo e(route('workorder.show', \Illuminate\Support\Facades\Crypt::encrypt($invoice->wo_id))); ?>"><?php echo e(workOrderPrefix()); ?><?php echo e(!empty($invoice->workorders) ? $invoice->workorders->wo_id : ''); ?></a>
                                        </td>
                                        <td><?php echo e(dateFormat($invoice->invoice_date)); ?> </td>
                                        <td><?php echo e(dateFormat($invoice->due_date)); ?> </td>
                                        <td>
                                            <?php if($invoice->status == 'paid'): ?>
                                                <span
                                                    class="badge text-bg-success"><?php echo e(\App\Models\Invoice::status()[$invoice->status]); ?></span>
                                            <?php elseif($invoice->status == 'In Process'): ?>
                                                <span class="badge text-bg-info"><?php echo e($invoice->status); ?></span>
                                            <?php else: ?>
                                                <span
                                                    class="badge text-bg-danger"><?php echo e(\App\Models\Invoice::status()[$invoice->status]); ?></span>
                                            <?php endif; ?>

                                        </td>
                                        <td><?php echo e(priceFormat($invoice->total - $invoice->discount)); ?> </td>
                                        <?php if(Gate::check('show invoice') ||
                                                Gate::check('edit invoice') ||
                                                Gate::check('delete invoice') ||
                                                Gate::check('payment accept reject')): ?>
                                            <td>
                                                <div class="cart-action">
                                                    <?php echo Form::open(['method' => 'DELETE', 'route' => ['invoice.destroy', encrypt($invoice->id)]]); ?>

                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('show invoice')): ?>
                                                        <a class="avtar avtar-xs btn-link-warning text-warning"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-original-title="<?php echo e(__('Details')); ?>"
                                                            href="<?php echo e(route('invoice.show', encrypt($invoice->id))); ?>">
                                                            <i data-feather="eye"></i></a>
                                                    <?php endif; ?>
                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit invoice')): ?>
                                                        <a class="avtar avtar-xs btn-link-secondary text-secondary customModal"
                                                            data-bs-toggle="tooltip" data-size="lg"
                                                            data-bs-original-title="<?php echo e(__('Edit')); ?>" href="#"
                                                            data-url="<?php echo e(route('invoice.edit', encrypt($invoice->id))); ?>"
                                                            data-title="<?php echo e(__('Edit Invoice')); ?>"> <i
                                                                data-feather="edit"></i></a>
                                                    <?php endif; ?>
                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete invoice')): ?>
                                                        <a class=" avtar avtar-xs btn-link-danger text-danger confirm_dialog"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-original-title="<?php echo e(__('Detete')); ?>" href="#"> <i
                                                                data-feather="trash-2"></i></a>
                                                    <?php endif; ?>
                                                     <?php if(!empty($invoice->payments) && $invoice->payments->payment_type == 'Bank Transfer' && $invoice->status == 'In Process'): ?>
                                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('payment accept reject')): ?>
                                                            <a class="avtar avtar-xs btn-link-info text-info customModal"
                                                                data-bs-toggle="tooltip"
                                                                data-bs-original-title="<?php echo e(__('Payemnt Accept & Reject')); ?>"
                                                                href="#" data-title="<?php echo e(__('Payemnt Accept & Reject')); ?>"
                                                                data-url="<?php echo e(route('invoice.payment.a.r', encrypt($invoice->payments->id))); ?>">
                                                                <i data-feather="check-square"></i>
                                                            </a>
                                                        <?php endif; ?>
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

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/itechleadz-solutions/Pictures/FSM/main_file/resources/views/invoice/index.blade.php ENDPATH**/ ?>
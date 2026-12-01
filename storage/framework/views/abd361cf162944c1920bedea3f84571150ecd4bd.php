<?php $__env->startSection('page-title'); ?>
    <?php echo e(__('Workorder')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a>
        </li>
        <li class="breadcrumb-item">
            <a href="<?php echo e(route('workorder.index')); ?>"><?php echo e(__('Workorder')); ?></a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#"><?php echo e(workOrderPrefix() . $workorder->wo_id); ?></a>
        </li>
    </ul>
<?php $__env->stopSection(); ?>
<?php
    $admin_logo = getSettingsValByName('company_logo');
    $settings = settings();
?>
<?php $__env->startPush('script-page'); ?>
    <script>
        $(document).on('click', '.print', function() {
            var printContents = document.getElementById('invoice-print').innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            $('.invoice-action').addClass('d-none');
            window.print();
            $('.invoice-action').removeClass('d-none');
            document.body.innerHTML = originalContents;
        });

        $(document).on('click', '.estimationStatusChange', function() {
            var estimationStatus = this.value;
            var estimationUrl = $(this).data('url');
            $.ajax({
                url: estimationUrl + '?status=' + estimationStatus,
                type: 'GET',
                cache: false,
                success: function(data) {
                    location.reload();
                },
            });
        });
    </script>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-tabs profile-tabs border-bottom mb-3 d-print-none" id="myTab" role="tablist">
                        
                        <li class="nav-item">
                            <a class="nav-link active" id="profile-tab-1" data-bs-toggle="tab" href="#profile-1"
                                role="tab" aria-selected="true">
                                <?php echo e(__('Services and Parts')); ?>

                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="profile-tab-2" data-bs-toggle="tab" href="#profile-2" role="tab"
                                aria-selected="true">
                                <?php echo e(__('Service Tasks')); ?>

                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="profile-tab-3" data-bs-toggle="tab" href="#profile-3" role="tab"
                                aria-selected="true">
                                <?php echo e(__('Service Appointment')); ?>

                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="profile-tab-4" data-bs-toggle="tab" href="#profile-4" role="tab"
                                aria-selected="true">
                                <?php echo e(__('Trips')); ?>

                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="profile-tab-5" data-bs-toggle="tab" href="#profile-5" role="tab"
                                aria-selected="true">
                                <?php echo e(__('Time Sheets')); ?>

                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="profile-tab-6" data-bs-toggle="tab" href="#profile-6" role="tab"
                                aria-selected="true">
                                <?php echo e(__('Feedback')); ?>

                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="profile-tab-7" data-bs-toggle="tab" href="#profile-7" role="tab"
                                aria-selected="true">
                                <?php echo e(__('Attachment')); ?>

                            </a>
                        </li>
                    </ul>
                    <div class="tab-content">


                        
                        <div class="tab-pane show active" id="profile-1" role="tabpanel" aria-labelledby="profile-tab-1">
                            <div class="card border">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <h5 class="mb-0"><?php echo e(__('Services and Parts')); ?></h5>
                                        </div>
                                        <div class="col-sm-6 text-sm-end">
                                            <a href="javascript:void(0);" class="avtar avtar-s btn-link-secondary print"
                                                data-bs-toggle="tooltip" data-bs-original-title="<?php echo e(__('Download')); ?>">
                                                <i class="ph-duotone ph-printer f-22"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" id="invoice-print">


                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-12 ">
                                                <div class="row align-items-center g-3">
                                                    <div class="col-sm-6 ">
                                                        <div
                                                            class="d-flex align-items-center mb-2 navbar-brand img-fluid invoice-logo">
                                                            <img src="<?php echo e(asset(Storage::url('upload/logo/')) . '/' . (isset($admin_logo) && !empty($admin_logo) ? $admin_logo : 'logo.png')); ?>"
                                                                class="img-fluid brand-logo" alt="images" />
                                                        </div>
                                                        <p class="mb-0"><?php echo e(workOrderPrefix() . $workorder->wo_id); ?></p>
                                                    </div>
                                                    <div class="col-sm-6 text-sm-end">

                                                        <h6>
                                                            <?php echo e(__('Assign To')); ?> :
                                                            <span
                                                                class="text-muted f-w-400"><?php echo e(!empty($workorder->assigned) ? $workorder->assigned->name : '-'); ?>

                                                            </span>
                                                        </h6>
                                                        <h6>
                                                            <?php echo e(__('Asset')); ?> :
                                                            <span
                                                                class="text-muted f-w-400"><?php echo e(!empty($workorder->assets) ? $workorder->assets->name : '-'); ?></span>
                                                        </h6>
                                                        <h6>
                                                            <?php echo e(__('Type')); ?> :
                                                            <span
                                                                class="text-muted f-w-400"><?php echo e(!empty($workorder->types) ? $workorder->types->type : '-'); ?></span>
                                                        </h6>
                                                        <h6>
                                                            <?php echo e(__('Due Date')); ?> :
                                                            <span
                                                                class="text-muted f-w-400"><?php echo e(dateFormat($workorder->due_date)); ?></span>
                                                        </h6>
                                                        <h6>
                                                            <?php echo e(__('Status')); ?> :
                                                            <span class="text-muted f-w-400">
                                                                <?php if($workorder->status == 'pending'): ?>
                                                                    <span
                                                                        class="badge text-bg-warning"><?php echo e(\App\Models\Estimation::status()[$workorder->status]); ?></span>
                                                                <?php elseif($workorder->status == 'on_hold'): ?>
                                                                    <span
                                                                        class="badge text-bg-primary"><?php echo e(\App\Models\Estimation::status()[$workorder->status]); ?></span>
                                                                <?php elseif($workorder->status == 'approved' || $workorder->status == 'completed'): ?>
                                                                    <span
                                                                        class="badge text-bg-success"><?php echo e(\App\Models\Estimation::status()[$workorder->status]); ?></span>
                                                                <?php else: ?>
                                                                    <span
                                                                        class="badge text-bg-danger"><?php echo e(\App\Models\Estimation::status()[$workorder->status]); ?></span>
                                                                <?php endif; ?>
                                                            </span>
                                                        </h6>
                                                        <h6>
                                                            <?php echo e(__('Priority')); ?> :
                                                            <span class="text-muted f-w-400">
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
                                                            </span>
                                                        </h6>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 col-md-4">
                                                <div class="border rounded p-3">
                                                    <h6 class="mb-0"><?php echo e(__('From')); ?> :</h6>
                                                    <h5><?php echo e($settings['company_name']); ?></h5>
                                                    <p class="mb-0"><?php echo e($settings['company_phone']); ?></p>
                                                    <p class="mb-0"><?php echo e($settings['company_email']); ?></p>
                                                </div>
                                            </div>
                                            <div
                                                class="col-sm-4 col-md <?php echo e(!empty($workorder->clients->clients->billing_address) ? '4' : '6'); ?>">
                                                <div class="border rounded p-3">
                                                    <h6 class="mb-0"><?php echo e(__('To')); ?> :</h6>
                                                    <h5><?php echo e(!empty($invoice) && !empty($invoice->Customer) ? $invoice->Customer->name : ''); ?>

                                                    </h5>
                                                    <p class="mb-0">
                                                        <?php echo e(!empty($workorder->clients) ? $workorder->clients->name : ''); ?>

                                                        (<?php echo e(!empty($workorder->clients) && !empty($workorder->clients->clients) ? $workorder->clients->clients->company : ''); ?>)
                                                    </p>

                                                    <p class="mb-0">
                                                        <?php echo e(!empty($workorder->clients) ? $workorder->clients->phone_number : ''); ?>

                                                    </p>

                                                    <p class="mb-0">
                                                    <h6 class="mt-10 text-primary"><?php echo e(__('Service Address')); ?>:</h6>

                                                    <?php echo e(!empty($workorder->clients) && !empty($workorder->clients->clients) ? $workorder->clients->clients->service_address : ''); ?>

                                                    <?php if(
                                                        !empty($workorder->clients) &&
                                                            !empty($workorder->clients->clients) &&
                                                            !empty($workorder->clients->clients->service_city)): ?>
                                                        <br> <?php echo e($workorder->clients->clients->service_city); ?>

                                                        , <?php echo e($workorder->clients->clients->service_state); ?>

                                                        , <?php echo e($workorder->clients->clients->service_country); ?>,
                                                        <?php echo e($workorder->clients->clients->service_zip_code); ?>

                                                    <?php endif; ?>
                                                    </p>
                                                </div>
                                            </div>

                                            <?php if(!empty($workorder->clients->clients->billing_address)): ?>
                                                <div class="col-sm-12 col-md-4">
                                                    <div class="border rounded p-3">
                                                        <h6 class="mt-10 text-primary"><?php echo e(__('Billing Address')); ?>:</h6>

                                                        <?php echo e(!empty($workorder->clients) && !empty($workorder->clients->clients) ? $workorder->clients->clients->billing_address : ''); ?>

                                                        <?php if(
                                                            !empty($workorder->clients) &&
                                                                !empty($workorder->clients->clients) &&
                                                                !empty($workorder->clients->clients->billing_city)): ?>
                                                            <br> <?php echo e($workorder->clients->clients->billing_city); ?>

                                                            , <?php echo e($workorder->clients->clients->billing_state); ?>

                                                            , <?php echo e($workorder->clients->clients->billing_country); ?>,
                                                            <?php echo e($workorder->clients->clients->billing_zip_code); ?>

                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            <?php endif; ?>

                                            <div class="col-12">
                                                <div class="table-responsive">
                                                    <table class="table table-hover mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th><?php echo e(__('Service')); ?></th>
                                                                <th><?php echo e(__('Quantity')); ?></th>
                                                                <th><?php echo e(__('Description')); ?></th>
                                                                <th><?php echo e(__('Amount')); ?></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                            <?php $__currentLoopData = $workorder->services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <tr>
                                                                    <td><?php echo e(!empty($service->serviceParts) ? $service->serviceParts->title : '-'); ?>

                                                                    </td>
                                                                    <td><?php echo e($service->quantity); ?>

                                                                        <?php echo e(!empty($service->serviceParts) ? $service->serviceParts->unit : ''); ?>

                                                                    </td>
                                                                    <td><?php echo e(!empty($service->description) ? $service->description : '-'); ?>

                                                                    </td>
                                                                    <td><?php echo e(priceFormat($service->amount)); ?></td>
                                                                </tr>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="text-start">
                                                    <hr class="mb-2 mt-1 border-secondary border-opacity-50" />
                                                </div>
                                            </div>



                                            <div class="col-12 mt-5">
                                                <div class="table-responsive">
                                                    <table class="table table-hover mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th><?php echo e(__('Part')); ?></th>
                                                                <th><?php echo e(__('Quantity')); ?></th>
                                                                <th><?php echo e(__('Description')); ?></th>
                                                                <th><?php echo e(__('Amount')); ?></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php $__currentLoopData = $workorder->parts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $part): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <tr>
                                                                    <td>
                                                                        <?php echo e(!empty($part->serviceParts) ? $part->serviceParts->title : '-'); ?>

                                                                    </td>
                                                                    <td><?php echo e($part->quantity); ?>

                                                                        <?php echo e(!empty($part->serviceParts) ? $part->serviceParts->unit : ''); ?>

                                                                    </td>
                                                                    <td><?php echo e(!empty($part->description) ? $part->description : '-'); ?>

                                                                    </td>
                                                                    <td><?php echo e(priceFormat($part->amount)); ?></td>

                                                                </tr>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="text-start">
                                                    <hr class="mb-2 mt-1 border-secondary border-opacity-50" />
                                                </div>
                                            </div>

                                            <div class="card-body p-3">
                                                <div class="rounded p-3 bg-light-secondary">
                                                    <div class="row justify-content-end">
                                                        <div class="col-auto">
                                                            <div class="table-responsive">
                                                                <table class="table table-borderless text-end mb-0">
                                                                    <tbody>

                                                                        <tr>
                                                                            <td class="pe-0 pt-0">

                                                                                <h4 class="text-primary m-r-10 ">
                                                                                    <?php echo e(__('Grand Total')); ?> :</h4>
                                                                            </td>
                                                                            <td class="ps-0 pt-0">

                                                                                <h4 class="text-primary">
                                                                                    <?php echo e(priceFormat($workorder->getWorkorderTotalAmount())); ?>

                                                                                </h4>
                                                                            </td>
                                                                        </tr>

                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 text-dark">
                                                        <?php if(!empty($workorder->notes)): ?>
                                                            <?php echo e(__('Notes')); ?> : <p><?php echo e($workorder->notes); ?></p>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if(\Auth::user()->type == 'owner'): ?>
                                                        <div class="row mb-2">
                                                            <?php $__currentLoopData = $status; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <div class="col-md-3 col-xxl-2">
                                                                    <div class="card border p-3">
                                                                        <div class="form-check">
                                                                            <input
                                                                                class="form-check-input estimationStatusChange"
                                                                                type="radio"
                                                                                value="<?php echo e($k); ?>"
                                                                                <?php echo e($workorder->status == $k ? 'checked' : ''); ?>

                                                                                id="<?php echo e($val); ?>"
                                                                                data-url="<?php echo e(route('workorder.status', encrypt($workorder->id))); ?>"
                                                                                name="status"></span>


                                                                            <label class="form-check-label d-block"
                                                                                for="<?php echo e($val); ?>">
                                                                                <span
                                                                                    class="h5 mb-0 d-block mt-1"><?php echo e($val); ?></span>

                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane" id="profile-2" role="tabpanel" aria-labelledby="profile-tab-2">
                            <div class="card border">
                                <div class="card-header">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h5 class="mb-0"><?php echo e(__('Service Task List')); ?></h5>
                                        </div>


                                        <div class="view-change col d-flex justify-content-end gap-2">

                                            <button class="btn btn-light btn-sm view-toggle active" data-view="kanban"
                                                title="Kanban View">
                                                <i class="ti ti-layout-kanban"></i>
                                            </button>

                                            <button class="btn btn-light btn-sm view-toggle " data-view="list"
                                                title="List View">
                                                <i class="ti ti-list"></i>
                                            </button>
                                        </div>

                                        <div class="col-auto text-sm-end">
                                            <?php if(Gate::check('create workorder service task')): ?>
                                                <a class="btn btn-secondary btn-sm customModal mt-1" href="#"
                                                    data-url="<?php echo e(route('workorder.service.task.create', encrypt($workorder->id))); ?>"
                                                    data-size="md" data-title="<?php echo e(__('Create Service Task')); ?>">
                                                    <i class="ti ti-circle-plus align-text-bottom"></i>
                                                    <?php echo e(__('Create Task')); ?>

                                                </a>
                                            <?php endif; ?>
                                        </div>


                                    </div>
                                </div>


                                <div class="card-body pt-0 list-view d-none" id="list-view">
                                    <div class="dt-responsive table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th><?php echo e(__('Service')); ?></th>
                                                    <th><?php echo e(__('Service Task')); ?></th>
                                                    <th><?php echo e(__('Task Duration')); ?></th>
                                                    <th><?php echo e(__('Description')); ?></th>
                                                    <th><?php echo e(__('Status')); ?></th>
                                                    <?php if(Gate::check('edit workorder service task') ||
                                                            Gate::check('delete workorder service task') ||
                                                            \Auth::user()->type == 'employee'): ?>
                                                        <th>#</th>
                                                    <?php endif; ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $__currentLoopData = $workorder->tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <tr>
                                                        <td><?php echo e(!empty($task->services) ? $task->services->title : '-'); ?>

                                                        </td>
                                                        <td><?php echo e($task->service_task); ?></td>
                                                        <td><?php echo e($task->duration); ?></td>
                                                        <td><?php echo e($task->description); ?></td>
                                                        <td>
                                                            <?php if($task->status == 'pending'): ?>
                                                                <span
                                                                    class="badge text-bg-warning"><?php echo e(\App\Models\WOServiceTask::status()[$task->status]); ?></span>
                                                            <?php elseif($task->status == 'in_progress'): ?>
                                                                <span
                                                                    class="badge text-bg-primary"><?php echo e(\App\Models\WOServiceTask::status()[$task->status]); ?></span>
                                                            <?php elseif($task->status == 'on_hold'): ?>
                                                                <span
                                                                    class="badge text-bg-danger"><?php echo e(\App\Models\WOServiceTask::status()[$task->status]); ?></span>
                                                            <?php elseif($task->status == 'completed'): ?>
                                                                <span
                                                                    class="badge text-bg-success"><?php echo e(\App\Models\WOServiceTask::status()[$task->status]); ?></span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <?php if(Gate::check('edit workorder service task') ||
                                                                Gate::check('delete workorder service task') ||
                                                                \Auth::user()->type == 'employee'): ?>
                                                            <td>
                                                                <div class="cart-action">
                                                                    <?php echo Form::open([
                                                                        'method' => 'DELETE',
                                                                        'route' => ['workorder.service.task.destroy', encrypt($workorder->id), encrypt($task->id)],
                                                                    ]); ?>


                                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit workorder service task')): ?>
                                                                        <a class="avtar avtar-xs btn-link-secondary text-secondary customModal"
                                                                            data-bs-toggle="tooltip" data-size="md"
                                                                            data-bs-original-title="<?php echo e(__('Edit')); ?>"
                                                                            href="#"
                                                                            data-url="<?php echo e(route('workorder.service.task.edit', [encrypt($workorder->id), encrypt($task->id)])); ?>"
                                                                            data-title="<?php echo e(__('Edit Task')); ?>"> <i
                                                                                data-feather="edit"></i></a>
                                                                    <?php endif; ?>
                                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete workorder service task')): ?>
                                                                        <a class=" avtar avtar-xs btn-link-danger text-danger confirm_dialog"
                                                                            data-bs-toggle="tooltip"
                                                                            data-bs-original-title="<?php echo e(__('Detete')); ?>"
                                                                            href="#"> <i data-feather="trash-2"></i></a>
                                                                    <?php endif; ?>
                                                                    <?php if(\Auth::user()->type == 'employee'): ?>
                                                                        <a class="avtar avtar-xs btn-link-secondary text-secondary customModal"
                                                                            data-bs-toggle="tooltip" data-size="md"
                                                                            data-bs-original-title="<?php echo e(__('Change Status')); ?>"
                                                                            href="#"
                                                                            data-url="<?php echo e(route('workorder.service.task.edit', [encrypt($workorder->id), encrypt($task->id)])); ?>"
                                                                            data-title="<?php echo e(__('Change Status')); ?>"> <i
                                                                                data-feather="refresh-cw"></i></a>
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

                                <div class="card-body kanban-view" id="kanban-view">
                                    <div class="tab-content">
                                        <div class="pc-kanban-wrapper" data-plugin="dragula">
                                            <?php $__currentLoopData = $stages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $taskStatus = taskStatus($key, $workorder->id);
                                                ?>

                                                <div class="pc-kanban-column kanban-column">
                                                    <div class="pc-kanban-header">
                                                        <h4><?php echo e($label); ?> &nbsp;<span
                                                                class="countTodo counts">(<?php echo e($taskStatus->count()); ?>)</span>
                                                        </h4>

                                                    </div>

                                                    <div class="pc-kanban-body">
                                                        <div class="pc-kanban-cards" id="applicant-<?php echo e($key); ?>"
                                                            data-stageId="<?php echo e($key); ?>">
                                                            <?php $__currentLoopData = $taskStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <div class="card border"
                                                                    data-applicantId="<?php echo e($task->id); ?>">

                                                                    <div class="card-header pt-2 pb-2 d-flex">
                                                                        <div class="col mt-2">
                                                                            <h5 class="mb-1 text-truncate">
                                                                                <?php echo e($task->service_task); ?></h5>
                                                                        </div>
                                                                        <div class="float-end">
                                                                            <?php if(Gate::check('edit workorder service task') ||
                                                                                    Gate::check('delete workorder service task') ||
                                                                                    \Auth::user()->type == 'employee'): ?>
                                                                                <div class="dropdown">
                                                                                    <a class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
                                                                                        href="#"
                                                                                        data-bs-toggle="dropdown"
                                                                                        aria-haspopup="true"
                                                                                        aria-expanded="false">
                                                                                        <i class="ti ti-dots f-18"></i>
                                                                                    </a>
                                                                                    <div
                                                                                        class="dropdown-menu dropdown-menu-end drop-kanban">
                                                                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit workorder service task')): ?>
                                                                                            <a class="dropdown-item customModal"
                                                                                                data-bs-toggle="tooltip"
                                                                                                data-size="md"
                                                                                                data-bs-original-title="<?php echo e(__('Edit')); ?>"
                                                                                                data-title="<?php echo e(__('Edit Task')); ?>"
                                                                                                href="#"
                                                                                                data-url="<?php echo e(route('workorder.service.task.edit', [encrypt($workorder->id), encrypt($task->id)])); ?>"><i
                                                                                                    data-feather="edit">
                                                                                                </i><?php echo e(__('Edit')); ?></a>
                                                                                        <?php endif; ?>

                                                                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete workorder service
                                                                                            task')): ?>
                                                                                            <?php echo Form::open([
                                                                                                'method' => 'DELETE',
                                                                                                'route' => ['workorder.service.task.destroy', encrypt($workorder->id), encrypt($task->id)],
                                                                                                'id' => 'user-' . $task->id,
                                                                                            ]); ?>

                                                                                            <a
                                                                                                class="dropdown-item confirm_dialog"href="#"><i
                                                                                                    data-feather="trash-2"></i><?php echo e(__('Delete')); ?></a>
                                                                                            <?php echo Form::close(); ?>

                                                                                        <?php endif; ?>
                                                                                        <?php if(\Auth::user()->type == 'employee'): ?>
                                                                                            <a class="dropdown-item"
                                                                                                href="<?php echo e(route('workorder.service.task.edit', [encrypt($workorder->id), encrypt($task->id)])); ?>"><i
                                                                                                    data-feather="eye">
                                                                                                </i><?php echo e(__('Details')); ?></a>
                                                                                        <?php endif; ?>
                                                                                    </div>
                                                                                </div>
                                                                            <?php endif; ?>
                                                                        </div>

                                                                    </div>
                                                                    <div class="card-body px-3 py-3">

                                                                        <div class="link-secondary text-sm mt-1">
                                                                            <i
                                                                                class="material-icons-two-tone text-secondary f-16 me-1">star_rate</i>
                                                                            <span><?php echo e(__('Service')); ?> : </span>
                                                                            <?php echo e(!empty($task->services) ? $task->services->title : '-'); ?>

                                                                        </div>

                                                                        <div class="link-secondary text-sm mt-1">
                                                                            <i
                                                                                class="material-icons-two-tone text-secondary f-16 me-1">comment</i>
                                                                            <span><?php echo e(__('Duration')); ?> : </span>
                                                                            <?php echo e($task->duration); ?>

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

                        <div class="tab-pane" id="profile-3" role="tabpanel" aria-labelledby="profile-tab-3">
                            <div class="card border">
                                <div class="card-header">
                                    <div class="row align-items-center">
                                        <div class="col-sm-6">
                                            <h5 class="mb-0"><?php echo e(__('Service Appointment List')); ?></h5>
                                        </div>
                                        <div class="col-sm-6 text-sm-end">
                                            <?php if(Gate::check('create service appointment')): ?>
                                                <a class="btn btn-secondary btn-sm me-2 customModal " href="#"
                                                    data-url="<?php echo e(route('workorder.service.appointment', encrypt($workorder->id))); ?>"
                                                    data-size="md" data-title="<?php echo e(__('Service Appointment')); ?>">
                                                    <?php echo e(__('Service Appointment')); ?>

                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body pt-0">
                                    <div class="dt-responsive table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th><?php echo e(__('Start Date')); ?></th>
                                                    <th><?php echo e(__('Start Time')); ?></th>
                                                    <th><?php echo e(__('End Date')); ?></th>
                                                    <th><?php echo e(__('End Time')); ?></th>
                                                    <th><?php echo e(__('Status')); ?></th>
                                                    <th><?php echo e(__('Description')); ?></th>
                                                    <?php if(Gate::check('delete service appointment')): ?>
                                                        <th>#</th>
                                                    <?php endif; ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $appointment=$workorder->appointments; ?>
                                                <?php if(!empty($appointment)): ?>
                                                    <tr>
                                                        <td><?php echo e(dateFormat($appointment->start_date)); ?></td>
                                                        <td><?php echo e(timeFormat($appointment->start_time)); ?></td>
                                                        <td><?php echo e(dateFormat($appointment->end_date)); ?></td>
                                                        <td><?php echo e(timeFormat($appointment->end_time)); ?></td>

                                                        <td>
                                                            <?php if(in_array($appointment->status, ['pending', 'on_hold'])): ?>
                                                                <span
                                                                    class="badge text-bg-warning"><?php echo e(\App\Models\WOServiceAppointment::status()[$appointment->status]); ?></span>
                                                            <?php elseif(in_array($appointment->status, ['schedule', 'reschedule'])): ?>
                                                                <span
                                                                    class="badge text-bg-primary"><?php echo e(\App\Models\WOServiceAppointment::status()[$appointment->status]); ?></span>
                                                            <?php elseif($appointment->status == 'dispatched'): ?>
                                                                <span
                                                                    class="badge text-bg-info"><?php echo e(\App\Models\WOServiceAppointment::status()[$appointment->status]); ?></span>
                                                            <?php elseif($appointment->status == 'completed'): ?>
                                                                <span
                                                                    class="badge text-bg-success"><?php echo e(\App\Models\WOServiceAppointment::status()[$appointment->status]); ?></span>
                                                            <?php else: ?>
                                                                <span
                                                                    class="badge text-bg-danger"><?php echo e(\App\Models\WOServiceAppointment::status()[$appointment->status]); ?></span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?php echo e(!empty($appointment->notes) ? $appointment->notes : '-'); ?>

                                                        </td>
                                                        <?php if(Gate::check('delete service appointment')): ?>
                                                            <td>
                                                                <div class="cart-action">
                                                                    <?php echo Form::open([
                                                                        'method' => 'DELETE',
                                                                        'route' => ['workorder.service.appointment.destroy', encrypt($workorder->id)],
                                                                    ]); ?>

                                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete service appointment')): ?>
                                                                        <a class=" avtar avtar-xs btn-link-danger text-danger confirm_dialog"
                                                                            data-bs-toggle="tooltip"
                                                                            data-bs-original-title="<?php echo e(__('Detete')); ?>"
                                                                            href="#"> <i data-feather="trash-2"></i></a>
                                                                    <?php endif; ?>
                                                                    <?php echo Form::close(); ?>

                                                                </div>
                                                            </td>
                                                        <?php endif; ?>

                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane" id="profile-4" role="tabpanel" aria-labelledby="profile-tab-4">
                            <div class="card border">
                                <div class="card-header">
                                    <div class="row align-items-center">
                                        <div class="col-sm-6">
                                            <h5 class="mb-0"><?php echo e(__('Trips List')); ?></h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body pt-0">
                                    <div class="dt-responsive table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th><?php echo e(__('Trip No.')); ?></th>
                                                    <th><?php echo e(__('Workorder')); ?></th>
                                                    <th><?php echo e(__('User')); ?></th>
                                                    <th><?php echo e(__('Start Time')); ?></th>
                                                    <th><?php echo e(__('End Time')); ?></th>
                                                    <th><?php echo e(__('Distance (KM)')); ?></th>
                                                    <th><?php echo e(__('Description')); ?></th>
                                                    <?php if(Gate::check('edit trip') || Gate::check('delete trip')): ?>
                                                        <th><?php echo e(__('Action')); ?></th>
                                                    <?php endif; ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $__currentLoopData = $trips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <tr>
                                                        <td><?php echo e(tripPrefix() . $trip->trip_id); ?></td>
                                                        <td><?php echo e(!empty($trip->workOrders) ? workOrderPrefix() . $trip->workOrders->wo_id : '-'); ?>

                                                        </td>
                                                        <td><?php echo e(!empty($trip->users) ? $trip->users->name : '-'); ?></td>
                                                        <td><?php echo e(dateformat($trip->start_time) . ' ' . timeformat($trip->start_time)); ?>

                                                        </td>
                                                        <td><?php echo e(dateformat($trip->end_time) . ' ' . timeformat($trip->end_time)); ?>

                                                        </td>
                                                        <td><?php echo e($trip->distance); ?></td>
                                                        <td><?php echo e($trip->description); ?></td>

                                                        <?php if(Gate::check('edit trip') || Gate::check('delete trip')): ?>
                                                            <td>
                                                                <div class="cart-action">
                                                                    <?php echo Form::open(['method' => 'DELETE', 'route' => ['trip.destroy', encrypt($trip->id)]]); ?>

                                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit trip')): ?>
                                                                        <a class="avtar avtar-xs btn-link-secondary text-secondary customModal"
                                                                            data-bs-toggle="tooltip" data-size="lg"
                                                                            data-bs-original-title="<?php echo e(__('Edit')); ?>"
                                                                            href="#"
                                                                            data-url="<?php echo e(route('trip.edit', encrypt($trip->id))); ?>"
                                                                            data-title="<?php echo e(__('Edit trip')); ?>"> <i
                                                                                data-feather="edit"></i>
                                                                        </a>
                                                                    <?php endif; ?>
                                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete trip')): ?>
                                                                        <a class=" avtar avtar-xs btn-link-danger text-danger confirm_dialog"
                                                                            data-bs-toggle="tooltip"
                                                                            data-bs-original-title="<?php echo e(__('Detete')); ?>"
                                                                            href="#"> <i data-feather="trash-2"></i></a>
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

                        <div class="tab-pane" id="profile-5" role="tabpanel" aria-labelledby="profile-tab-5">
                            <div class="card border">
                                <div class="card-header">
                                    <div class="row align-items-center">
                                        <div class="col-sm-6">
                                            <h5 class="mb-0"><?php echo e(__('Time Sheets')); ?></h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body pt-0">
                                    <div class="dt-responsive table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th><?php echo e(__('Employee')); ?></th>
                                                    <th><?php echo e(__('Clock In Date')); ?></th>
                                                    <th><?php echo e(__('Clock In')); ?></th>
                                                    <th><?php echo e(__('Clock Out Date')); ?></th>
                                                    <th><?php echo e(__('Clock Out')); ?></th>
                                                    <?php if(Gate::check('edit attendance') || Gate::check('delete attendance')): ?>
                                                        <th><?php echo e(__('Action')); ?></th>
                                                    <?php endif; ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <tr>
                                                        <td><?php echo e(!empty($attendance->employees) ? $attendance->employees->name : '-'); ?>

                                                        </td>
                                                        <td><?php echo e(dateFormat($attendance->start_time)); ?> </td>
                                                        <td><?php echo e(timeFormat($attendance->start_time)); ?> </td>
                                                        <td><?php echo e(!empty($attendance->end_time) ? dateFormat($attendance->end_time) : '-'); ?>

                                                        <td><?php echo e(!empty($attendance->end_time) ? timeFormat($attendance->end_time) : '-'); ?>

                                                        </td>
                                                        <?php if(Gate::check('edit attendance') || Gate::check('delete attendance')): ?>
                                                            <td>
                                                                <div class="cart-action">
                                                                    <?php echo Form::open(['method' => 'DELETE', 'route' => ['attendance.destroy', encrypt($attendance->id)]]); ?>

                                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit attendance')): ?>
                                                                        <a class="avtar avtar-xs btn-link-secondary text-secondary customModal"
                                                                            data-bs-toggle="tooltip" data-size="md"
                                                                            data-bs-original-title="<?php echo e(__('Edit')); ?>"
                                                                            href="#"
                                                                            data-url="<?php echo e(route('attendance.edit', encrypt($attendance->id))); ?>"
                                                                            data-title="<?php echo e(__('Edit attendance')); ?>"> <i
                                                                                data-feather="edit"></i></a>
                                                                    <?php endif; ?>
                                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete attendance')): ?>
                                                                        <a class=" avtar avtar-xs btn-link-danger text-danger confirm_dialog"
                                                                            data-bs-toggle="tooltip"
                                                                            data-bs-original-title="<?php echo e(__('Detete')); ?>"
                                                                            href="#"> <i data-feather="trash-2"></i></a>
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

                        <div class="tab-pane" id="profile-6" role="tabpanel" aria-labelledby="profile-tab-6">
                            <div class="card border">
                                <div class="card-body">

                                    <div class="feedback-list" style="max-height: 350px; overflow-y: auto;">
                                        <?php $__currentLoopData = $workorder->feedbackS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feedback): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="bg-light rounded p-3 mb-3">
                                                <div class="d-flex align-items-start mb-2">
                                                    <div class="flex-shrink-0">
                                                        <img class="rounded-circle img-fluid"
                                                            style="width: 40px; height: 40px; object-fit: cover;"
                                                            src="<?php echo e(!empty($feedback->users) ? $profile . '/' . $feedback->users->profile : $profile . '/avatar.png'); ?>"
                                                            alt="User image">
                                                    </div>

                                                    <div class="flex-grow-1 mx-3">
                                                        <div
                                                            class="d-flex flex-wrap align-items-center justify-content-between">
                                                            <h6 class="mb-0 fw-bold">
                                                                <?php echo e(!empty($feedback->users) ? $feedback->users->name : __('Unknown User')); ?>

                                                            </h6>
                                                            <span class="text-muted small d-flex align-items-center">
                                                                <i class="fas fa-circle text-success f-8 me-2"></i>
                                                                <?php echo e(dateFormat($feedback->date)); ?>

                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <p class="text-muted mb-0">
                                                    <?php echo e($feedback->description); ?>

                                                </p>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>

                                <div class="card-body border-top">
                                    <?php echo e(Form::open(['url' => 'feedback', 'method' => 'post'])); ?>

                                    <div class="d-flex align-items-start">
                                        <div class="flex-shrink-0">
                                            <img class="rounded-circle d-none d-sm-inline-block me-2"
                                                style="width: 40px; height: 40px; object-fit: cover;"
                                                src="<?php echo e(!empty($user->profile) ? $profile . '/' . $user->profile : $profile . '/avatar.png'); ?>"
                                                alt="User image">
                                        </div>

                                        <div class="flex-grow-1">
                                            <div class="form-floating">
                                                <?php echo Form::textarea('description', null, [
                                                    'class' => 'form-control',
                                                    'id' => 'floatingaddcomment',
                                                    'placeholder' => __('Write a comment...'),
                                                    'rows' => 2,
                                                    'required' => 'required',
                                                    'style' => 'resize:none;',
                                                ]); ?>

                                                <label for="floatingaddcomment"><?php echo e(__('Write a comment...')); ?></label>
                                                <?php echo Form::hidden('wo_id', $workorder->id); ?>

                                            </div>
                                        </div>

                                        <div class="flex-shrink-0 ms-2">
                                            <button class="btn btn-secondary btn-lg"><?php echo e(__('Comment')); ?></button>
                                        </div>
                                    </div>
                                    <?php echo Form::close(); ?>

                                </div>
                            </div>

                        </div>

                        <div class="tab-pane" id="profile-7" role="tabpanel" aria-labelledby="profile-tab-7">
                            <div class="card ">
                                <div class="card-body">
                                    <?php echo e(Form::open([
                                        'route' => ['attachment.detail', encrypt($workorder->id)],
                                        'method' => 'POST',
                                        'enctype' => 'multipart/form-data',
                                    ])); ?>


                                    <div class="row">
                                        <div class="form-group col">
                                            <?php echo e(Form::label('title', __('Title'), ['class' => 'form-label'])); ?>

                                            <?php echo Form::text('title', null, [
                                                'class' => 'form-control',
                                                'placeholder' => 'Enter title',
                                                'required' => 'required',
                                            ]); ?>

                                        </div>
                                        <div class="form-group col">
                                            <?php echo e(Form::label('attachment', __('Attachment'), ['class' => 'form-label'])); ?>

                                            <?php echo Form::file('attachment', ['class' => 'form-control', 'required' => 'required']); ?>

                                        </div>
                                        <div class="form-group col">
                                            <?php echo e(Form::label('note', __('Note'), ['class' => 'form-label'])); ?>

                                            <?php echo Form::textarea('notes', null, ['class' => 'form-control', 'rows' => '1', 'placeholder' => 'Enter note']); ?>

                                        </div>
                                        <div class="col-auto mt-4">
                                            <?php echo e(Form::submit(__('Add'), ['class' => 'btn btn-secondary ml-10'])); ?>

                                        </div>
                                    </div>
                                    <?php echo Form::close(); ?>

                                </div>

                                <div class="card-body">
                                    <div class="feedback-list" style="max-height: 350px; overflow-y: auto;">
                                        <?php $__currentLoopData = $workorder->attachmentS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feedback): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="bg-light rounded p-3 mb-3">
                                                <div class="d-flex align-items-start mb-2">

                                                    <div class="flex-shrink-0">
                                                        <img class="rounded-circle img-fluid"
                                                            style="width: 40px; height: 40px; object-fit: cover;"
                                                            src="<?php echo e(!empty($feedback->users) ? $profile . '/' . $feedback->users->profile : $profile . '/avatar.png'); ?>"
                                                            alt="User image">
                                                    </div>

                                                    <div class="flex-grow-1 ms-3">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <h6 class="mb-0 fw-bold">
                                                                <?php echo e(!empty($feedback->users) ? $feedback->users->name : __('Unknown User')); ?>

                                                            </h6>
                                                            <span class="text-muted small">
                                                                <i class="fas fa-circle text-success f-8 me-1"></i>
                                                                <?php echo e(dateFormat($feedback->date)); ?>

                                                            </span>
                                                        </div>

                                                        <div
                                                            class="d-flex justify-content-between align-items-center mt-1">
                                                            <p class="mb-0 text-muted">
                                                                <?php echo e($feedback->title ?? '-'); ?>

                                                            </p>
                                                            <a href="<?php echo e(asset('/storage/upload/attachment/' . $feedback->attachment)); ?>"
                                                                target="_blank" class="text-decoration-none small">
                                                                <i class="ti ti-download"></i> <?php echo e(__('Download')); ?>

                                                            </a>
                                                        </div>

                                                        <p class="text-muted mt-2 mb-0">
                                                            <?php echo e($feedback->notes ?? '-'); ?>

                                                        </p>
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
        </div>
        <!-- [ sample-page ] end -->
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script-page'); ?>
    <script src="<?php echo e(asset('assets/js/plugins/dragula.min.js')); ?>"></script>
    <script>
        $(document).on("click", ".view-toggle", function() {
            var view = $(this).data("view");

            // Toggle active button
            $(".view-toggle").removeClass("active btn-secondary").addClass("btn-light");
            $(this).removeClass("btn-light").addClass("active btn-secondary");

            if (view === "list") {
                $("#list-view").removeClass("d-none");
                $("#kanban-view").addClass("d-none");
            } else {
                $("#kanban-view").removeClass("d-none");
                $("#list-view").addClass("d-none");
            }
        });
    </script>

    <script>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('change status wo task')): ?>
            (function($) {
                "use strict";

                var Kanban = function() {
                    this.$body = $("body")
                };

                Kanban.prototype.init = function() {
                    $('[data-plugin="dragula"]').each(function() {
                        var containerArr = [];

                        $(this).find('.pc-kanban-cards').each(function() {
                            containerArr.push(this);
                        });

                        dragula(containerArr).on('drop', function(el, targetResult, sourceResult, sibling) {

                            var applicantOrder = [];
                            $("#" + targetResult.id + " > div").each(function() {
                                applicantOrder[$(this).index()] = $(this).attr(
                                    'data-applicantId');
                            });

                            var applicantId = $(el).attr('data-applicantId');
                            var stageId = $(targetResult).attr('data-stageId');

                            let sourceCount = $("#" + sourceResult.id + " > div").length;
                            $("#" + sourceResult.id).closest('.kanban-column')
                                .find('.countTodo').text("(" + sourceCount + ")");

                            let targetCount = $("#" + targetResult.id + " > div").length;
                            $("#" + targetResult.id).closest('.kanban-column')
                                .find('.countTodo').text("(" + targetCount + ")");

                            console.log("Moved:", applicantId, "->", stageId, applicantOrder);


                            $.ajax({
                                url: '<?php echo e(route('sales.pipeline.order')); ?>',
                                type: 'POST',
                                data: {
                                    applicantId: applicantId,
                                    stageId: stageId,
                                    "_token": $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function(data) {
                                    toastrs("Success!", "Task moved to " + stageId +
                                        ".",
                                        "success");
                                },
                                error: function(xhr) {
                                    toastrs("Error!", "Something went wrong.", "error");
                                    console.error(xhr.responseText);
                                }
                            });
                        });
                    });
                };
                $.Dragula = new Kanban;
                $.Dragula.Constructor = Kanban;

            }(window.jQuery));

            (function($) {
                "use strict";
                $.Dragula.init()
            }(window.jQuery));
        <?php endif; ?>
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/itechleadz-solutions/Pictures/FSM/main_file/resources/views/workorder/show.blade.php ENDPATH**/ ?>
<?php $__env->startSection('page-title'); ?>
    <?php echo e(clientPrefix()); ?><?php echo e(!empty($client->clients) ? $client->clients->client_id : ''); ?> <?php echo e(__('Details')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a>
        </li>
        <li class="breadcrumb-item">
            <a href="<?php echo e(route('client.index')); ?>"><?php echo e(__('Client')); ?></a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">
                <?php echo e(clientPrefix()); ?><?php echo e(!empty($client->clients) ? $client->clients->client_id : ''); ?> <?php echo e(__('Details')); ?>

            </a>
        </li>
    </ul>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('css-page'); ?>
    <style>
        #clientwizard .wizard-nav .nav-link.active {
            background: var(--bs-secondary) !important;
            color: #fff !important;
            border-color: var(--bs-secondary) !important;
        }

        #clientwizard #theme-progress-bar {
            background: var(--bs-secondary) !important;
            transition: width .3s ease, background-color .3s ease;
        }

        #clientwizard .wizard-nav .nav-link.done {
            background: var(--bs-success) !important;
            color: #fff !important;
        }

        #clientwizard .wizard-nav .nav-link {
            transition: all .3s ease;
        }
    </style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-sm-12">
            <div id="clientwizard" class="form-wizard row justify-content-center">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body p-3">
                            <ul class="nav nav-pills nav-justified wizard-nav">

                                <li class="nav-item" data-target-form="#aboutForm">
                                    <a href="#aboutPane" data-bs-toggle="tab" data-toggle="tab" class="nav-link active">
                                        <i class="ph-duotone ph-user-circle"></i>
                                        <span class="d-none d-sm-inline"><?php echo e(__('About')); ?></span>
                                    </a>
                                </li>

                                <li class="nav-item" data-target-form="#requestsForm">
                                    <a href="#requestsPane" data-bs-toggle="tab" data-toggle="tab"
                                        class="nav-link icon-btn">
                                        <i class="ph-duotone ph-file-text"></i>
                                        <span class="d-none d-sm-inline"><?php echo e(__('WO Requests')); ?></span>
                                    </a>
                                </li>

                                <li class="nav-item" data-target-form="#estimationsForm">
                                    <a href="#estimationsPane" data-bs-toggle="tab" data-toggle="tab"
                                        class="nav-link icon-btn">
                                        <i class="ph-duotone ph-calculator"></i>
                                        <span class="d-none d-sm-inline"><?php echo e(__('Estimations')); ?></span>
                                    </a>
                                </li>

                                <li class="nav-item" data-target-form="#workordersForm">
                                    <a href="#workordersPane" data-bs-toggle="tab" data-toggle="tab"
                                        class="nav-link icon-btn">
                                        <i class="ph-duotone ph-wrench"></i>
                                        <span class="d-none d-sm-inline"><?php echo e(__('Work Orders')); ?></span>
                                    </a>
                                </li>

                                <li class="nav-item" data-target-form="#invoicesForm">
                                    <a href="#invoicesPane" data-bs-toggle="tab" data-toggle="tab"
                                        class="nav-link icon-btn">
                                        <i class="ph-duotone ph-receipt"></i>
                                        <span class="d-none d-sm-inline"><?php echo e(__('Invoices')); ?></span>
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="tab-content">
                                <div id="bar" class="progress mb-3" style="height:7px;">
                                    <div class="bar progress-bar progress-bar-striped progress-bar-animated"
                                        id="theme-progress-bar" style="background-color: var(--bs-secondary) !important;">
                                    </div>
                                </div>

                                <div class="tab-pane show active" id="aboutPane">
                                    <div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
                                        <div class="avtar avtar-xl bg-light-primary"
                                            style="width:56px;height:56px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:600;color:#4680ff;">
                                            <?php echo e(strtoupper(substr($client->name, 0, 1))); ?><?php echo e(strtoupper(substr(strstr($client->name, ' '), 1, 1))); ?>

                                        </div>
                                        <div class="flex-grow-1">
                                            <h5 class="mb-1"><?php echo e($client->name); ?></h5>
                                            <div class="d-flex flex-wrap gap-3">
                                                <span class="text-muted small"><i
                                                        class="ph-duotone ph-envelope me-1"></i><?php echo e($client->email); ?></span>
                                                <span class="text-muted small"><i
                                                        class="ph-duotone ph-phone me-1"></i><?php echo e($client->phone_number ?? '-'); ?></span>
                                                <?php if(!empty($client->clients->company)): ?>
                                                    <span class="text-muted small"><i
                                                            class="ph-duotone ph-buildings me-1"></i><?php echo e($client->clients->company); ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <?php if(!empty($client->clients)): ?>
                                            <span class="badge text-bg-light text-dark border" style="cursor:pointer;"
                                                onclick="window.location.href='<?php echo e(route('client.index', encrypt($client->clients->client_id))); ?>'">
                                                <?php echo e(clientPrefix()); ?><?php echo e($client->clients->client_id); ?>

                                            </span>
                                        <?php else: ?>
                                            <span class="badge text-bg-light text-dark border">
                                                -
                                            </span>
                                        <?php endif; ?>
                                    </div>


                                    <div class="row g-2 mb-4">
                                        <div class="col-6 col-md-3">
                                            <div class="bg-light-primary rounded p-3 text-center">
                                                <div class="text-muted small mb-1"><?php echo e(__('WO Requests')); ?></div>
                                                <div class="h4 mb-0 text-primary"><?php echo e($woRequests->count()); ?></div>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="bg-light-success rounded p-3 text-center">
                                                <div class="text-muted small mb-1"><?php echo e(__('Estimations')); ?></div>
                                                <div class="h4 mb-0 text-success"><?php echo e($estimations->count()); ?></div>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="bg-light-info rounded p-3 text-center">
                                                <div class="text-muted small mb-1"><?php echo e(__('Work Orders')); ?></div>
                                                <div class="h4 mb-0 text-info"><?php echo e($workorders->count()); ?></div>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="bg-light-warning rounded p-3 text-center">
                                                <div class="text-muted small mb-1"><?php echo e(__('Invoices')); ?></div>
                                                <div class="h4 mb-0 text-warning"><?php echo e($invoices->count()); ?></div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <h6 class="text-muted text-uppercase small mb-3 mt-3">
                                        <i class="ph-duotone ph-user me-1"></i><?php echo e(__('Personal Info')); ?>

                                    </h6>
                                    <div class="row">
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b><?php echo e(__('Name')); ?></b>
                                                <p class="mb-20"><?php echo e($client->name); ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b><?php echo e(__('Email')); ?></b>
                                                <p class="mb-20"><?php echo e($client->email); ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b><?php echo e(__('Phone Number')); ?></b>
                                                <p class="mb-20"><?php echo e($client->phone_number ?? '-'); ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b><?php echo e(__('Company')); ?></b>
                                                <p class="mb-20">
                                                    <?php echo e(!empty($client->clients) ? $client->clients->company : '-'); ?></p>
                                            </div>
                                        </div>
                                    </div>

                                    <hr>
                                    <h6 class="text-muted text-uppercase small mb-3">
                                        <i class="ph-duotone ph-map-pin me-1"></i><?php echo e(__('Service Address')); ?>

                                    </h6>
                                    <div class="row mt-3">
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b><?php echo e(__('Country')); ?></b>
                                                <p class="mb-20">
                                                    <?php echo e(!empty($client->clients) ? $client->clients->service_country : '-'); ?>

                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b><?php echo e(__('State')); ?></b>
                                                <p class="mb-20">
                                                    <?php echo e(!empty($client->clients) ? $client->clients->service_state : '-'); ?>

                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b><?php echo e(__('City')); ?></b>
                                                <p class="mb-20">
                                                    <?php echo e(!empty($client->clients) ? $client->clients->service_city : '-'); ?>

                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b><?php echo e(__('Zip Code')); ?></b>
                                                <p class="mb-20">
                                                    <?php echo e(!empty($client->clients) ? $client->clients->service_zip_code : '-'); ?>

                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-8 col-lg-8">
                                            <div class="detail-group">
                                                <b><?php echo e(__('Address')); ?></b>
                                                <p class="mb-20">
                                                    <?php echo e(!empty($client->clients) ? $client->clients->service_address : '-'); ?>

                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <hr>
                                    <h6 class="text-muted text-uppercase small mb-3">
                                        <i class="ph-duotone ph-credit-card me-1"></i><?php echo e(__('Billing Address')); ?>

                                    </h6>
                                    <div class="row mt-3">
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b><?php echo e(__('Billing Country')); ?></b>
                                                <p class="mb-20">
                                                    <?php echo e(!empty($client->clients) ? $client->clients->billing_country : '-'); ?>

                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b><?php echo e(__('Billing State')); ?></b>
                                                <p class="mb-20">
                                                    <?php echo e(!empty($client->clients) ? $client->clients->billing_state : '-'); ?>

                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b><?php echo e(__('Billing City')); ?></b>
                                                <p class="mb-20">
                                                    <?php echo e(!empty($client->clients) ? $client->clients->billing_city : '-'); ?>

                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b><?php echo e(__('Billing Zip Code')); ?></b>
                                                <p class="mb-20">
                                                    <?php echo e(!empty($client->clients) ? $client->clients->billing_zip_code : '-'); ?>

                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-8 col-lg-8">
                                            <div class="detail-group">
                                                <b><?php echo e(__('Billing Address')); ?></b>
                                                <p class="mb-20">
                                                    <?php echo e(!empty($client->clients) ? $client->clients->billing_address : '-'); ?>

                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane" id="requestsPane">
                                    <div class="dt-responsive table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead>
                                                <tr>
                                                    <th><?php echo e(__('Request Detail')); ?></th>
                                                    <th><?php echo e(__('Asset')); ?></th>
                                                    <th><?php echo e(__('Due Date')); ?></th>
                                                    <th><?php echo e(__('Priority')); ?></th>
                                                    <th><?php echo e(__('Status')); ?></th>
                                                    <th><?php echo e(__('Assigned To')); ?></th>
                                                    <th><?php echo e(__('Preferred Date')); ?></th>
                                                    <th><?php echo e(__('Preferred Time')); ?></th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $__empty_1 = true; $__currentLoopData = $woRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                    <tr>
                                                        <td class="text-truncate" style="max-width:100px;">
                                                            <?php echo e($req->request_detail ?? '-'); ?>

                                                        </td>
                                                        <td><?php echo e(!empty($req->assets) ? $req->assets->name : '-'); ?></td>
                                                        <td><?php echo e(dateFormat($req->due_date ?? '-')); ?></td>
                                                        <td>
                                                            <?php if($req->priority == 'low'): ?>
                                                                <span
                                                                    class="badge text-bg-primary"><?php echo e(\App\Models\WORequest::priority()[$req->priority]); ?></span>
                                                            <?php elseif($req->priority == 'medium'): ?>
                                                                <span
                                                                    class="badge text-bg-info"><?php echo e(\App\Models\WORequest::priority()[$req->priority]); ?></span>
                                                            <?php elseif($req->priority == 'high'): ?>
                                                                <span
                                                                    class="badge text-bg-warning"><?php echo e(\App\Models\WORequest::priority()[$req->priority]); ?></span>
                                                            <?php elseif($req->priority == 'critical'): ?>
                                                                <span
                                                                    class="badge text-bg-danger"><?php echo e(\App\Models\WORequest::priority()[$req->priority]); ?></span>
                                                            <?php else: ?>
                                                                <span class="badge text-bg-secondary">-</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php if($req->status == 'pending'): ?>
                                                                <span
                                                                    class="badge text-bg-warning"><?php echo e(\App\Models\WORequest::status()[$req->status]); ?></span>
                                                            <?php elseif($req->status == 'in_progress'): ?>
                                                                <span
                                                                    class="badge text-bg-primary"><?php echo e(\App\Models\WORequest::status()[$req->status]); ?></span>
                                                            <?php elseif($req->status == 'completed'): ?>
                                                                <span
                                                                    class="badge text-bg-success"><?php echo e(\App\Models\WORequest::status()[$req->status]); ?></span>
                                                            <?php elseif($req->status == 'cancel'): ?>
                                                                <span
                                                                    class="badge text-bg-danger"><?php echo e(\App\Models\WORequest::status()[$req->status]); ?></span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?php echo e(!empty($req->assigned) ? $req->assigned->name : '-'); ?></td>
                                                        <td><?php echo e(dateFormat($req->preferred_date)); ?></td>
                                                        <td><?php echo e($req->preferred_time ?? '-'); ?></td>
                                                    </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                    <tr>
                                                        <td colspan="10" class="text-center text-muted py-4">
                                                            <i class="ph-duotone ph-file-x f-30 d-block mb-2"></i>
                                                            <?php echo e(__('No WO Requests found for this client.')); ?>

                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="tab-pane" id="estimationsPane">
                                    <div class="dt-responsive table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead>
                                                <tr>

                                                    <th><?php echo e(__('Estimation ID')); ?></th>
                                                    <th><?php echo e(__('Asset')); ?></th>
                                                    <th><?php echo e(__('Due Date')); ?></th>
                                                    <th><?php echo e(__('Status')); ?></th>
                                                    <th class="text-end"><?php echo e(__('Grand Total')); ?></th>
                                                    <th><?php echo e(__('Action')); ?></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $__empty_1 = true; $__currentLoopData = $estimations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $estimation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                    <tr>

                                                        <td>
                                                            <a href="<?php echo e(route('estimation.show', encrypt($estimation->id))); ?>"
                                                                class="text-primary fw-500">
                                                                <?php echo e(estimationPrefix() . $estimation->estimation_id); ?>

                                                            </a>
                                                        </td>
                                                        <td><?php echo e(!empty($estimation->assets) ? $estimation->assets->name : '-'); ?>

                                                        </td>
                                                        <td><?php echo e(dateFormat($estimation->due_date)); ?></td>
                                                        <td>
                                                            <?php if($estimation->status == 'pending'): ?>
                                                                <span
                                                                    class="badge text-bg-warning"><?php echo e(\App\Models\Estimation::status()[$estimation->status]); ?></span>
                                                            <?php elseif($estimation->status == 'approved' || $estimation->status == 'completed'): ?>
                                                                <span
                                                                    class="badge text-bg-success"><?php echo e(\App\Models\Estimation::status()[$estimation->status]); ?></span>
                                                            <?php elseif($estimation->status == 'on_hold'): ?>
                                                                <span
                                                                    class="badge text-bg-primary"><?php echo e(\App\Models\Estimation::status()[$estimation->status]); ?></span>
                                                            <?php else: ?>
                                                                <span
                                                                    class="badge text-bg-danger"><?php echo e(\App\Models\Estimation::status()[$estimation->status]); ?></span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td class="text-end fw-500">
                                                            <?php echo e(priceFormat($estimation->getEstimationSubTotalAmount())); ?>

                                                        </td>
                                                        <td>
                                                            <a href="<?php echo e(route('estimation.show', encrypt($estimation->id))); ?>"
                                                                class="avtar avtar-xs btn-link-secondary text-secondary"
                                                                data-bs-toggle="tooltip"
                                                                data-bs-original-title="<?php echo e(__('View')); ?>">
                                                                <i data-feather="eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                    <tr>
                                                        <td colspan="7" class="text-center text-muted py-4">
                                                            <i class="ph-duotone ph-file-x f-30 d-block mb-2"></i>
                                                            <?php echo e(__('No Estimations found for this client.')); ?>

                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                            <?php if($estimations->count()): ?>
                                                <tfoot>
                                                    <tr class="table-light">
                                                        <td colspan="5" class="text-end fw-500"><?php echo e(__('Total')); ?>

                                                        </td>
                                                        <td class="text-end fw-500 text-primary">
                                                            <?php echo e(priceFormat($estimations->sum(fn($e) => $e->getEstimationSubTotalAmount()))); ?>

                                                        </td>
                                                        <td></td>
                                                    </tr>
                                                </tfoot>
                                            <?php endif; ?>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane" id="workordersPane">
                                    <div class="dt-responsive table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead>
                                                <tr>

                                                    <th><?php echo e(__('WO ID')); ?></th>
                                                    <th><?php echo e(__('Type')); ?></th>
                                                    <th><?php echo e(__('Asset')); ?></th>
                                                    <th><?php echo e(__('Assigned To')); ?></th>
                                                    <th><?php echo e(__('Due Date')); ?></th>
                                                    <th><?php echo e(__('Priority')); ?></th>
                                                    <th><?php echo e(__('Status')); ?></th>
                                                    <th class="text-end"><?php echo e(__('Total')); ?></th>
                                                    <th><?php echo e(__('Action')); ?></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $__empty_1 = true; $__currentLoopData = $workorders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $workorder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                    <tr>

                                                        <td>
                                                            <a href="<?php echo e(route('workorder.show', encrypt($workorder->id))); ?>"
                                                                class="text-primary fw-500">
                                                                <?php echo e(workOrderPrefix() . $workorder->wo_id); ?>

                                                            </a>
                                                        </td>
                                                        <td><?php echo e(!empty($workorder->types) ? $workorder->types->type : '-'); ?>

                                                        </td>
                                                        <td><?php echo e(!empty($workorder->assets) ? $workorder->assets->name : '-'); ?>

                                                        </td>
                                                        <td><?php echo e(!empty($workorder->assigned) ? $workorder->assigned->name : '-'); ?>

                                                        </td>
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
                                                            <?php else: ?>
                                                                <span class="badge text-bg-secondary">-</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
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
                                                        </td>
                                                        <td class="text-end fw-500">
                                                            <?php echo e(priceFormat($workorder->getWorkorderTotalAmount())); ?></td>
                                                        <td>
                                                            <a href="<?php echo e(route('workorder.show', encrypt($workorder->id))); ?>"
                                                                class="avtar avtar-xs btn-link-secondary text-secondary"
                                                                data-bs-toggle="tooltip"
                                                                data-bs-original-title="<?php echo e(__('View')); ?>">
                                                                <i data-feather="eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                    <tr>
                                                        <td colspan="10" class="text-center text-muted py-4">
                                                            <i class="ph-duotone ph-file-x f-30 d-block mb-2"></i>
                                                            <?php echo e(__('No Work Orders found for this client.')); ?>

                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                            <?php if($workorders->count()): ?>
                                                <tfoot>
                                                    <tr class="table-light">
                                                        <td colspan="8" class="text-end fw-500"><?php echo e(__('Total')); ?>

                                                        </td>
                                                        <td class="text-end fw-500 text-primary">
                                                            <?php echo e(priceFormat($workorders->sum(fn($w) => $w->getWorkorderTotalAmount()))); ?>

                                                        </td>
                                                        <td></td>
                                                    </tr>
                                                </tfoot>
                                            <?php endif; ?>
                                        </table>
                                    </div>
                                </div>

                                <div class="tab-pane" id="invoicesPane">
                                    <div class="dt-responsive table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead>
                                                <tr>

                                                    <th><?php echo e(__('Invoice ID')); ?></th>
                                                    <th><?php echo e(__('Work Order')); ?></th>
                                                    <th><?php echo e(__('Invoice Date')); ?></th>
                                                    <th><?php echo e(__('Due Date')); ?></th>
                                                    <th class="text-end"><?php echo e(__('Sub Total')); ?></th>
                                                    <th class="text-end"><?php echo e(__('Discount')); ?></th>
                                                    <th class="text-end"><?php echo e(__('Grand Total')); ?></th>
                                                    <th><?php echo e(__('Status')); ?></th>
                                                    <th><?php echo e(__('Action')); ?></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                    <?php
                                                        $relatedWO = $workorders->firstWhere('id', $invoice->wo_id);
                                                    ?>
                                                    <tr>

                                                        <td>
                                                            <a href="<?php echo e(route('invoice.show', encrypt($invoice->id))); ?>"
                                                                class="text-primary fw-500">
                                                                <?php echo e(invoicePrefix() . $invoice->invoice_id); ?>

                                                            </a>
                                                        </td>
                                                        <td>
                                                            <?php if(!empty($relatedWO)): ?>
                                                                <a href="<?php echo e(route('workorder.show', encrypt($relatedWO->id))); ?>"
                                                                    class="text-secondary">
                                                                    <?php echo e(workOrderPrefix() . $relatedWO->wo_id); ?>

                                                                </a>
                                                            <?php else: ?>
                                                                -
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?php echo e(dateFormat($invoice->invoice_date)); ?></td>
                                                        <td><?php echo e(dateFormat($invoice->due_date)); ?></td>
                                                        <td class="text-end"><?php echo e(priceFormat($invoice->total)); ?></td>
                                                        <td class="text-end text-danger">
                                                            <?php if($invoice->discount > 0): ?>
                                                                - <?php echo e(priceFormat($invoice->discount)); ?>

                                                            <?php else: ?>
                                                                -
                                                            <?php endif; ?>
                                                        </td>
                                                        <td class="text-end fw-500">
                                                            <?php echo e(priceFormat($invoice->total - $invoice->discount)); ?></td>
                                                        <td>
                                                            <?php if($invoice->status == 'paid'): ?>
                                                                <span
                                                                    class="badge text-bg-success"><?php echo e(\App\Models\Invoice::status()[$invoice->status]); ?></span>
                                                            <?php elseif($invoice->status == 'In Process'): ?>
                                                                <span
                                                                    class="badge text-bg-info"><?php echo e($invoice->status); ?></span>
                                                            <?php else: ?>
                                                                <span
                                                                    class="badge text-bg-danger"><?php echo e(\App\Models\Invoice::status()[$invoice->status]); ?></span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <a href="<?php echo e(route('invoice.show', encrypt($invoice->id))); ?>"
                                                                class="avtar avtar-xs btn-link-secondary text-secondary"
                                                                data-bs-toggle="tooltip"
                                                                data-bs-original-title="<?php echo e(__('View')); ?>">
                                                                <i data-feather="eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                    <tr>
                                                        <td colspan="10" class="text-center text-muted py-4">
                                                            <i class="ph-duotone ph-file-x f-30 d-block mb-2"></i>
                                                            <?php echo e(__('No Invoices found for this client.')); ?>

                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                            <?php if($invoices->count()): ?>
                                                <tfoot>
                                                    <tr class="table-light">
                                                        <td colspan="7" class="text-end fw-500">
                                                            <?php echo e(__('Grand Total')); ?></td>
                                                        <td class="text-end fw-500 text-primary">
                                                            <?php echo e(priceFormat($invoices->sum(fn($i) => $i->total - $i->discount))); ?>

                                                        </td>
                                                        <td colspan="2"></td>
                                                    </tr>
                                                </tfoot>
                                            <?php endif; ?>
                                        </table>
                                    </div>
                                </div>

                                <div class="d-flex wizard justify-content-between flex-wrap gap-2 mt-3">
                                    <div class="first">
                                        <a href="javascript:void(0);" class="btn btn-secondary"><?php echo e(__('First')); ?></a>
                                    </div>
                                    <div class="d-flex">
                                        <div class="previous me-2">
                                            <a href="javascript:void(0);"
                                                class="btn btn-secondary"><?php echo e(__('Back To Previous')); ?></a>
                                        </div>
                                        <div class="next">
                                            <a href="javascript:void(0);"
                                                class="btn btn-secondary"><?php echo e(__('Next Step')); ?></a>
                                        </div>
                                    </div>
                                    <div class="last">
                                        <a href="javascript:void(0);" class="btn btn-secondary"><?php echo e(__('Finish')); ?></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script-page'); ?>
    <script src="<?php echo e(asset('assets/js/plugins/wizard.min.js')); ?>"></script>
    <script>
        new Wizard('#clientwizard', {
            validate: false,
            progress: true
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/itechleadz-solutions/Pictures/FSM/main_file/resources/views/client/show.blade.php ENDPATH**/ ?>
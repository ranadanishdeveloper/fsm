<?php $__env->startSection('page-title'); ?>
    <?php echo e(__('Dashboard')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item" aria-current="page"><?php echo e(__('Dashboard')); ?></li>
<?php $__env->stopSection(); ?>
<style>
    #calendar {
        height: 350px !important;
        overflow-y: auto;
    }
</style>

<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-secondary">
                                <i class="ti ti-location f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1"><?php echo e(__('Total WO Request')); ?></p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><?php echo e($result['totalWORequest']); ?>

                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-primary">
                                <i class="ti ti-file-text f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1"><?php echo e(__('Today WO Request')); ?></p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><?php echo e($result['todayWORequest']); ?>

                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-warning">
                                <i class="ti ti-tag f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1"><?php echo e(__('Total Work Order')); ?></p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><?php echo e($result['totalWorkOrder']); ?>

                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-info">
                                <i class="ti ti-credit-card f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1"><?php echo e(__('Today Work Order')); ?></p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><?php echo e($result['todayWorkOrder']); ?>

                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-4">

            <div class="col-lg-6">

                
                <div class="card">
                    <div class="card-header">
                        <h5><?php echo e(__('Current Week WO Requests')); ?></h5>
                    </div>

                    <div class="card-body pt-0 table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th><?php echo e(__('Employee')); ?></th>
                                    <th><?php echo e(__('Asset')); ?></th>
                                    <th><?php echo e(__('Priority')); ?></th>
                                    <th><?php echo e(__('Status')); ?></th>
                                    <th><?php echo e(__('Due Date')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $result['currentWeekWORequests']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><?php echo e($request->assigned->name ?? '-'); ?></td>
                                        <td><?php echo e($request->assets->name ?? '-'); ?></td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?php echo e(ucfirst($request->priority)); ?>

                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">
                                                <?php echo e(ucwords(str_replace('_', ' ', $request->status))); ?>

                                            </span>
                                        </td>
                                        <td><?php echo e(!empty($request->due_date) ? DateFormat($request->due_date) : '-'); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            <?php echo e(__('No Data Found')); ?>

                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                
                <div class="card mt-3">
                    <div class="card-header">
                        <h5><?php echo e(__('Current Week Work Orders')); ?></h5>
                    </div>

                    <div class="card-body pt-0 table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th><?php echo e(__('WO ID')); ?></th>
                                    <th><?php echo e(__('Employee')); ?></th>
                                    <th><?php echo e(__('Asset')); ?></th>
                                    <th><?php echo e(__('Status')); ?></th>
                                    <th><?php echo e(__('Due Date')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $result['currentWeekWorkOrders']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $workOrder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><?php echo e($workOrder->wo_id ?? '-'); ?></td>
                                        <td><?php echo e($workOrder->assigned->name ?? '-'); ?></td>
                                        <td><?php echo e($workOrder->assets->name ?? '-'); ?></td>
                                        <td>
                                            <span class="badge bg-success">
                                                <?php echo e(ucwords(str_replace('_', ' ', $workOrder->status))); ?>

                                            </span>
                                        </td>
                                        <td><?php echo e(!empty($workOrder->due_date) ? DateFormat($workOrder->due_date) : '-'); ?>

                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            <?php echo e(__('No Data Found')); ?>

                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <div class="col-lg-6">

                <div class="card h-100">
                    <div class="card-header">
                        <div class="float-end">
                            <?php if($result['status'] == 1): ?>
                                <a class="btn btn-secondary customModal" data-bs-toggle="tooltip" data-size="md"
                                    data-bs-original-title="<?php echo e(__('Clock In')); ?>" href="#"
                                    data-url="<?php echo e(route('employee.clock', encrypt(\Auth::user()->id))); ?>"
                                    data-title="<?php echo e(__('Clock In')); ?>">
                                    <?php echo e(__('Clock In')); ?>

                                </a>
                            <?php else: ?>
                                <a href="<?php echo e(route('clock.in.out', encrypt(0))); ?>" class="btn btn-danger">
                                    <?php echo e(__('Clock Out')); ?>

                                </a>
                            <?php endif; ?>
                        </div>

                        <h5><?php echo e(__('Calendar')); ?></h5>
                    </div>

                    <div class="card-body p-2">
                        <div id="calendar" class="calendar"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="calendar-modal" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header justify-content-between align-items-center">
                        <h3 class="calendar-modal-title f-w-600 text-truncate">Modal title</h3>
                        <a href="#" class="avtar avtar-s btn-link-danger btn-pc-default" data-bs-dismiss="modal">
                            <i class="ti ti-x f-20"></i>
                        </a>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="avtar avtar-xs bg-light-secondary">
                                    <i class="ti ti-heading f-20"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="mb-1"><b>Title</b></h5>
                                <p class="pc-event-title text-muted"></p>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="avtar avtar-xs bg-light-danger">
                                    <i class="ti ti-calendar-event f-20"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="mb-1"><b>Start Date</b></h5>
                                <p class="pc-event-date text-muted"></p>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="avtar avtar-xs bg-light-warning">
                                    <i class="ti ti-calendar-time f-20"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="mb-1"><b>End Date</b></h5>
                                <p class="pc-event-time text-muted"></p>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer justify-content-between">
                        <ul class="list-inline me-auto mb-0">
                            <li class="list-inline-item align-bottom">
                                <a href="#" id="pc_event_show"
                                    class="avtar avtar-s btn-link-warning btn-pc-default text-warning bg-light-warning"
                                    data-bs-toggle="tooltip">
                                    <i class="ti ti-eye f-18"></i>
                                </a>

                            </li>
                        </ul>
                        <div class="flex-grow-1 text-end">
                            <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal"><?php echo e(__('Close')); ?></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script-page'); ?>
    <script>
        var eventData = <?php echo json_encode($result['calendar']); ?>;
    </script>
    <script src="<?php echo e(asset('assets/js/plugins/index.global.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/pages/calendar.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/itechleadz-solutions/Pictures/FSM/main_file/resources/views/dashboard/employee.blade.php ENDPATH**/ ?>
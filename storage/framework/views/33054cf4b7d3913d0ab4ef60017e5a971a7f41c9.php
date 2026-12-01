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

            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $WORequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $woRequest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="text-truncate" style="max-width:100px;">
                        <?php echo e($woRequest->request_detail); ?>

                    </td>
                    <td><?php echo e(!empty($woRequest->clients) ? $woRequest->clients->name : '-'); ?> </td>
                    <td><?php echo e(!empty($woRequest->assets) ? $woRequest->assets->name : '-'); ?> </td>
                    <td><?php echo e(dateFormat($woRequest->due_date)); ?> </td>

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
                    <td><?php echo e(!empty($woRequest->assigned) ? $woRequest->assigned->name : '-'); ?> </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php /**PATH /home/itechleadz-solutions/Pictures/FSM/main_file/resources/views/report/worequest_report.blade.php ENDPATH**/ ?>
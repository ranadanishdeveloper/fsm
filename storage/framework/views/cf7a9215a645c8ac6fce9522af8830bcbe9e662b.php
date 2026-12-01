<?php echo e(Form::open(['url' => 'leave', 'method' => 'post'])); ?>

<div class="modal-body pt-1">
    <?php
        $subscriptionData = currentSubscription();
    ?>
    <?php if(settings()['openai_module'] == 'on' &&
            (Auth::user()->type === 'super admin' ||
                ($subscriptionData['pricing_feature_settings'] === 'off' ||
                    $subscriptionData['subscription']->enabled_openai == 1))): ?>
        <div class="text-end">
            <a href="javascript:void(0)" class="btn btn-primary mb-2 aiModal" data-bs-toggle="tooltip"
                data-bs-placement="left" title="<?php echo e(__('AI Content Generator')); ?>" data-size="lg"
                data-url="<?php echo e(route('generate.template', ['leave'])); ?>" data-title = "<?php echo e(__('AI Content Generator')); ?>">
                <?php echo e(__('AI Content Generator')); ?>

            </a>
        </div>
    <?php endif; ?>
    <div class="row">
        <?php if(\Auth::user()->type != 'employee'): ?>
            <div class="form-group col-md-12">
                <?php echo e(Form::label('employee_id', __('Employee'), ['class' => 'form-label'])); ?> <span
                    class="text-danger">*</span>
                <?php echo e(Form::select('employee_id', $employees, null, ['class' => 'form-control hidesearch', 'required' => 'required'])); ?>

            </div>
        <?php else: ?>
            <?php echo Form::hidden('employee_id', \Auth::user()->id, []); ?>

        <?php endif; ?>
        <div class="form-group col-md-12">
            <?php echo e(Form::label('start_date', __('Start Date'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::dateTimeLocal('start_date', null, ['class' => 'form-control', 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-12">
            <?php echo e(Form::label('end_date', __('End Date'), ['class' => 'form-label'])); ?><span class="text-danger">*</span>
            <?php echo e(Form::dateTimeLocal('end_date', null, ['class' => 'form-control', 'required' => 'required'])); ?>

        </div>

        <?php if(\Auth::user()->type != 'employee'): ?>
            <div class="form-group col-md-12">
                <?php echo e(Form::label('status', __('Status'), ['class' => 'form-label'])); ?> <span class="text-danger">*</span>
                <?php echo e(Form::select('status', $status, null, ['class' => 'form-control hidesearch', 'required' => 'required'])); ?>

            </div>
        <?php endif; ?>
        <div class="form-group col-md-12">
            <?php echo e(Form::label('reason', __('Reason'), ['class' => 'form-label'])); ?><span class="text-danger">*</span>
            <?php echo e(Form::textarea('reason', null, ['class' => 'form-control', 'rows' => '2', 'required' => 'required'])); ?>

        </div>
    </div>
</div>
<div class="modal-footer">
    <?php echo e(Form::submit(__('Create'), ['class' => 'btn btn-secondary ml-10'])); ?>

</div>
<?php echo e(Form::close()); ?>

<?php /**PATH /home/itechleadz-solutions/Pictures/FSM/main_file/resources/views/leave/create.blade.php ENDPATH**/ ?>
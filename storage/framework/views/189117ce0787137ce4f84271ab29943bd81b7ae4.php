<?php echo e(Form::model($leave, ['route' => ['leave.update', encrypt($leave->id)], 'method' => 'PUT'])); ?>

<div class="modal-body">
    <div class="row">
        <div class="form-group col-md-12">
            <?php echo e(Form::label('employee_id', __('Employee'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::select('employee_id', $employees, null, ['class' => 'form-control hidesearch', 'required' => 'required'])); ?>

        </div>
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
    <?php echo e(Form::submit(__('Update'), ['class' => 'btn btn-secondary ml-10'])); ?>

</div>
<?php echo e(Form::close()); ?>

<?php /**PATH /home/itechleadz-solutions/Pictures/FSM/main_file/resources/views/leave/edit.blade.php ENDPATH**/ ?>
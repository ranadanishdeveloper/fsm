<?php echo e(Form::open(['url' => 'wo-request', 'method' => 'post'])); ?>

<div class="modal-body">
    <?php
        $subscriptionData = currentSubscription();
    ?>
    <?php if(settings()['openai_module'] == 'on' &&
            (Auth::user()->type === 'super admin' ||
                ($subscriptionData['pricing_feature_settings'] === 'off' ||
                    $subscriptionData['subscription']->enabled_openai == 1))): ?>
        <div class="text-end">
            <a href="javascript:void(0)" class="btn btn-primary mb-2 aiModal" data-size="lg"
                data-url="<?php echo e(route('generate.template', ['request'])); ?>" data-title="<?php echo e(__('AI Content Generator')); ?>">
                <span><?php echo e(__('AI Content Generator')); ?></span>
            </a>
        </div>
    <?php endif; ?>
    <div class="row">
        <div class="form-group col-md-12">
            <?php echo e(Form::label('request_detail', __('Request Detail'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::textarea('request_detail', null, ['class' => 'form-control', 'rows' => 1, 'required' => 'required'])); ?>

        </div>
        <?php if(\Auth::user()->type != 'client'): ?>
            <div class="form-group col-md-6">
                <?php echo e(Form::label('client', __('Client'), ['class' => 'form-label'])); ?>

                <span class="text-danger">*</span>

                <?php echo Form::select('client', $clients, null, [
                    'class' => 'form-control hidesearch',
                    'required' => 'required',
                    'id' => 'client_id',
                ]); ?>

            </div>
        <?php else: ?>
            <?php echo Form::hidden('client', \Auth::user()->id); ?>

            <?php echo Form::hidden('status', 'pending'); ?>

        <?php endif; ?>

        <div class="form-group col-md-6">
            <?php echo e(Form::label('asset', __('Asset'), ['class' => 'form-label'])); ?>

            <span class="text-danger">*</span>

            <select name="asset" id="asset_id" class="form-control select2" required>
                <option value=""><?php echo e(__('Select Asset')); ?></option>
            </select>
        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('due_date', __('Due Date'), ['class' => 'form-label'])); ?> <span class="text-danger">*</span>
            <?php echo e(Form::date('due_date', null, ['class' => 'form-control', 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('priority', __('Priority'), ['class' => 'form-label'])); ?> <span class="text-danger">*</span>
            <?php echo Form::select('priority', $priority, null, ['class' => 'form-control hidesearch', 'required' => 'required']); ?>

        </div>
        <?php if(\Auth::user()->type != 'client'): ?>
            <div class="form-group col-md-6">
                <?php echo e(Form::label('status', __('Status'), ['class' => 'form-label'])); ?> <span class="text-danger">*</span>
                <?php echo Form::select('status', $status, null, ['class' => 'form-control hidesearch', 'required' => 'required']); ?>

            </div>
            <div class="form-group col-md-6">
                <?php echo e(Form::label('assign', __('Assign Employee'), ['class' => 'form-label'])); ?> <span
                    class="text-danger">*</span>
                <?php echo Form::select('assign', $users, null, ['class' => 'form-control hidesearch']); ?>

            </div>
        <?php endif; ?>
        <div class="form-group <?php echo e(\Auth::user()->type != 'client' ? 'col-md-12' : 'col-md-6'); ?> ">
            <?php echo e(Form::label('notes', __('Notes'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::textarea('notes', null, ['class' => 'form-control', 'rows' => 2])); ?>

        </div>
        <hr>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('preferred_date', __('Preferred Date'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::date('preferred_date', null, ['class' => 'form-control'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('preferred_time', __('Preferred Time'), ['class' => 'form-label'])); ?>

            <?php echo Form::select('preferred_time', $time, null, ['class' => 'form-control hidesearch']); ?>

        </div>
        <div class="form-group col-md-12">
            <?php echo e(Form::label('preferred_note', __('Preference Note'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::textarea('preferred_note', null, ['class' => 'form-control', 'rows' => 1])); ?>

        </div>
    </div>
</div>
<div class="modal-footer">
    <?php echo e(Form::submit(__('Create'), ['class' => 'btn btn-secondary ml-10'])); ?>

</div>
<?php echo e(Form::close()); ?>

<script>
    $(document).on('change', '#client_id', function() {
        loadAssets($(this).val());
    });

    function loadAssets(client_id) {
        $.ajax({
            url: "<?php echo e(url('get-client-assets')); ?>/" + client_id,
            type: "GET",
            dataType: "json",
            success: function(response) {
                let options = '<option value="">Select Asset</option>';

                $.each(response, function(index, asset) {
                    options += '<option value="' + asset.id + '">' + asset.name + '</option>';
                });

                $('#asset_id').html(options);
            }
        });
    }

    <?php if(Auth::user()->type == 'client'): ?>
        $(document).ready(function() {
            loadAssets("<?php echo e(Auth::user()->id); ?>");
        });
    <?php endif; ?>
</script>
<?php /**PATH /home/itechleadz-solutions/Pictures/FSM/main_file/resources/views/wo_request/create.blade.php ENDPATH**/ ?>
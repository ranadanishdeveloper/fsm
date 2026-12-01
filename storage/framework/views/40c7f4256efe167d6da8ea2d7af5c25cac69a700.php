<?php echo e(Form::open(['url' => 'client', 'method' => 'post'])); ?>

<div class="modal-body">
    <div class="row">
        <div class="form-group col-md-6">
            <?php echo e(Form::label('name', __('Name'), ['class' => 'form-label'])); ?> <span class="text-danger">*</span>
            <?php echo e(Form::text('name', null, ['class' => 'form-control', 'placeholder' => __('Enter Name'), 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('email', __('Email'), ['class' => 'form-label'])); ?> <span class="text-danger">*</span>
            <?php echo e(Form::text('email', null, ['class' => 'form-control', 'placeholder' => __('Enter email'), 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('phone_number', __('Phone Number'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::text('phone_number', null, ['class' => 'form-control', 'placeholder' => __('Enter phone number'), 'required' => 'required'])); ?>

            <small class="form-text text-muted">
                <?php echo e(__('Please enter the number with country code. e.g., +91XXXXXXXXXX')); ?>

            </small>
        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('password', __('Password'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::password('password', ['class' => 'form-control', 'placeholder' => __('Enter password'), 'required' => 'required', 'minlength' => '6'])); ?>


        </div>

        <div class="form-group col-md-12">
            <?php echo e(Form::label('company', __('Company'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::text('company', null, ['class' => 'form-control', 'placeholder' => __('Enter company')])); ?>

        </div>
    </div>
    <div class=" col-md-12 mb-20">
        <h5> <?php echo e(__('Service Address')); ?></h5>
    </div>
    <div class="row">
        <div class="form-group col-md-6">
            <?php echo e(Form::label('service_city', __('City'), ['class' => 'form-label'])); ?> <span class="text-danger">*</span>
            <?php echo e(Form::text('service_city', null, ['class' => 'form-control', 'placeholder' => __('Enter service city'), 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('service_state', __('State'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::text('service_state', null, ['class' => 'form-control', 'placeholder' => __('Enter service state'), 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('service_country', __('Country'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::text('service_country', null, ['class' => 'form-control', 'placeholder' => __('Enter service country'), 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('service_zip_code', __('Zip Code'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::text('service_zip_code', null, ['class' => 'form-control', 'placeholder' => __('Enter service zip code'), 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-12">
            <?php echo e(Form::label('service_address', __('Address'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::textarea('service_address', null, ['class' => 'form-control', 'rows' => 2, 'placeholder' => __('Enter service address'), 'required' => 'required'])); ?>

        </div>
    </div>
    <div class=" col-md-12 mb-20">
        <div class="form-group">
            <div class="form-check custom-chek">
                <input class="form-check-input" type="checkbox" value="billing_info" id="billing_info"
                    name="billing_info">
                <label class="form-check-label" for="billing_info">
                    <h5> <?php echo e(__('Billing Address')); ?></h5>
                </label>
            </div>
        </div>
    </div>
    <div class="row billing_info d-none">
        <div class="form-group col-md-6">
            <?php echo e(Form::label('billing_city', __('City'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::text('billing_city', null, ['class' => 'form-control', 'placeholder' => __('Enter billing city')])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('billing_state', __('State'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::text('billing_state', null, ['class' => 'form-control', 'placeholder' => __('Enter billing state')])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('billing_country', __('Country'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::text('billing_country', null, ['class' => 'form-control', 'placeholder' => __('Enter billing country')])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('billing_zip_code', __('Zip Code'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::text('billing_zip_code', null, ['class' => 'form-control', 'placeholder' => __('Enter billing zip code')])); ?>

        </div>
        <div class="form-group col-md-12">
            <?php echo e(Form::label('billing_address', __('Address'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::textarea('billing_address', null, ['class' => 'form-control', 'rows' => 2, 'placeholder' => __('Enter billing address')])); ?>

        </div>
    </div>
</div>
<div class="modal-footer">
    <?php echo e(Form::submit(__('Create'), ['class' => 'btn btn-secondary ml-10'])); ?>

</div>
<?php echo e(Form::close()); ?>

<script>
    $('#billing_info').on('click', function() {
        if ($(this).is(":checked")) {
            $('.billing_info').removeClass('d-none');
        } else {
            $('.billing_info').addClass('d-none');
        }

    });
</script>
<?php /**PATH /home/itechleadz-solutions/Pictures/FSM/main_file/resources/views/client/create.blade.php ENDPATH**/ ?>
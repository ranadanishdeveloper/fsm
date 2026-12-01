{{ Form::open(['url' => 'employee', 'method' => 'post']) }}
<div class="modal-body">
    <div class="row">
        <div class="form-group col-md-6">
            {{ Form::label('name', __('Name'), ['class' => 'form-label']) }} <span class="text-danger">*</span>
            {{ Form::text('name', null, ['class' => 'form-control', 'placeholder' => __('Enter Name'), 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('email', __('Email'), ['class' => 'form-label']) }} <span class="text-danger">*</span>
            {{ Form::text('email', null, ['class' => 'form-control', 'placeholder' => __('Enter email'), 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('phone_number', __('Phone Number'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {{ Form::text('phone_number', null, ['class' => 'form-control', 'placeholder' => __('Enter phone number'), 'required' => 'required']) }}
            <small class="form-text text-muted">
                                    {{ __('Please enter the number with country code. e.g., +91XXXXXXXXXX') }}
                                </small>
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('password', __('Password'), ['class' => 'form-label']) }}
            {{ Form::password('password', ['class' => 'form-control', 'placeholder' => __('Enter password'), 'required' => 'required', 'minlength' => '6']) }}

        </div>

    </div>
    <div class=" col-md-12 mb-20">
        <h5> {{ __('Address') }}</h5>
    </div>
    <div class="row">
        <div class="form-group col-md-6">
            {{ Form::label('city', __('City'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {{ Form::text('city', null, ['class' => 'form-control', 'placeholder' => __('Enter city'), 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('state', __('State'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {{ Form::text('state', null, ['class' => 'form-control', 'placeholder' => __('Enter state'), 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('country', __('Country'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {{ Form::text('country', null, ['class' => 'form-control', 'placeholder' => __('Enter country'), 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('zip_code', __('Zip Code'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {{ Form::text('zip_code', null, ['class' => 'form-control', 'placeholder' => __('Enter zip code'), 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('address', __('Address'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {{ Form::textarea('address', null, ['class' => 'form-control', 'rows' => 2, 'placeholder' => __('Enter address'), 'required' => 'required']) }}
        </div>
    </div>

</div>
<div class="modal-footer">
    {{ Form::submit(__('Create'), ['class' => 'btn btn-secondary ml-10']) }}
</div>
{{ Form::close() }}


{{ Form::open(['url' => 'asset', 'method' => 'post']) }}
<div class="modal-body">
    @php
        $subscriptionData = currentSubscription();
    @endphp
    @if (settings()['openai_module'] == 'on' &&
            (Auth::user()->type === 'super admin' ||
                ($subscriptionData['pricing_feature_settings'] === 'off' ||
                    $subscriptionData['subscription']->enabled_openai == 1)))
        <div class="text-end">
            <a href="javascript:void(0)" class="btn btn-primary mb-2 aiModal" data-size="lg"
                data-url="{{ route('generate.template', ['asset']) }}" data-title="{{ __('AI Content Generator') }}">
                <span>{{ __('AI Content Generator') }}</span>
            </a>
        </div>
    @endif
    <div class="row">
        <div class="form-group col-md-6">
            {{ Form::label('name', __('Asset Name'), ['class' => 'form-label']) }} <span class="text-danger">*</span>
            {{ Form::text('name', null, ['class' => 'form-control', 'placeholder' => __('Enter name'), 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('asset_number', __('Asset Number'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {{ Form::text('asset_number', null, ['class' => 'form-control', 'placeholder' => __('Enter asset number'), 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('client_id', __('Client Name'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {!! Form::select('client_id', $client, null, ['class' => 'form-control hidesearch', 'required' => 'required']) !!}
        </div>

        <div class="form-group col-md-6">
            {{ Form::label('giai', __('GIAI'), ['class' => 'form-label']) }}
            {{ Form::text('giai', null, ['class' => 'form-control', 'placeholder' => __('Enter giai')]) }}
        </div>

        <div class="form-group col-md-6">
            {{ Form::label('order_date', __('Order Date'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {{ Form::date('order_date', null, ['class' => 'form-control', 'placeholder' => __('Enter order date'), 'required' => 'required']) }}
        </div>

        <div class="form-group col-md-6">
            {{ Form::label('purchase_date', __('Purchase Date'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {{ Form::date('purchase_date', null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>

        <div class="form-group col-md-6">
            {{ Form::label('installation_date', __('Installation Date'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {{ Form::date('installation_date', null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('warranty_expiration', __('Warranty Expiration'), ['class' => 'form-label']) }}
            {{ Form::date('warranty_expiration', null, ['class' => 'form-control']) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('warranty_notes', __('Warranty Notes'), ['class' => 'form-label']) }}
            {{ Form::textarea('warranty_notes', null, ['class' => 'form-control', 'rows' => 1]) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('assign', __('Assign Employee'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {!! Form::select('assign', $users, null, ['class' => 'form-control hidesearch']) !!}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('description', __('Description'), ['class' => 'form-label']) }}
            {{ Form::textarea('description', null, ['class' => 'form-control', 'rows' => 2]) }}
        </div>
    </div>
</div>
<div class="modal-footer">
    {{ Form::submit(__('Create'), ['class' => 'btn btn-secondary ml-10']) }}
</div>
{{ Form::close() }}

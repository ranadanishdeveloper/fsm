{{ Form::open(['url' => 'wo-request', 'method' => 'post']) }}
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
                data-url="{{ route('generate.template', ['request']) }}" data-title="{{ __('AI Content Generator') }}">
                <span>{{ __('AI Content Generator') }}</span>
            </a>
        </div>
    @endif
    <div class="row">
        <div class="form-group col-md-12">
            {{ Form::label('request_detail', __('Request Detail'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {{ Form::textarea('request_detail', null, ['class' => 'form-control', 'rows' => 1, 'required' => 'required']) }}
        </div>
        @if (\Auth::user()->type != 'client')
            <div class="form-group col-md-6">
                {{ Form::label('client', __('Client'), ['class' => 'form-label']) }}
                <span class="text-danger">*</span>

                {!! Form::select('client', $clients, null, [
                    'class' => 'form-control hidesearch',
                    'required' => 'required',
                    'id' => 'client_id',
                ]) !!}
            </div>
        @else
            {!! Form::hidden('client', \Auth::user()->id) !!}
            {!! Form::hidden('status', 'pending') !!}
        @endif

        <div class="form-group col-md-6">
            {{ Form::label('asset', __('Asset'), ['class' => 'form-label']) }}
            <span class="text-danger">*</span>

            <select name="asset" id="asset_id" class="form-control select2" required>
                <option value="">{{ __('Select Asset') }}</option>
            </select>
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('due_date', __('Due Date'), ['class' => 'form-label']) }} <span class="text-danger">*</span>
            {{ Form::date('due_date', null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('priority', __('Priority'), ['class' => 'form-label']) }} <span class="text-danger">*</span>
            {!! Form::select('priority', $priority, null, ['class' => 'form-control hidesearch', 'required' => 'required']) !!}
        </div>
        @if (\Auth::user()->type != 'client')
            <div class="form-group col-md-6">
                {{ Form::label('status', __('Status'), ['class' => 'form-label']) }} <span class="text-danger">*</span>
                {!! Form::select('status', $status, null, ['class' => 'form-control hidesearch', 'required' => 'required']) !!}
            </div>
            <div class="form-group col-md-6">
                {{ Form::label('assign', __('Assign Employee'), ['class' => 'form-label']) }} <span
                    class="text-danger">*</span>
                {!! Form::select('assign', $users, null, ['class' => 'form-control hidesearch']) !!}
            </div>
        @endif
        <div class="form-group {{ \Auth::user()->type != 'client' ? 'col-md-12' : 'col-md-6' }} ">
            {{ Form::label('notes', __('Notes'), ['class' => 'form-label']) }}
            {{ Form::textarea('notes', null, ['class' => 'form-control', 'rows' => 2]) }}
        </div>
        <hr>
        <div class="form-group col-md-6">
            {{ Form::label('preferred_date', __('Preferred Date'), ['class' => 'form-label']) }}
            {{ Form::date('preferred_date', null, ['class' => 'form-control']) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('preferred_time', __('Preferred Time'), ['class' => 'form-label']) }}
            {!! Form::select('preferred_time', $time, null, ['class' => 'form-control hidesearch']) !!}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('preferred_note', __('Preference Note'), ['class' => 'form-label']) }}
            {{ Form::textarea('preferred_note', null, ['class' => 'form-control', 'rows' => 1]) }}
        </div>
    </div>
</div>
<div class="modal-footer">
    {{ Form::submit(__('Create'), ['class' => 'btn btn-secondary ml-10']) }}
</div>
{{ Form::close() }}
<script>
    $(document).on('change', '#client_id', function() {
        loadAssets($(this).val());
    });

    function loadAssets(client_id) {
        $.ajax({
            url: "{{ url('get-client-assets') }}/" + client_id,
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

    @if (Auth::user()->type == 'client')
        $(document).ready(function() {
            loadAssets("{{ Auth::user()->id }}");
        });
    @endif
</script>

{{ Form::open(['route' => ['clock.in', encrypt(1)], 'method' => 'post']) }}
<div class="modal-body">
    <div class="row">
        <div class="form-group col-md-12">
            {{ Form::label('workorder_id', __('Work Order'), ['class' => 'form-label']) }}
            {{ Form::select('workorder_id', $workOrder, null, ['class' => 'form-control hidesearch wo']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('description', __('Description'), ['class' => 'form-label']) }}
            <span class="text-danger">*</span>
            {{ Form::textarea('description', null, ['class' => 'form-control dis', 'rows' => '2', 'required' => 'required']) }}
        </div>
    </div>
</div>
<div class="modal-footer">
    {{ Form::submit(__('Clock In'), ['class' => 'btn btn-secondary ml-10']) }}
</div>
{{ Form::close() }}


<script>
    $(document).on('change', '.wo', function() {
        let wo = $(this).val();
        let text = $(this).find("option:selected").text();

        if (wo != '') {
            $('.dis').text(text);
            $('.dis').val(text);

        } else {
            $('.dis').val('');
            $('.dis').text('');
        }

    });
</script>

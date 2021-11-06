@extends('web.layouts.app')

@section('title', "Attributes")

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('web::attribute-groups.index')}}">Attribute Groups</a>>
                    </li>
                    <li class="breadcrumb-item">Attributes</li>
                </ol>
                <h1 class="h2">{{$attributeGroup->name}} - Attributes</h1>
            </div>
            @can('create-attribute-group')
                <div class="mb-2">
                    <button class="btn btn-primary btn--icon-text" data-toggle="modal" data-target="#attributeModal">
                        <i class="zmdi zmdi-collection-plus"></i> Add Attribute
                    </button>
                </div>
            @endcan
        </div>
    </header>
    @include('web.store.attribute-group.attribute.form')
    @include('web.grid')
@endsection
@push('scripts')
    <script>
        let attributeForm = $('#attributeModal');
        $(document).on('click', '.update-attribute', function (e) {
            let data = $(this).data('values');
            $('.form-attribute').attr('action', '{{route('web::attributes.update')}}');
            attributeForm.find('#attributeModalLabel').html('Update Attribute');
            attributeForm.find('.modal-body #attribute_id').val(data.id);
            attributeForm.find('.modal-body #name').val(data.name);
            attributeForm.find('.modal-body  #type').val(data.type);
            attributeForm.find('.modal-body  #input_type').val(data.input_type);
            attributeForm.find('.modal-body #default_value').val(data.default_value);
            attributeForm.find('.modal-body #position').val(data.position);
            attributeForm.find('.modal-body #default_value').val(data.default_value);
            if (data.is_required == 1) {
                attributeForm.find('.modal-body #is_required').attr('checked', 'checked');
            } else {
                attributeForm.find('.modal-body #is_required').removeAttr('checked');
            }

            if (data.status == 1) {
                attributeForm.find('.modal-body #status').attr('checked', 'checked');
            } else {
                attributeForm.find('.modal-body #status').removeAttr('checked');
            }
            attributeForm.modal('show');
        });
        attributeForm.on('hide.bs.modal', function (e) {
            $('.form-attribute').attr('action', '{{route('web::attributes.store')}}');
            attributeForm.find('#attributeModalLabel').html('Add Attribute');
            attributeForm.find('.modal-body #attribute_id').val('');
            attributeForm.find('.modal-body #name').val('');
            attributeForm.find('.modal-body  #type').val('');
            attributeForm.find('.modal-body  #input_type').val('');
            attributeForm.find('.modal-body #default_value').val('');
            attributeForm.find('.modal-body #position').val('');
            attributeForm.find('.modal-body #default_value').val('');
            attributeForm.find('.modal-body #is_required').removeAttr('checked');
            attributeForm.find('.modal-body #status').attr('checked', 'checked');

        });
    </script>
@endpush

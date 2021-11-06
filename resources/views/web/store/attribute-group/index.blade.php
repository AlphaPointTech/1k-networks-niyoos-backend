@extends('web.layouts.app')

@section('title', "Attribute Groups")

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">Attribute Groups</li>
                </ol>
                <h1 class="h2">Attribute Groups</h1>
            </div>
            @can('create-attribute-group')
                <div class="mb-2">
                    <button class="btn btn-primary btn--icon-text" data-toggle="modal"
                            data-target="#attributeGroupModal"><i class="zmdi zmdi-collection-plus"></i> Add Attribute
                        Group
                    </button>
                </div>
            @endcan
        </div>
    </header>

    @include('web.grid')
    @include('web.store.attribute-group.modal-form')
@endsection
@push('scripts')
    <script>
        let modal = $('#attributeGroupModal');
        $(document).on('click', '.update-attribute-group', function (e) {
            let data = $(this).data('values');
            let updateUrl = $(this).data('url');
            modal.find('#attribute_group_id').attr('action', updateUrl);
            modal.find('#attributeGroupModalLongTitle').html('Update Attribute Group');
            modal.find('.modal-body #attribute_group_id').val(data.id);
            modal.find('.modal-body #name').val(data.name);
            modal.find('.modal-body #position').val(data.position);
            modal.find('.modal-body #description').html(data.description);
            modal.modal('show');
        });

        modal.on('hide.bs.modal', function (e){
            let storeUrl = `{{route('web::attribute-groups.store')}}`;
            modal.find('#attribute_group_id').attr('action', storeUrl);
            modal.find('#attributeGroupModalLongTitle').html('Add Attribute Group');
            modal.find('.modal-body #attribute_group_id').val('');
            modal.find('.modal-body #name').val('');
            modal.find('.modal-body #position').val('');
            modal.find('.modal-body #description').html('');
        });

    </script>
@endpush

@extends('web.layouts.app')

@if(empty($role))
    @section('title', 'Create Role')
@else
    @section('title', 'Update Role')
@endif
@section('content')

    <div class="content__inner">
        <form class="form" method="post" action="{{empty($role) ? route('web::roles.store') : route('web::roles.update')}}" data-destination="{{empty($role) ? route('web::roles.edit','#id#') : ""}}" autocomplete="off">
            @if(isset($role))
                <input type="hidden" value="{{$role->id}}" name="id" />
            @endif
            <header class="content__title">
                <div class="d-flex justify-content-between align-items-end">
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{route('web::roles.index')}}">Roles</a></li>
                            @if(empty($role))
                                <li class="breadcrumb-item active">Create</li>
                            @else
                                <li class="breadcrumb-item active">{{$role->id}}</li>
                            @endif
                        </ol>
                        <h1 class="h2">{{empty($role) ? "Create Role"  : $role->name}} </h1>
                    </div>
                    <div class="mb-2">
                        <button type="submit" class="btn btn-primary btn--icon-text btn-p-xtra"><i class="zmdi zmdi-floppy"></i>Save</button>
                    </div>
                </div>
            </header>

            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i> Primary Information</h4>
                    <div class="form-row" autocomplete="off">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" class="form-control" name="name" placeholder="Enter Role Name" value="{{isset($role) ? $role->name: ""}}">
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        @if(isset($role))
                            <div class="col-md-12 row">
                                <div class="col-md-2 mb-3">
                                    <h2 class="h5 bold">Permissions</h2>
                                    <ul class="nav nav-pills flex-column" role="tablist">
                                        <?php $groupedPermissions =  $permissions->groupby('type'); ?>
                                        @foreach ($groupedPermissions as $type => $permissions)
                                            <li class="nav-item">
                                                <a class="nav-link permission-type" data-toggle="tab" data-permission="#{{$type}}" role="tab" aria-controls="{{$type}}" aria-selected="false">{{$type}}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="col-md-10">
                                    <div class="tab-content">
                                        @foreach ($groupedPermissions as $type => $permissions)
                                            <div class="card d-none permissions" id="{{$type}}">
                                                <h2 class="h5 bold capitalize">{{$type}} Permissions</h2>
                                                <hr class="hr hr-light margin-t-20" />
                                                <div class="mb-2">
                                                    <button type="button" class="btn-select-all btn btn-outline-primary btn--icon-text btn-p-xtra"><i class="zmdi zmdi-check-all"></i>Select all</button>
                                                </div>
                                            @foreach($permissions as $permission)
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">
                                                                @if($role->permissions->where('id',$permission->id)->isNotEmpty())
                                                                    <input name="permissions[]" value="{{$permission->id}}" type="checkbox" checked>
                                                                @else
                                                                    <input name="permissions[]" value="{{$permission->id}}" type="checkbox">
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <span class="form-control">{{$permission->label}}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        $('.permission-type').on('click', function(){
            $('.permission-type').removeClass('bold');
            $(this).addClass('bold');
            var target = $(this).data('permission');
            $('.permissions').addClass('d-none');
            $(target).removeClass('d-none');
        })
        $('.permission-type').first().trigger('click');
        $('.btn-select-all').click(function (){
            $('input[name^="permissions"]:visible').prop('checked', true);
        })
    </script>
@endpush


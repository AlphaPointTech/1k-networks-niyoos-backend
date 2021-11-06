@extends('web.layouts.app')

@section('content')
<div class="content__inner">
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('web::users.index')}}">Users</a></li>
                    @if(empty($user))
                    <li class="breadcrumb-item active">Create</li>
                    @else
                    <li class="breadcrumb-item active">{{$user->id}}</li>
                    @endif
                </ol>
                <h1 class="h2">{{empty($user) ? "Create User"  : $user->name}} </h1>
            </div>
            <div class="mb-2">
                <button type="submit" class="btn btn-primary btn--icon-text btn-p-xtra" data-action=".form-user"><i class="zmdi zmdi-floppy"></i>Save</button>
            </div>
        </div>
    </header>

    <div>
        <form class="form form-user" method="post" action="{{empty($user) ? route('web::users.store') : route('web::users.update')}}" autocomplete="off" data-destination="{{empty($user) ? route('web::users.edit','#id#') : ""}}">
            @if(isset($user))
            <input type="hidden" value="{{$user->id}}" name="id" />
            @endif
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i> Account Information</h4>
                    <div class="form-row" autocomplete="off">
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" value="{{!empty($user) ? $user->name : ""}}" />
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label class="label">Email</label>
                                <input type="text" name="email" class="form-control" value="{{!empty($user) ? $user->email : ""}}" />
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label>Role</label>
                                <div class="select">
                                    <select class="form-control" name="roles[]">
                                        <option>--Select--</option>
                                        @foreach($roles as $role)
                                        <option value="{{$role->id}}" {{isset($user) && $user->roles->contains('id', $role->id) ? "selected" : ""}}>{{$role->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label>Status</label>
                                <div class="select">
                                    <select class="form-control" name="status">
                                        <option value="1" {{isset($user) && $user->status == "1" ? "selected" : ""}}>Active</option>
                                        <option value="0" {{isset($user) && $user->status == "0" ? "selected" : ""}}>Inactive</option>
                                    </select>
                                </div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label class="label">{{empty($user) ? "Password" : "New Password"}}</label>
                                <input type="password" name="password" class="form-control"/>
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-2">
                <div class="card-body">
                    <h4 class="card-title">
                        Assign Stores
                        <button class="btn btn-primary ml-3" id="checkAllToggle" type="button">Select all stores</button>
                    </h4>
                    <hr>
                    <div class="form-row" autocomplete="off">
                        @foreach($stores as $store)
                            <div class="col-12">
                                <div class="form-group">
                                    <div class="checkbox stores">
                                        <input type="checkbox" id="{{$store->id}}" value="{{$store->id}}" name="stores[]"  {{isset($user) && $user->stores->contains('id', $store->id) ? "checked" : ""}}>
                                        <label class="checkbox__label" for="{{$store->id}}">{{$store->name}}, {{$store->city}}</label>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </form>
    </div>


</div>
@endsection

@push('scripts')
<script>
    let toggleState = 'unchecked';
    $(function(){
        $("#checkAllToggle").click(function(){
            toggleState === 'unchecked' ? toggleState = 'checked' : toggleState = 'unchecked';
            if(toggleState === 'checked')
            {
                $("#checkAllToggle").html('Uncheck all stores');
                $(".stores input[type='checkbox']").prop('checked', true);
            }
            else
            {
                $("#checkAllToggle").html('Check all stores');
                $(".stores input[type='checkbox']").prop('checked', false);
            }
        });
    })
</script>
@endpush

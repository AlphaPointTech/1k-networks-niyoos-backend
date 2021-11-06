@extends('web.layouts.app')

@section('content')
<div class="content__inner">
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('web::pos-users.index')}}">Users</a></li>
                    @if(empty($posUser))
                    <li class="breadcrumb-item active">Create</li>
                    @else
                    <li class="breadcrumb-item active">{{$posUser->id}}</li>
                    @endif
                </ol>
                <h1 class="h2">{{empty($posUser) ? "Create PoS User"  : $posUser->name}} </h1>
            </div>
            <div class="mb-2">
                <button type="submit" class="btn btn-primary btn--icon-text btn-p-xtra" data-action=".form-user"><i class="zmdi zmdi-floppy"></i>Save</button>
            </div>
        </div>
    </header>

    <div>
        <form class="form form-user" method="post" action="{{empty($posUser) ? route('web::pos-users.store') : route('web::pos-users.update')}}" autocomplete="off" data-destination="{{empty($posUser) ? route('web::pos-users.edit','#id#') : ""}}">
            @if(isset($posUser))
            <input type="hidden" value="{{$posUser->id}}" name="id" />
            @endif
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i> Account Information</h4>
                    <div class="form-row" autocomplete="off">
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" value="{{!empty($posUser) ? $posUser->name : ""}}" />
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label class="label">Email</label>
                                <input type="text" name="email" class="form-control" value="{{!empty($posUser) ? $posUser->email : ""}}" />
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label class="label">Mobile</label>
                                <input type="text" name="mobile" class="form-control" value="{{!empty($posUser) ? $posUser->mobile : ""}}" />
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label>Status</label>
                                <div class="select">
                                    <select class="form-control select2" name="status">
                                        <option value="1" {{isset($posUser) && $posUser->status == "1" ? "selected" : ""}}>Active</option>
                                        <option value="0" {{isset($posUser) && $posUser->status == "0" ? "selected" : ""}}>Inactive</option>
                                    </select>
                                </div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-2">
                <div class="card-body">
                    <h4 class="card-title">
                        Assign Store
                    </h4>
                    <hr>
                    <div class="form-row" autocomplete="off">
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label for="name" class="col-form-label">Store:</label>
                                <select class="form-control form-control-sm store-search" id="store_id" name="store_id" value="{{!empty($posUser) ? $posUser->store_id : ''}}">
                                    <!-- <option default disabled>Select store</option> -->
                                    @if (!empty($posUser->store))
                                        <option value="{{ $posUser->store->id }}" selected>{{ $posUser->store->name }}</option>
                                    @endif
                                </select>
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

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

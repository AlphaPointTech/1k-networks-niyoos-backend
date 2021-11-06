@extends('web.layouts.app')

@section('content')
<div class="content__inner">
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('web::agents.index')}}">Agents</a></li>
                    @if(empty($agent))
                    <li class="breadcrumb-item active">Create</li>
                    @else
                    <li class="breadcrumb-item active">{{$agent->id}}</li>
                    @endif
                </ol>
                <h1 class="h2">{{empty($agent) ? "Create Agent"  : $agent->name}} </h1>
            </div>
            <div class="mb-2">
                @if(isset($agent))
                    <form style="display: inline" method="post" action="{{route('web::agents.delete')}}">
                        @csrf
                        @if(isset($agent))
                            <input type="hidden" value="{{$agent->id}}" name="id" />
                        @endif
                    <button type="submit" class="btn btn-danger btn--icon-text btn-p-xtra"><i class="zmdi zmdi-block"></i>Remove</button>
                    </form>
                @endif
                <button type="submit" class="btn btn-primary btn--icon-text btn-p-xtra" data-action=".form-user"><i class="zmdi zmdi-floppy"></i>Save</button>
            </div>
        </div>
    </header>

    <div>
        <form class="form form-user" method="post" action="{{empty($agent) ? route('web::agents.store') : route('web::agents.update')}}" autocomplete="off" data-destination="{{empty($agent) ? route('web::agents.edit','#id#') : ""}}">
            @if(isset($agent))
            <input type="hidden" value="{{$agent->id}}" name="id" />
            @endif
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i> Account Information</h4>
                    <div class="form-row" autocomplete="off">
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" value="{{!empty($agent) ? $agent->name : ""}}" />
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label class="label">Email</label>
                                <input type="text" name="email" class="form-control" value="{{!empty($agent) ? $agent->email : ""}}" />
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label class="label">Mobile</label>
                                <input type="text" name="mobile" class="form-control" value="{{!empty($agent) ? $agent->mobile : ""}}" />
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label>Type</label>
                                <div class="select select2">
                                    <select class="form-control" name="type">
                                        @foreach($types as $type => $type_name)
                                            <option value="{{$type}}" {{isset($agent) && $agent->type == $type ? "selected" : ""}}>{{$type_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label>Status</label>
                                <div class="select select2">2
                                    <select class="form-control" name="status">
                                        <option value="1" {{isset($agent) && $agent->status == "1" ? "selected" : ""}}>Active</option>
                                        <option value="0" {{isset($agent) && $agent->status == "0" ? "selected" : ""}}>Inactive</option>
                                    </select>
                                </div>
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

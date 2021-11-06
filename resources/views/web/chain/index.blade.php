@extends('web.layouts.app')

@section('title', 'Chains')

@section('content')
<div class="content__inner">
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">{{$chain->company_name}}</li>
                </ol>
                <h1 class="h2">Chain Profile</h1>
            </div>
            @can('create-chain')
                <div class="mb-2">
                    <button type="submit" class="btn btn-primary btn--icon-text btn-p-xtra" data-action=".form-chain"><i class="zmdi zmdi-floppy"></i>Save</button>
                </div>
            @endcan
        </div>
    </header>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i> Primary Information</h4>
            <form class="form form-chain" method="post" action="{{route('web::chains.update')}}" autocomplete="off">
                <div class="form-row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Company Name</label>
                            <input type="text" class="form-control" name="company_name" value="{{$chain->company_name}}">
                            <div class="invalid-feedback"></div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Address</label>
                            <input type="text" class="form-control" name="address" value="{{$chain->address}}">
                            <div class="invalid-feedback"></div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>City</label>
                            <input type="text" class="form-control" name="city" value="{{$chain->city}}">
                            <div class="invalid-feedback"></div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>Pin Code</label>
                            <input type="text" class="form-control" name="pincode" value="{{$chain->pincode}}">
                            <div class="invalid-feedback"></div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>State</label>
                            <input type="text" class="form-control" name="state" value="{{$chain->state}}">
                            <div class="invalid-feedback"></div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>Country</label>
                            <div class="select">
                                <select class="form-control" name="country_id" disabled>
                                    <option value="101" selected>India</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>TIN</label>
                            <input type="text" class="form-control" name="tin" value="{{$chain->tin}}">
                            <div class="invalid-feedback"></div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>CIN</label>
                            <input type="text" class="form-control" name="cin" value="{{$chain->cin}}">
                            <div class="invalid-feedback"></div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>GSTIN</label>
                            <input type="text" class="form-control" name="gstin" value="{{$chain->gstin}}">
                            <div class="invalid-feedback"></div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                </div>
        </div>
    </div>
</div>
</div>
@endsection

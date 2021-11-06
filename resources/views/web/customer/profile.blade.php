@extends('web.layouts.app')

@section('title', 'Customers')

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('web::customers.index')}}">Customers</a></li>
                    <li class="breadcrumb-item">Profile</li>
                </ol>
                <h1 class="h2">{{$customer->name}}</h1>
            </div>
            <div class="mb-2">
                <form class="form" method="post" action="{{route('web::customers.profile.status', ['id'=>$customer->id])}}">
                    @if ($customer->status == "1")
                        <input type="hidden" name="status" value="0" />
                        <button type="submit" class="btn btn-danger btn--icon-text"><i class="zmdi zmdi-block"></i>Make Profile Inactive</button>
                    @else
                        <input type="hidden" name="status" value="1" />
                        <button type="submit" class="btn btn-success btn--icon-text"><i class="zmdi zmdi-block"></i>Make Profile Active</button>
                    @endif
                </form>
            </div>
        </div>
    </header>

    <div>
        <form class="form" action="{{route('web::customers.profile.update', ['id' => $customer->id])}}" method="post" autocomplete="off" enctype="multipart/form-data">
            <div class="card">
                <div class="card-body">
                    <div>
                        <button type="submit" class="btn btn-primary btn--icon-text btn-sm float-right">Update Profile</button>
                        <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i> Account Information</h4>
                    </div>

                    <div class="row mt-5" autocomplete="off">
                        <div class="col-12 col-sm-3">
                            <div class="form-group">
                                <label>First Name</label>
                                <input type="text" name="first_name" class="form-control" value="{{!empty($customer) ? $customer->first_name : ""}}" />
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-sm-3">
                            <div class="form-group">
                                <label>Last Name</label>
                                <input type="text" name="last_name" class="form-control" value="{{!empty($customer) ? $customer->last_name : ""}}" />
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-sm-3">
                            <div class="form-group">
                                <label class="label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{!empty($customer) ? $customer->email : ""}}" />
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-sm-3">
                            <div class="form-group">
                                <label class="label">Mobile</label>
                                <input type="text" name="mobile" class="form-control" value="{{!empty($customer) ? $customer->mobile : ""}}" />
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="row">
                                <div class="col-auto">
                                    <img src="{{\App\Helpers\Image::getSrc($customer, 100)}}" class="avatar-img" />
                                </div>
                                <div class="col-auto">
                                    <div class="form-group">
                                        <label class="label">Change Profile Picture</label>
                                        <input type="file" name="image" class="form-control" />
                                        <div class="invalid-feedback"></div>
                                        <i class="form-group__bar"></i>
                                    </div>       
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        @include ('web.customer._points_card', [
            'customer' => $customer
        ])

        @include ('web.customer._orders_card', [
            'customer' => $customer
        ])
    </div>
@endsection

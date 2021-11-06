@extends('web.layouts.app')

@if(empty($store))
    @section('title', 'Create Store')
@else
    @section('title', 'Edit Store')
@endif


@section('content')
    <div class="content__inner">
        <header class="content__title">
            <div class="d-flex justify-content-between align-items-end">
                <div>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('web::stores.index')}}">Stores</a></li>
                        @if(empty($store))
                            <li class="breadcrumb-item active">Create</li>
                        @else
                            <li class="breadcrumb-item active">{{$store->id}}</li>
                        @endif
                    </ol>
                    <h1 class="h2">{{!empty($store) ? $store->name : "Create Store"}}</h1>
                </div>
                <div class="mb-2">
                    @if(isset($store))

                        @if(empty($store->payment_qr))
                            <button type="submit" class="btn btn-primary btn--icon-text btn-p-xtra qr_code"><i
                                    class="zmdi zmdi-floppy"></i>Get Payment QR
                            </button>
                        @else
                            <a target="_blank" class="btn btn-sm btn-primary"
                               href="{{route('web::stores.paymentQRCode',['id' => $store->id])}}"><i class="fa fa-print"
                                                                                                     aria-hidden="true"></i>
                                Print QR</a>
                            <!-- <button type="submit" class="btn btn-primary btn--icon-text btn-p-xtra qr_code"><i class="zmdi zmdi-floppy"></i>Get Payment QR</button> -->
                        @endif
                    @endif
                </div>
            </div>
        </header>
        <form class="form form-store" method="post"
              action="{{empty($store) ? route('web::stores.store') : route('web::stores.update')}}"
              data-destination="{{empty($store) ? route('web::stores.edit','#id#') : ""}}" autocomplete="off">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i> Primary Information</h4>
                    @csrf
                    @if(isset($store))
                        <input class="store_id" type="hidden" value="{{$store->id}}" name="id"/>
                    @endif
                    <div class="form-row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" class="form-control" name="name"
                                       value="{{!empty($store) ? $store->name : ""}}">
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label>Address</label>
                                <input type="text" class="form-control" name="address"
                                       value="{{!empty($store) ? $store->address : ""}}">
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label>Branding (required)</label>
                                <input type="number" class="form-control" name="branding"
                                       value="{{!empty($store) ? $store->branding : ""}}">
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label>City</label>
                                <input type="text" class="form-control" name="city"
                                       value="{{!empty($store) ? $store->city : ""}}">
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label>Pin Code</label>
                                <input type="text" class="form-control" name="pincode"
                                       value="{{!empty($store) ? $store->pincode : ""}}">
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label>State</label>
                                <input type="text" class="form-control" name="state"
                                       value="{{!empty($store) ? $store->state : ""}}">
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label>GSTIN</label>
                                <input type="text" class="form-control" name="gstin"
                                       value="{{!empty($store) ? $store->gstin : ""}}">
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label>TIN</label>
                                <input type="text" class="form-control" name="tin"
                                       value="{{!empty($store) ? $store->tin : ""}}">
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label>CIN</label>
                                <input type="text" class="form-control" name="cin"
                                       value="{{!empty($store) ? $store->cin : ""}}">
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="text" class="form-control" name="email"
                                       value="{{!empty($store) ? $store->email : ""}}">
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label>Mobile</label>
                                <input type="text" class="form-control" name="mobile"
                                       value="{{!empty($store) ? $store->mobile : ""}}">
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label>Latitude (required)</label>
                                <input type="text" class="form-control" name="latitude"
                                       value="{{!empty($store) ? $store->latitude : ""}}" required>
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label>Longitude (required)</label>
                                <input type="text" class="form-control" name="longitude"
                                       value="{{!empty($store) ? $store->longitude : ""}}" required>
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label>Status</label>
                                <div class="select">
                                    <select class="form-control" name="status">
                                        <option disabled default selected>Select store status</option>
                                        <option value="1" {{isset($store) && $store->status == "1" ? "selected" : ""}}>
                                            Active
                                        </option>
                                        <option value="0" {{isset($store) && $store->status == "0" ? "selected" : ""}}>
                                            Inactive
                                        </option>
                                    </select>
                                </div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label>Delivery Limit</label>
                                <input type="text" class="form-control" name="delivery_limit"
                                       value="{{isset($store) && !empty($store->storeParam) ? $store->storeParam->delivery_limit : ""}}">
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label>Is enabled on App?</label>
                                <div class="select">
                                    <select class="form-control" name="app_enabled">
                                        <option
                                            value="1" {{isset($store) && !empty($store->storeParam) && $store->storeParam->app_enabled == "1" ? "selected" : ""}}>
                                            Yes
                                        </option>
                                        <option
                                            value="0" {{isset($store) && !empty($store->storeParam) && $store->storeParam->app_enabled == "0" ? "selected" : ""}}>
                                            NO
                                        </option>
                                    </select>
                                </div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label>Delivery Available on App Orders</label>
                                <div class="select">
                                    <select class="form-control" name="delivery_enabled">
                                        <option
                                            value="1" {{isset($store) && !empty($store->storeParam) && $store->storeParam->delivery_enabled == "1" ? "selected" : ""}}>
                                            Yes
                                        </option>
                                        <option
                                            value="0" {{isset($store) && !empty($store->storeParam) && $store->storeParam->delivery_enabled == "0" ? "selected" : ""}}>
                                            NO
                                        </option>
                                    </select>
                                </div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label>Max Delivery Distance in KM (Set if delivery is enabled)</label>
                                <input type="text" class="form-control" name="max_delivery_distance"
                                       value="{{isset($store) && !empty($store->storeParam) ? $store->storeParam->max_delivery_distance : ""}}">
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    @if(isset($store))
                        <button type="submit" class="btn btn-primary float-right btn--icon-text btn-p-xtra"
                                data-action=".form-store"><i
                                class="zmdi zmdi-floppy"></i>Save Store
                        </button>
                    @endif
                </div>

            </div>
            @if(!isset($store))
                @include('web.store.attributes-form')
            @endif
        </form>
        @if(isset($store))
            @include('web.store.attributes-form')
        @endif
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $('.qr_code').on('click', function () {
            const store_id = $('.store_id').val();
            const request = $.ajax('{{route("web::stores.paymentQRCode")}}', {
                method: 'GET',
                data: {
                    id: store_id
                }
            });
        });
        $('.attribute-multi-select').select2();
        $('.attribute-single-select').select2();
    </script>
@endpush

@extends('web.layouts.app')

@if(empty($tag))
    @section('title', 'Create Tag')
@else
    @section('title', 'Edit Tag')
@endif

@section('content')

<div class="content__inner">
    <form class="form" method="post" action="{{empty($tag) ? route('web::tags.store') : route('web::tags.update')}}" data-destination="{{!empty($tag) ? route('web::tags.edit','#id#') : route('web::tags.index')}}" autocomplete="off">
       @csrf
        @if(isset($tag))
            <input type="hidden" value="{{$tag->id}}" name="id" />
        @endif
        <header class="content__title">
            <div class="d-flex justify-content-between align-items-end">
                <div>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('web::tags.index')}}">Tags</a></li>
                        @if(empty($tag))
                            <li class="breadcrumb-item active">Create</li>
                        @else
                            <li class="breadcrumb-item active">{{$tag->id}}</li>
                        @endif
                    </ol>
                    <h1 class="h2">{{empty($tag) ? "Create Tag"  : $tag->name}} </h1>
                </div>
                <div class="mb-2">
                    @can('update-product-tag')
                        <button type="submit" class="btn btn-primary btn--icon-text btn-p-xtra"><i class="zmdi zmdi-floppy"></i>Save</button>
                    @endcan
                </div>
            </div>
        </header>

        <div class="card">
            <div class="card-body">
                <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i> Primary Information</h4>
                <div class="form-row" autocomplete="off">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" class="form-control" name="name" placeholder="Enter Tag Name" value="{{isset($tag) ? $tag->name: ""}}">
                            <div class="invalid-feedback"></div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Status</label>
                            <div class="select">
                                <select class="form-control" name="status">
                                    <option value="1" {{isset($tag) && $tag->status == "1" ? "selected" : ""}}>Active</option>
                                    <option value="0" {{isset($tag) && $tag->status == "0" ? "selected" : ""}}>Inactive</option>
                                </select>
                            </div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Type</label>
                            <div class="select">
                                <select class="form-control" name="type" id="type" @if(!empty($tag)) disabled="disabled" @endif>
                                    <option>Select</option>
                                    @foreach (\App\Models\Tag::getConstants('TYPE') as $type)
                                        <option value="{{$type}}" {{isset($tag) && $tag->type == $type ? 'selected': ''}}>{{strtoupper(str_replace('_', ' ', $type))}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Description</label>
                            <input type="text" class="form-control" name="description" placeholder="Enter Tag Description" value="{{isset($tag) ? $tag->description: ""}}">
                            <div class="invalid-feedback"></div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card assign-products @if(!empty($tag) && $tag->type == \App\Models\Tag::TYPE_PRODUCT)) @else d-none @endif">
            <div class="card-body">
                <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i> Assigned Products</h4>
                <div class="row">
                    <div class="col-12 mb-3">
                        <div class="form-group">
                            <label>Search Products</label>
                            <select class="form-control product-search" name="product_id" style="width: 100%;">
                            </select>
                            <div class="invalid-feedback"></div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="row">
                            <div class="col-1 text-center"><b>ID</b></div>
                            <div class="col-9"><b>Product Name</b></div>
                            <div class="col-2 text-right"><b>Action</b></div>
                        </div>

                        <hr />
                    </div>
                </div>

                <div class="row product-list-holder">
                    @if(!empty($tag) && !empty($tag->products))
                        @foreach ($tag->products as $product)
                            <div class="col-12 product-list">
                                <input type="hidden" name="product_ids[{{ $loop->index }}]" value="{{$product->id}}" />
                                <div class="row">
                                    <div class="col-1 text-center">
                                        {{ $product->id }}
                                    </div>

                                    <div class="col-9">
                                        {{ $product->name }}
                                    </div>

                                    <div class="col-2 text-right">
                                        <button type="button" class="btn btn-sm btn-secondary btn--icon-text btn-p-xtra delete-product">
                                            <i class="zmdi zmdi-delete"></i>Delete
                                        </button>
                                    </div>
                                </div>

                                <hr />
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <div class="card assign-customers @if(!empty($tag) && $tag->type == \App\Models\Tag::TYPE_CUSTOMER)) @else d-none @endif">
            <div class="card-body">
                <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i> Assigned Customers</h4>
                <div class="row">
                    <div class="col-12 mb-3">
                        <div class="form-group">
                            <label>Search Customers</label>
                            <select class="form-control customer-search" name="customer_id" style="width: 100%;">
                            </select>
                            <div class="invalid-feedback"></div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="row">
                            <div class="col-3"><b>First Name</b></div>
                            <div class="col-3"><b>Last Name</b></div>
                            <div class="col-4"><b>Mobile Number</b></div>
                            <div class="col-2 text-right"><b>Action</b></div>
                        </div>

                        <hr />
                    </div>
                </div>

                <div class="row customer-list-holder">
                    @if(!empty($tag) && !empty($tag->customers))
                        @foreach ($tag->customers as $customer)
                            <div class="col-12 customer-list">
                                <input type="hidden" name="customer_ids[{{ $loop->index }}]" value="{{$customer->id}}" />
                                <div class="row">
                                    <div class="col-3">
                                        {{ $customer->first_name }}
                                    </div>

                                    <div class="col-3">
                                        {{ $customer->last_name }}
                                    </div>

                                    <div class="col-4">
                                        {{ $customer->mobile }}
                                    </div>

                                    <div class="col-2 text-right">
                                        <button type="button" class="btn btn-sm btn-secondary btn--icon-text btn-p-xtra delete-customer">
                                            <i class="zmdi zmdi-delete"></i>Delete
                                        </button>
                                    </div>
                                </div>
                                <hr />
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

    </form>
</div>

@include ('web.tag._product-list-template')
@include ('web.tag._customer-list-template')
@endsection

@push('scripts')
<script type="text/javascript" src="{{mix('/js/tag.js', 'web')}}"></script>
@endpush

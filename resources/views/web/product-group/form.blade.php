@extends('web.layouts.app')

@if(empty($group))
    @section('title', 'Create Product Group')
@else
    @section('title', 'Edit Product Group')
@endif

@section('content')

<div class="content__inner">
    <form class="form" method="post" action="" data-destination="" autocomplete="off">
        @csrf

        @if(isset($tag))
            <!-- <input type="hidden" value="{{$tag->id}}" name="id" /> -->
        @endif

        <header class="content__title">
            <div class="d-flex justify-content-between align-items-end">
                <div>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('web::product-groups.index')}}">Product Groups</a></li>
                    </ol>
                    <h1 class="h2">Product Group</h1>
                </div>

                <div class="mb-2">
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
                            <input type="text" class="form-control" name="name" placeholder="Enter Name" value="{{isset($group) ? $group->name: ""}}" disabled>
                            <div class="invalid-feedback"></div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Brand</label>
                            <div class="select">
                                <select class="form-control" name="status" disabled>
                                    @if (!empty($group->brand))
                                    <option value="1" selected>{{$group->brand->name}}</option>
                                    @endif
                                </select>
                            </div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i> Assigned Products</h4>
                <div class="row">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-1 text-center"><b>ID</b></div>
                            <div class="col-11"><b>Product Name</b></div>
                            <!-- <div class="col-2 text-right"><b>Action</b></div> -->
                        </div>

                        <hr />
                    </div>
                </div>

                <div class="row product-list-holder">
                    @if(!empty($group) && !empty($group->products))
                        @foreach ($group->products as $product)
                            <div class="col-12 product-list">
                                <!-- <input type="hidden" name="product_ids[{{ $loop->index }}]" value="{{$product->id}}" /> -->
                                <div class="row">
                                    <div class="col-1 text-center">
                                        {{ $product->id }}
                                    </div>

                                    <div class="col-11">
                                        {{ $product->name }}
                                    </div>

                                    <!-- <div class="col-2 text-right">
                                        <button type="button" class="btn btn-sm btn-secondary btn--icon-text btn-p-xtra delete-product">
                                            <i class="zmdi zmdi-delete"></i>Delete
                                        </button>
                                    </div> -->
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

@endsection


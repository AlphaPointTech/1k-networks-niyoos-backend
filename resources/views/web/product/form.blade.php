@extends('web.layouts.app')

@if(empty($product))
@section('title', 'Create Product')
@else
@section('title', 'Edit Product')
@endif

@section('content')

<div class="content__inner">
    <form class="form" method="post" action="{{empty($product) ? route('web::products.store') : route('web::products.update')}}" data-destination="{{empty($product) ? route('web::products.edit','#id#') : ""}}" autocomplete="off">
        {{csrf_field()}}
        @if(isset($product))
        <input type="hidden" value="{{$product->id}}" name="id" />
        @endif
        <header class="content__title">
            <div class="d-flex justify-content-between align-items-end">
                <div>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('web::products.index')}}">Products</a></li>
                        @if(empty($product))
                        <li class="breadcrumb-item active">Create</li>
                        @else
                        <li class="breadcrumb-item active">{{$product->id}}</li>
                        @endif
                    </ol>
                    <h1 class="h2">{{empty($product) ? "Create Product"  : $product->name}} </h1>
                </div>
                <div class="mb-2">
                    <button type="button" class="btn btn-secondary btn--icon-text btn-p-xtra mr-3" data-toggle="modal" data-target="#barcode-modal"><i class="zmdi zmdi-label"></i>Generate Label</button>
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
                            <input type="text" class="form-control" name="name" placeholder="Enter Product Name" value="{{isset($product) ? $product->name: ""}}">
                            <div class="invalid-feedback"></div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Description</label>
                            <textarea class="form-control" rows="3" name="description" placeholder="Enter product description">{{isset($product) ? $product->description : ""}}</textarea>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Brand</label>
                            <select class="form-control category-search" name="brand_id">
                                @if(!empty($product))
                                <option value="{{$product->brand_id}}">
                                    {{$product->brand->name}}
                                </option>
                                @endif
                            </select>
                            <div class="invalid-feedback"></div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Category</label>
                            <select class="form-control category-search" name="category_id">
                                @if(!empty($product))
                                <option value="{{$product->category_id}}">
                                    {{$product->category->name}}
                                </option>
                                @endif
                            </select>
                            <div class="invalid-feedback"></div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>UOM</label>
                            <div class="select">
                                <select class="form-control" name="uom">
                                    @foreach(getBaseUnits() as $unit)
                                    <option value="{{$unit}}" {{isset($product) && $product->uom == $unit ? "selected" : ""}}>{{$unit}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="invalid-feedback"></div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Color</label>
                            <input type="text" class="form-control" name="color" value="{{isset($product) ? $product->color: ""}}">
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label>MRP</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">&#8377;</span>
                            </div>
                            <input type="number" class="form-control" name="mrp" value="{{isset($product) ? $product->mrp: ""}}">
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label>Price</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">&#8377;</span>
                            </div>
                            <input type="number" class="form-control" name="price" value="{{isset($product) ? $product->price: ""}}" step="0.01">
                            <i class="form-group__bar"></i>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Barcode</label>
                            <input type="text" class="form-control" name="barcode" value="{{isset($product) ? $product->barcode: ""}}">
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>SKU</label>
                            <input type="text" class="form-control" name="sku" value="{{isset($product) ? $product->sku: ""}}">
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>HSN / SAC</label>
                            <input type="text" class="form-control" name="hsn_sac_code" value="{{isset($product) ? $product->hsn_sac_code: ""}}">
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tax</label>
                            <select class="form-control tax-search" name="tax_group_id">
                                @if(!empty($product) && $product->tax_group_id)
                                <option value="{{$product->tax_group_id}}">
                                    {{$product->taxGroup->name}}
                                </option>
                                @endif
                            </select>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Fast Tags</label>
                            <select class="form-control fast-tag-search" name="fast_tags[]" multiple>
                                @if(!empty($product))
                                    @foreach($product->fastTags as $fastTag)
                                        <option value="{{$fastTag->id}}" selected>
                                            {{$fastTag->name}}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            <div class="invalid-feedback"></div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Commission Tags</label>
                            <select class="form-control" name="commission_tags">
                                <option value="">Select Tag</option>
                                @if(!empty($allCommissionTags))
                                    @foreach($allCommissionTags as $tag)
                                        <option value="{{$tag->id}}"
                                            @if(!empty($commissionTag) &&$tag->id === $commissionTag->id)
                                                selected
                                            @endif
                                        >
                                            {{$tag->name}}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            <div class="invalid-feedback"></div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Status</label>
                            <div class="select">
                                <select class="form-control" name="status">
                                    <option value="1" {{isset($product) && $product->status == "1" ? "selected" : ""}}>Active</option>
                                    <option value="0" {{isset($product) && $product->status == "0" ? "selected" : ""}}>Inactive</option>
                                </select>
                            </div>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>NT ID</label>
                            <input type="text" class="form-control" value="{{isset($product) ? $product->nt_id: ''}}" disabled>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Assigned Tags</label>
                            <div class="flex">
                            @if(!empty($product) && !empty($product->tags))
                                @foreach ($product->tags as $tag)
                                <div class="mr-2" style="border: 1px solid #ccc;padding:2px 5px;border-radius:2px;display:inline-block;">{{$tag->name}}</div>
                                @endforeach
                            @else
                                    No tag assigned
                            @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i> Store Prices</h4>
                <div class="row font-weight-bold p-3 bg-grey">
                    <div class="col-md-2">
                        <div class="checkbox">
                            <input type="checkbox" id="js-all">
                            <label class="checkbox__label" for="js-all"></label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        Store
                    </div>
                    <div class="col-md-2">
                        Selling Price
                    </div>
                    {{-- <div class="col-md-2">
                        Reorder Level
                    </div>
                    <div class="col-md-2">
                        Reorder Quantity
                    </div> --}}
                    <div class="col-md-2">
                        Fast Sale
                    </div>
                    <div class="col-md-2">
                        Pre-Order
                    </div>
                </div>
                <div class="js-stores">
                    @foreach($stores as $store)
                    <div class="row mt-3 align-items-center p-3 js-store">
                        <div class="col-md-2">
                            <div class="checkbox">
                                <input type="checkbox" id="js-store-{{$loop->index}}" name="stores[{{$loop->index}}][id]" value="{{$store->id}}" {{isset($product) && $product->getStorePivotData($store->id, 'status') ? "checked" : ""}}>
                                <label class="checkbox__label" for="js-store-{{$loop->index}}"></label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            {{$store->name}}
                        </div>
                        <div class="col-md-2">
                            <div class="form-group mb-0">
                                <input type="number" class="form-control" name="stores[{{$loop->index}}][price]" value="{{isset($product) ? $product->getStorePrice($store->id) : ""}}" step="0.01">
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group mb-0">
                                <div class="select">
                                    <select class="form-control" name="stores[{{$loop->index}}][fast_sale]">
                                        <option value="1" {{isset($product) && $product->getStorePivotData($store->id, 'fast_sale') ? "selected" : ""}}>Yes</option>
                                        <option value="0" {{isset($product) && $product->getStorePivotData($store->id, 'fast_sale') ? "" : "selected"}}>No</option>
                                    </select>
                                </div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group mb-0">
                                <div class="select">
                                    <select class="form-control" name="stores[{{$loop->index}}][preorder]">
                                        <option value="1" {{isset($product) && $product->getStorePivotData($store->id, 'preorder') ? "selected" : ""}}>Yes</option>
                                        <option value="0" {{isset($product) && $product->getStorePivotData($store->id, 'preorder') ? "" : "selected"}}>No</option>
                                    </select>
                                </div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </form>

    @if(!empty($product))
        @include('web.product._stock')
    @endif
</div>
@include('web.product.barcode_modal')
@endsection

@push('scripts')
<script type="text/javascript" src="{{mix('/js/product.js', 'web')}}"></script>
@endpush

@extends('web.layouts.app')

@section('title', 'Products')

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">Products</li>
                </ol>
                <h1 class="h2">Products</h1>
            </div>
            @can('create-product')
                <div class="mb-2">
                    <a href="{{route('web::products.create')}}" class="btn btn-primary btn--icon-text"><i class="zmdi zmdi-collection-plus"></i> Add Product</a>
                </div>
            @endcan
        </div>
    </header>
    <div>
        @include('web.grid')
    </div>
@endsection

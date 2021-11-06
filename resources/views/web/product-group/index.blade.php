@extends('web.layouts.app')

@section('title', 'Product Group')

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">Product Group</li>
                </ol>
                <h1 class="h2">Product Group</h1>
            </div>
            @can('create-product')
                <div class="mb-2">
                </div>
            @endcan
        </div>
    </header>
    <div>
        @include('web.grid')
    </div>
@endsection

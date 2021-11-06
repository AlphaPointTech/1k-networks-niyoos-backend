@extends('web.layouts.app')

@section('title', 'Offers')

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">Offers</li>
                </ol>
                <h1 class="h2">Offers</h1>
            </div>
            @can('create-offer')
                <div class="mb-2">
                    <a href="{{route('web::offers.create')}}" class="btn btn-primary btn--icon-text"><i class="zmdi zmdi-collection-plus"></i> Add Offer</a>
                </div>
            @endcan
        </div>
    </header>
    
    @include('web.grid')
@endsection
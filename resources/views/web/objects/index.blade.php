@extends('web.layouts.app')

@section('title', 'App Objects')

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">App Objects</li>
                </ol>
                <h1 class="h2">App Objects</h1>
            </div>
            @can('create-object')
                <div class="mb-2">
                    <a href="{{route('web::objects.create')}}" class="btn btn-primary btn--icon-text"><i class="zmdi zmdi-collection-plus"></i> Add App Object</a>
                </div>
            @endcan
        </div>
    </header>
    @include('web.grid')
@endsection
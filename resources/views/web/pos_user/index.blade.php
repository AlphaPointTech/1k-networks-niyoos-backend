@extends('web.layouts.app')

@section('title', "PoS Users")

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">PoS Users</li>
                </ol>
                <h1 class="h2">Users</h1>
            </div>
            @can('create-pos-user')
            <div class="mb-2">
                <a href="{{route('web::pos-users.create')}}" class="btn btn-primary btn--icon-text"><i class="zmdi zmdi-collection-plus"></i> Add PoS Users</a>
            </div>
            @endcan
        </div>
    </header>

    @include('web.grid')
@endsection

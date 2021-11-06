@extends('web.layouts.app')

@section('title', "Users")

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">Users</li>
                </ol>
                <h1 class="h2">Users</h1>
            </div>
            @can('create-user')
                <div class="mb-2">
                    <a href="{{route('web::users.create')}}" class="btn btn-primary btn--icon-text"><i class="zmdi zmdi-collection-plus"></i> Add Users</a>
                </div>
            @endcan
        </div>
    </header>

    @include('web.grid')
@endsection

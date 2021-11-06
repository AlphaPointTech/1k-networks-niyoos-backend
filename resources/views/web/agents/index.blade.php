@extends('web.layouts.app')

@section('title', "Agents")

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">Agents</li>
                </ol>
                <h1 class="h2">Agents</h1>
            </div>
            @can('create-agent')
                <div class="mb-2">
                    <a href="{{route('web::agents.create')}}" class="btn btn-primary btn--icon-text"><i class="zmdi zmdi-collection-plus"></i> Add Agent</a>
                </div>
            @endcan
        </div>
    </header>

    @include('web.grid')
@endsection

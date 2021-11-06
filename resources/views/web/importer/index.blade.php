@extends('web.layouts.app')

@section('title', 'Importer Actions')

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">Importer Actions</li>
                </ol>
                <h1 class="h2">Importer Actions</h1>
            </div>
            @can('create-importer')
                <div class="mb-2">
                  <a href="{{route('web::importers.add')}}" class="btn btn-primary btn--icon-text"><i class="zmdi zmdi-collection-plus"></i> New Import</a>
                </div>
            @endcan
        </div>
    </header>
    <div>
		@include('web.grid')
    </div>
@endsection

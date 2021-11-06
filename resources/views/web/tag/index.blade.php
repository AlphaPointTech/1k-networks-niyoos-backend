@extends('web.layouts.app')

@section('title', 'Tags')

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">Tags</li>
                </ol>
                <h1 class="h2">Tags</h1>
            </div>

            <div class="mb-2">
                <a href="{{route('web::tags.create')}}" class="btn btn-primary btn--icon-text"><i class="zmdi zmdi-collection-plus"></i> Add Tag</a>
            </div>
        </div>
    </header>
    
    <div>
        @include('web.grid')
    </div>
@endsection

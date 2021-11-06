@extends('web.layouts.app')

@section('title', 'Orders')

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">Rule Engine</li>
                </ol>
                <h1 class="h2">Rules</h1>
            </div>
            @can('create-rule')
                <div class="mb-2">
                    <a href="{{route('web::rules.create')}}" class="btn text-white btn-primary ml-auto">
                        Create new rule
                    </a>
                </div>
            @endcan
        </div>
    </header>
    <div>
        @include('web.grid')
    </div>
@endsection

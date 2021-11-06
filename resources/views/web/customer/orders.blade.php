@extends('web.layouts.app')

@section('title', 'Customer Orders')

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">Customers</li>
                </ol>
                <h1 class="h2">Customers</h1>
            </div>
            <div class="mb-2">
            </div>
        </div>
    </header>
    <div>
        @include('web.grid')
    </div>
@endsection

@extends('web.layouts.app')

@section('title', 'Store Virtual Payments')

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">Store Virtual Accounts</li>
                </ol>
                <h1 class="h2">Stores</h1>
            </div>
        </div>
    </header>
    <div>
        @include('web.grid')
    </div>
@endsection

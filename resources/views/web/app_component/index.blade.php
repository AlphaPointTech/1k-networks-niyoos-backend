@extends('web.layouts.app')

@section('title', 'App Components')

@push ('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/ekko-lightbox/5.3.0/ekko-lightbox.css" rel="stylesheet" />
@endpush 

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-center pl-2">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">App Components</li>
                </ol>

                <h1 class="h2">App Components</h1>
            </div>

            <div>
                <button class="btn btn-secondary" data-toggle="modal" data-target="#base-dimensions">
                    Base Dimensions
                </button>
            </div>
        </div>
    </header>

    <div class="row no-gutters align-items-center bg-white pl-5 pr-3 pt-3">
        <div class="col-12 col-md-auto pr-4">
            <div class="form-group">
                <label for="page-name" class="col-form-label">Select Page:</label>
                <select name="type" class="form-control change-active-page" id="page-type">
                    @if (!empty($pages))
                        @foreach ($pages as $page)
                            <option value="{{ $page }}" @if (request()->page === $page) selected @endif>{{$page}}</option>
                        @endforeach
                    @else 
                        <option disabled default selected>No page found.</option>
                    @endif
                </select>
            </div>
        </div>

        <div class="col-12 col-md-auto">
            <div class="form-group">
                <label for="page-store" class="col-form-label">Select Store:</label>
                <select name="type" class="form-control change-active-store" id="page-store">
                    <option value="0" default selected>All Stores</option>
                    @if (!empty ($stores))
                        @foreach ($stores as $store)
                            <option value="{{$store->id}}" @if (request()->store == $store->id) selected @endif>{{$store->name}}</option>
                        @endforeach
                    @endif
                </select>
            </div>
        </div>
    </div>

    <div class="draggable__components">
        @if (!empty($components))
            @foreach ($components as $item)
                <div
                    id="component-list-{{ $item->id }}"
                    class="draggable__component-list for-{{ $item->page }} @if(!empty($item->store))for-store-{{$item->store->id}}@endif"
                    data-id="{{ $item->id }}"
                    data-type="component"
                >
                    <div class="list @if($item->active !== 1) inactive @endif">
                        <button class="btn btn-outline-primary drag-handler component-drag">
                            <i class="zmdi zmdi-format-valign-center"></i>
                        </button>

                        <div class="list-content">
                            @include('web.app_component.components.component')

                            <div id="collapse-{{ $item->id }}" class="collapse pt-3" data-id="{{ $item->id }}">
                                @include('web.app_component.components.component-images')

                                @include('web.app_component.components.component-unit')

                                <div
                                    class="add-new-list"
                                    data-toggle="modal"
                                    data-target="#addUnitModal"
                                    data-type_id="{{ $item->id }}"
                                >
                                    <i class="zmdi zmdi-playlist-plus"></i>&nbsp;&nbsp;<span>Add New Unit</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <div class="add-new-list" data-toggle="modal" data-target="#addComponentModal">
        <i class="zmdi zmdi-playlist-plus"></i>&nbsp;<span>Add New Component</span>
    </div>

    @include('web.app_component.components.modals')
@endsection

@push('scripts')
<script src="{{ URL::asset('assets/js/sortable.js') }}"></script>
<script src="{{ URL::asset('assets/js/sortable-jquery.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/ekko-lightbox/5.3.0/ekko-lightbox.min.js"></script>
<script type="text/javascript" src="{{mix('/js/appcomponent.js', 'web')}}"></script>
@endpush

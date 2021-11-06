@extends('web.layouts.app')

@section('title', 'Info Tab POS')

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">Info Tab POS</li>
                </ol>
                <h1 class="h2">Info Tab</h1>
            </div>
            @can('create-product')
                <div class="mb-2">
                    <button
                        class="btn btn-primary btn--icon-text"
                        data-toggle="modal"
                        data-target="#addImageModal"
                    >
                        <i class="zmdi zmdi-collection-plus"></i> Add Image
                    </button>
                </div>
            @endcan
        </div>
    </header>

    <div>
        <div class="bg-white full-width">
            <div class="container">
                <table class="table">
                    <thead>
                        <tr class="border-bottom text-middle">
                            <th style="width: 10px">
                                #
                            </th>

                            <th>
                                Image
                            </th>

                            <th>
                                Status
                            </th>

                            <th>
                                Link
                            </th>

                            <th>
                                Store
                            </th>

                            <th class="text-right">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                    @if (!empty ($images))
                        @foreach ($images as $image)       
                            <tr class="border-bottom">
                                <td style="width: 10px">
                                    {{ $loop->index + 1 }}
                                </td>

                                <td>
                                    <img src="{{ asset($image->link) }}" height="80px" />
                                </td>

                                <td>
                                    <form action="{{route('web::info-tab-pos.update', ['id' => $image->id])}}" method="POST">
                                        @csrf
                                        &nbsp;
                                        <input type="checkbox" onChange="this.form.submit()" name="status" {{ $image->status === 1 ? 'checked' : '' }} />    

                                        @if ($image->status === 1) 
                                            Active
                                        @else
                                            In Active
                                        @endif
                                    </form>
                                </td>

                                <td>
                                    {{ $image->link }}
                                </td>

                                <td>
                                    {{ $image->store->name ?? '-' }}
                                </td>
                             
                                <td class="text-right">
                                    <form action="{{route('web::info-tab-pos.delete', ['id' => $image->id])}}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-primary btn--icon-text">
                                            <i class="zmdi zmdi-delete"></i>
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Image -->
    <div class="modal fade" id="addImageModal" role="dialog" aria-labelledby="addImageModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addImageModalLabel">Upload Image</h5>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <form
                        class="data_form"
                        action="{{route('web::info-tab-pos.create')}}"
                        method="POST"
                        enctype="multipart/form-data"
                    >
                        {{ csrf_field() }}

                        <div class="row no-gutters">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="name" class="col-form-label">Status:</label>
                                    <select class="form-control form-control-sm" id="status" name="status" value="">
                                        @if(!empty($image_status))
                                            @foreach ($image_status as $status)
                                                <option value="{{ $status }}" @if($status === 1) selected @endif>
                                                    @if ($status === 1) 
                                                        Active
                                                    @else 
                                                        In Active
                                                    @endif
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                        
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="store_id" class="col-form-label">Store:</label>
                                    <select class="form-control form-control-sm" id="store_id" name="store_id" value="">
                                        <option disabled default selected>Select Store</option>
                                        @if(!empty($stores))
                                            @foreach ($stores as $store)
                                                <option value="{{ $store->id }}">
                                                   {{ $store->name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group">
                                    <label for="image">Select Image</label>
                                    <input type="file" class="form-control-file" name="image" id="image" accept="image/*" />
                                 </div>
                             </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

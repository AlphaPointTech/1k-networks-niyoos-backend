@extends('web.layouts.app')

@if(empty($component))
    @section('title', 'Create App Object')
@else
    @section('title', 'Edit App Object')
@endif

@section('content')
    <div class="content__inner">
        <header class="content__title">
            <div class="d-flex justify-content-between align-items-end">
                <div>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('web::objects.index')}}">App Objects</a></li>
                        @if(empty($object))
                            <li class="breadcrumb-item active">Create</li>
                        @else
                            <li class="breadcrumb-item active">{{$object->id}}</li>
                        @endif
                    </ol>

                    <h1 class="h2">{{empty($object) ? "Create App Object"  : $object->name}} </h1>
                </div>
                <div class="mb-2">
                    <button type="submit" class="btn btn-primary btn--icon-text btn-p-xtra" data-action=".form-user"><i class="zmdi zmdi-floppy"></i>Save</button>
                </div>
            </div>
        </header>

        <div>
            <form class="form form-user" method="post" 
                action="{{empty($object) ? route('web::objects.store') : route('web::objects.update')}}" autocomplete="off" 
                data-destination="{{route('web::objects.index')}}"
            >
                @if(isset($object))
                    <input type="hidden" value="{{$object->id}}" name="id" />
                @endif

                <div class="card">
                    <div class="card-body">
                        <div class="form-row" autocomplete="off">
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" name="name" class="form-control" value="{{!empty($object) ? $object->name : ""}}" />
                                    <div class="invalid-feedback"></div>
                                    <i class="form-group__bar"></i>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label for="name" class="col-form-label">Type:</label>

                                    <select class="form-control form-control-sm unit-type-select" id="type" name="type" value="{{!empty($object) ? $object->type : ''}}">
                                        <option default disabled>Select Type</option>
                                        @if (!empty($types))
                                            @foreach ($types as $type)
                                                <option value="{{ $type }}" @if(!empty($object) && $object->type === $type) selected @endif>{{ $type }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>

                            <div class="col-12 col-sm-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="active" name="active" value="{{!empty($object) ? $object->active : ''}}" @if(!empty($object) && $object->active == 1) checked @endif />
                                    <label class="form-check-label" for="active">
                                        Active?
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 mt-4">
                                <div class="row justify-content-between">
                                    <div class="col-auto">
                                        <h5>Images</h5>
                                    </div>

                                    <div class="col-auto">
                                        <div 
                                            class="btn btn-outline-primary btn-sm"
                                            data-toggle="modal" 
                                            data-target="#imageModal"
                                            data-method="POST"
                                            data-action="/app-images"
                                        >
                                            <i class="zmdi zmdi-photo-size-select-large"></i>
                                            ADD NEW IMAGE
                                        </div>
                                    </div>
                                </div>

                                @if (!empty ($object->images))
                                    @foreach ($object->images as $image)
                                        <div id="image-{{ $image->id }}" class="row no-gutters align-items-center mt-3">
                                            <div class="col-2">
                                                <img src="{{ $image->full_path }}" width="100%" />
                                            </div>

                                            <div class="col-9 offset-1">
                                                <p>{{ $image->name ?? 'No name' }}</p>
                                                
                                                <button
                                                    class="btn btn-outline-info btn-sm mr-2"
                                                    data-toggle="modal" 
                                                    data-target="#imageModal"
                                                    data-name="{{ $image->name }}"
                                                    data-locale="{{ $image->locale }}"
                                                    data-type="{{ $image->type }}"
                                                    data-method="PUT"
                                                    data-action="/app-images/{{ $image->id }}"
                                                >
                                                    <i class="zmdi zmdi-edit"></i>  
                                                    Edit                      
                                                </button>

                                                <button class="btn btn-outline-danger btn-sm delete-button">
                                                    <i 
                                                        class="zmdi zmdi-delete" 
                                                        data-id="{{ $image->id }}" 
                                                        data-target="/app-images/" 
                                                    ></i>
                                                    Delete
                                                </button>
                                            </div>            
                                        </div>
                                    @endforeach
                                @else
                                    <p>No image found. Upload new image.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="imageModalLabel">Image</h5>

                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <form 
                            class="data_form" 
                            action="/app-images" 
                            method="POST"
                        >
                            <div class="row no-gutters">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="name" class="col-form-label">Name:</label>
                                        <input type="text" class="form-control" id="name" name="name" value="" />
                                    </div>    
                                </div>

                                <div class="col-6">
                                    <div class="form-group">
                                        <label for="name" class="col-form-label">Type:</label>
                                        <select class="form-control form-control-sm" id="type" name="type" value="">
                                            <option default disabled>Select Type</option>
                                            @if (!empty($image_types))
                                                @foreach ($image_types as $type)
                                                    <option value="{{ $type }}">{{ $type }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>    
                                </div>

                                <div class="col-6">
                                    <div class="form-group">
                                        <label for="name" class="col-form-label">Locale:</label>
                                        <select class="form-control form-control-sm" id="locale" name="locale" value="">
                                            <option default disabled>Select Locale</option>
                                            @if (!empty($locales))
                                                @foreach ($locales as $locale)
                                                    <option value="{{ $locale }}">{{ $locale }}</option>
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
                                <button type="submit" class="btn btn-primary">Sumit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script type="text/javascript">
        // - Change Input on off
        $(document).on('change', 'input[type=checkbox]', function() {
            this.value = this.checked ? 1 : 0;
        }).change();
        
        // - Remove element
        const removeElementFromDOM = (id) => $(`#image-${id}`).remove();

        // - Add/Update element DOM
        const updateDOMImages = (request, id, response) => {
            switch (request) {
                case 'POST': 
                    // $('.image-block').append(``);
                    break;
                case 'PUT': 
                    // $(`.image-${id}`).
                    break;
                default: 
                    console.log('Not specified')
            }
        };

        // - Put Post Request
        $(document).on('submit', ".data_form", async function (event) {
            event.preventDefault();  

            let id = $(this).attr('data-id'),
                target = $(this).attr('action'),
                request = $(this).attr('method');

            let form = {};

            $.each($(this).serializeArray(), function(i, field) {
                if (field.name === 'active') {
                    if (field.value === "on" || field.value === "1") {
                        form['active'] = 1;
                    }
                } else {
                    if (field.value && field.value !== null) {
                        form[field.name] = field.value;
                    }
                }
            });

            try {
                $(this).find('button[type="submit"]').prop('disabled', true);
                $(this).find('button[type="submit"]').text('Loading...'); 
                
                await $.ajax({
                    type: request,
                    async: true,
                    dataType: 'json',
                    url: target,
                    data: form,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    cache: false,
                    success: (response) => {
                        updateDOMImages(request, id, response);
                        $(this).closest('.modal').modal('hide');
                    },
                    error: (e) => {
                        console.log("ERROR : ", e);
                        // - throw error
                    },
                });
            } catch (err) {
                console.log({err})
            } finally {
                $(this).find('button[type="submit"]').text('Submit');
                $(this).find('button[type="submit"]').prop('disabled', false);
            }
        });

        // - Delete Button
        $(document).on('click', ".delete-button", async function () {
            let id = $(this).attr('data-id'),
                target = $(this).attr('data-target');

            var result = confirm("Are you sure you want to delete?");
            
            if (result) {
                try {
                    $(this).attr('disabled', true);

                    await $.ajax({
                        type: "DELETE",
                        url: target + id,
                        cache: false,
                        success: (response) => {
                            removeElementFromDOM(id);
                        },
                        error: (e) => {
                            console.log("DELETE ERROR : ", e);
                            // - throw error
                        },
                    });
                } catch (err) {
                    console.log({ err });
                } finally {
                    $(this).attr('disabled', false);
                }
            }
        });

        // - Init Modal
        $(document).on('show.bs.modal', "#imageModal", function (event) {
            let button = $(event.relatedTarget),
                method = button.data('method'),
                action = button.data('action'),
                modal = $(this);

                modal.find('.modal-body form').attr('method', method);
                modal.find('.modal-body form').attr('action', action);

                if (method === 'PUT') {
                    let name = button.data('name'),
                        type = button.data('type'),
                        locale = button.data('locale'),
                        id = button.data('id');

                    modal.find('.modal-body form').attr('data-id', id);
                    modal.find('.modal-body form input[name=name]').val(name);
                    modal.find('.modal-body form select[name=type]').val(type);
                    modal.find('.modal-body form select[name=locale]').val(locale);
                }
        });
                
        // - Clean up
        $(document).on('hidden.bs.modal', '#imageModal', function () {
            $(this).find('input[name=name]').val('');
            $(this).find('input[name=type]').val('');
            $(this).find('input[name=locale]').val('');
            $(this).find('input[name=image]').val('');
        });
    </script>
@endpush


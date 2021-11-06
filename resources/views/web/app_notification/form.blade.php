@extends('web.layouts.app')

@section('content')
    <form class="" method="post"
          action="{{empty($app_notification) ? route('web::app-notifications.store') : route('web::app-notifications.update', ['id' => $app_notification->id])}}"
          autocomplete="off"
          enctype='multipart/form-data'>
        @csrf

        @if(isset($app_notification))
            <input type="hidden" value="{{$app_notification->id}}" name="id"/>
        @endif

        <div class="content__inner">
            <header class="content__title">
                <div class="d-flex justify-content-between align-items-end">
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{route('web::app-notifications.index')}}">Notifications</a>
                            </li>
                            @if(empty($app_notification))
                                <li class="breadcrumb-item active">Create</li>
                            @else
                                <li class="breadcrumb-item active">{{$app_notification->id}}</li>
                            @endif
                        </ol>
                        <h1 class="h2">{{empty($app_notification) ? "Create Notification"  : $app_notification->name}} </h1>
                    </div>
                    <div class="mb-2">
                        @if(isset($app_notification))
                            @if($app_notification->status == 1)
                                <a href="{{ route('web::app-notifications.modify-status', ['id' => $app_notification->id]) }}"
                                   class="btn btn-danger btn--icon-text btn-p-xtra"></i>Make inactive</a>
                            @else
                                <a href="{{ route('web::app-notifications.modify-status', ['id' => $app_notification->id]) }}"
                                   class="btn btn-primary btn--icon-text btn-p-xtra"></i>Make active</a>
                            @endif
                        @endif

                        <button type="button" data-toggle="modal" data-target="#exampleModal"
                                class="btn btn-primary btn--icon-text btn-p-xtra"><i class="zmdi zmdi-floppy"></i>Save
                        </button>
                    </div>
                </div>
            </header>

            <div>
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i> Primary</h4>
                        <div class="form-row" autocomplete="off">
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" name="name" class="form-control"
                                           value="{{!empty($app_notification) ? $app_notification->name : ""}}"/>
                                    <div class="invalid-feedback"></div>
                                    <i class="form-group__bar"></i>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label>Title</label>
                                    <input type="text" name="title" class="form-control"
                                           value="{{!empty($app_notification) ? $app_notification->title : ""}}"/>
                                    <div class="invalid-feedback"></div>
                                    <i class="form-group__bar"></i>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label>Type</label>
                                    <div class="select">
                                        <select class="form-control" name="android_type">
                                            <option default selected disabled>Select one of the following</option>
                                            @if (!empty ($types))
                                                @foreach ($types as $type)
                                                    <option
                                                        value="{{ $type }}" {{isset($app_notification->android_type) && $app_notification->android_type == $type ? "selected" : ""}}>{{ $type }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    <i class="form-group__bar"></i>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="label">Description</label>
                                    <input type="text" name="description" class="form-control"
                                           value="{{!empty($app_notification) ? $app_notification->description : ""}}"/>
                                    <div class="invalid-feedback"></div>
                                    <i class="form-group__bar"></i>
                                </div>
                            </div>
                        <!-- <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label>Channel</label>
                                <div class="select">
                                    <select class="form-control" name="channel_id">
                                        <option default selected disabled>Select one of the following</option>
                                        @if (!empty ($channels))
                            @foreach ($channels as $channel)
                                <option value="{{ $channel["id"] }}" {{isset($app_notification->channel_id) && $app_notification->channel_id == $channel["id"] ? "selected" : ""}}>{{ $channel["name"] }}</option>
                                            @endforeach
                        @endif
                            </select>
                        </div>
                        <i class="form-group__bar"></i>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="form-group">
                        <label>Analytics Label</label>
                        <input type="text" name="analytics_label" class="form-control" value="{{!empty($app_notification) ? $app_notification->analytics_label : ""}}" />
                                <div class="invalid-feedback"></div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div> -->
                            <div class="col-12 col-sm-12">
                                <div class="form-group">
                                    <label class="label">Action URL</label>
                                    <input type="text" name="action_url" class="form-control"
                                           value="{{!empty($app_notification) ? $app_notification->action_url : ""}}"/>
                                    <div class="invalid-feedback"></div>
                                    <i class="form-group__bar"></i>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-row">
                                    <div class="col-auto">
                                        @if (!empty ($app_notification) && !empty ($app_notification->image))
                                            <img src="{{$app_notification->image}}" width="80" height="80"/>
                                        @endif
                                    </div>
                                    <div class="col-auto">
                                        <div class="form-group">
                                            <label>Image</label>
                                            <input type="file" name="image" accept="image/*"/>
                                            <i class="form-group__bar"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">

                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i>Scheduling</h4>
                        <div class="form-row" autocomplete="off">
                            <div class="col-12">
                                <nav>
                                    <div class="nav nav-tabs" id="scheduling-nav-tab" role="tablist">
                                        <a class="nav-item nav-link active" id="scheduling-nav-once-tab"
                                           data-toggle="tab" href="#scheduling-nav-once" role="tab"
                                           aria-controls="scheduling-nav-once" aria-selected="true">Now</a>
                                        <a class="nav-item nav-link" id="scheduling-nav-custom-tab" data-toggle="tab"
                                           href="#scheduling-nav-custom" role="tab"
                                           aria-controls="scheduling-nav-custom" aria-selected="false">Schedule for
                                            Later</a>
                                    </div>
                                </nav>

                                <div class="tab-content" id="nav-tabContent">
                                    <div class="tab-pane fade show active" id="scheduling-nav-once" role="tabpanel"
                                         aria-labelledby="scheduling-nav-once-tab">
                                        <div class="form-row">
                                            <div class="col-12">
                                                <p>The notification will be delivered as soon as you save this.</p>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="scheduling-nav-custom" role="tabpanel"
                                         aria-labelledby="scheduling-nav-custom-tab">
                                        <div class="form-row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="published_date">Date/Time</label>
                                                    <div class="select select2">
                                                        <input type="datetime-local" id="published_date"
                                                               name="published_date">
                                                    </div>
                                                    <i class="form-group__bar"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('web.app_notification._modal')
    </form>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            console.log($(".customer-search"))
            $(".customer-search").select2({
                dropdownParent: $('#exampleModal .modal-content'),
                minimumInputLength: 2,
                placeholder: "Type to search",
                ajax: {
                    url: '/search/customers',
                    dataType: "json",
                    processResults: data => {
                        data = $.map(data, function (obj) {
                            obj.id = obj.id;
                            obj.text = obj.name || obj.first_name + ' ' + obj.last_name;
                            return obj;
                        });

                        return {
                            results: data
                        };
                    },
                }
            });
        });
    </script>
@endpush

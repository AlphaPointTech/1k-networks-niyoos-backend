@extends('web.layouts.app')

@if(empty($ticket))
    @section('title', 'Create Ticket')
@else
    @section('title', 'Edit Ticket')
@endif

@section('content')

    <div class="content__inner">
        <form class="form" method="post"
              action="{{empty($ticket) ? route('web::ticket.store') : route('web::ticket.update', ['id' => $ticket->id])}}"
              data-destination="{{route('web::ticket.index')}}" autocomplete="off">
            @csrf

            @if (isset($ticket))
                <input type="hidden" value="{{$ticket->id}}" name="id"/>
            @endif
            <header class="content__title">
                <div class="d-flex justify-content-between align-items-end">
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{route('web::ticket.index')}}">Support Ticket</a></li>
                            @if(empty($ticket))
                                <li class="breadcrumb-item active">Create</li>
                            @else
                                <li class="breadcrumb-item active">{{$ticket->id}}</li>
                            @endif
                        </ol>
                        <h1 class="h2">{{empty($ticket) ? "Create Ticket"  : $ticket->name}} </h1>
                    </div>

                    <div class="mb-2">
                    </div>
                </div>
            </header>

            <div class="card">
                <div class="card-body h-75">
                    <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i> Ticket Details</h4>
                    <div class="row">
                        <div class="col-md-7">
                            <div class="form-row" autocomplete="off">
                                <div class="col-md-12">
                                    @if (!empty ($ticket))
                                        <div class="form-group">
                                            <span>Subject:</span>
                                            <h5 class="mt-1">{{ $ticket->subject }}</h5>
                                        </div>
                                    @else
                                        <div class="form-group">
                                            <label>Subject</label>
                                            <input type="text" class="form-control" name="subject"
                                                   placeholder="Enter Subject..."
                                                   value="{{isset($ticket) ? $ticket->subject: ""}}">
                                            <div class="invalid-feedback"></div>
                                            <i class="form-group__bar"></i>
                                        </div>
                                    @endif

                                    @if (!empty ($ticket))
                                        <div class="form-group">
                                            <span>Description:</span>
                                            <h6 class="mt-1">{{ $ticket->description }}</h6>
                                        </div>
                                    @else
                                        <div class="form-group">
                                            <label>Description</label>
                                            <input type="text" class="form-control" name="description"
                                                   placeholder="Enter description..."
                                                   value="{{isset($ticket) ? $ticket->description: ""}}">
                                            <div class="invalid-feedback"></div>
                                            <i class="form-group__bar"></i>
                                        </div>
                                    @endif
                                </div>

                                @if (!empty ($ticket) && !empty ($ticket->store))
                                    <div class="form-group mr-5">
                                        <span>Associated Store:</span>
                                        <h5 class="mt-1">{{ $ticket->store->name }}</h5>
                                    </div>
                                @else
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Associated Store</label>
                                            <select class="form-control store-search" name="store_id">
                                            </select>
                                            <div class="invalid-feedback"></div>
                                            <i class="form-group__bar"></i>
                                        </div>
                                    </div>
                                @endif

                                @if (!empty ($ticket) && !empty ($ticket->customer))
                                    <div class="form-group">
                                        <span>Associated Customer:</span>
                                        <h5 class="mb-0 mt-1"><b>{{ $ticket->customer->name }}</b></h5>
                                        <span>{{ $ticket->customer->mobile }} | {{ $ticket->customer->email }}</span>
                                    </div>
                                @else
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Associated Customer</label>
                                            <select class="form-control customer-search" name="customer_id">
                                            </select>
                                            <div class="invalid-feedback"></div>
                                            <i class="form-group__bar"></i>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-5  h-100">
                            @if($ticket->images->isNotEmpty())
                                <div class="row overflow-auto">
                                    @foreach($ticket->images as $image)
                                        <div class="col-4 mb-5 justify-content-center align-items-center d-flex">
                                            <img src="{{\App\Helpers\Image::getSrc($image)}}" class="w-100 d-block btn image-modal" data-src="{{\App\Helpers\Image::getSrc($image)}}" data-toggle="modal" data-target="#imageModal">
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="row no-gutters">

                        <div class="col-md-12">
                            <h5>Conversations</h5>
                        </div>

                        @if (!empty ($ticket->remarks))
                            @foreach ($ticket->remarks as $remark)
                                <div class="col-md-12 card p-3 pl-3 pr-3 mb-1">
                                    <span><span class="text-primary">{{ $remark->user->name }}</span> wrote:</span>
                                    <p class="mb-0"><b>{{$remark->remark}}</b></p>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>

            @if (!empty ($ticket->id))
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i> Reply</h4>
                        <div class="row no-gutters">
                            <div class="col-12">
                                <div class="row no-gutters">
                                    <div class="col-md-12 mb-3">
                                        <div class="form-group mb-0">
                                            <label>Remarks</label>
                                            <input type="text" class="form-control" name="remark"
                                                   placeholder="Enter remarks..."
                                                   value="{{isset($ticket) ? $ticket->remark: ""}}">
                                            <div class="invalid-feedback"></div>
                                            <i class="form-group__bar"></i>
                                        </div>
                                        <p class="pt-2">* This is internal note but maybe shown to the customer/user in
                                            future.</p>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Status</label>
                                            <div class="select">
                                                <select class="form-control" name="status">
                                                    <option disabled default selected>Select Status</option>
                                                    @if (!empty ($statuses))
                                                        @foreach ($statuses as $status)
                                                            <option
                                                                value="{{ $status }}" {{isset($ticket->status) && $ticket->status === $status ? "selected" : ""}}>{{$status}}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            <i class="form-group__bar"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="col-md-12">
                @if (!empty ($ticket))
                    <button type="submit" class="btn btn-primary">Update</button>
                @else
                    <button type="submit" class="btn btn-primary">Save</button>
                @endif
            </div>
        </form>
    </div>
@include('web.tickets.partials._image-modal')
@endsection

@push('scripts')
    <script>
        let imageModal = $('#imageModal');
        imageModal.on('show.bs.modal', function (e){
           let imgSrc = $(e.relatedTarget);
           imageModal.find('.modal-body #image').attr('src', imgSrc.data('src'));
        });
    </script>
@endpush


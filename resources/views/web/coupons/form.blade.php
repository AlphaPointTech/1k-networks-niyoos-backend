@extends('web.layouts.app')

@if(empty($component))
    @section('title', 'Create Coupon')
@else
    @section('title', 'Edit Coupon')
@endif

@section('content')
    <div class="content__inner">
        <header class="content__title">
            <div class="d-flex justify-content-between align-items-end">
                <div>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('web::coupons.index')}}">Coupons</a></li>

                        @if(empty($coupon))
                            <li class="breadcrumb-item active">Create</li>
                        @else
                            <li class="breadcrumb-item active">{{$coupon->id}}</li>
                        @endif
                    </ol>

                    <h1 class="h2">{{empty($coupon) ? "Create coupon"  : $coupon->name}} </h1>
                </div>
                <div class="mb-2">
                    <button type="submit" class="btn btn-primary btn--icon-text btn-p-xtra" data-action=".form-user"><i class="zmdi zmdi-floppy"></i>Save</button>
                </div>
            </div>
        </header>

        <div>
            <form class="form form-user" method="post"
                action="{{empty($coupon) ? route('web::coupons.store') : route('web::coupons.update')}}" autocomplete="off"
                data-destination="{{route('web::coupons.index')}}"
            >
            @csrf
                @if(isset($coupon))
                    <input type="hidden" value="{{$coupon->id}}" name="id" />
                @endif

                <div class="card">
                    <div class="card-body">
                        <div class="form-row" autocomplete="off">
                            <div class="col-12 mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_visible" name="is_visible" value="{{!empty($coupon) ? $coupon->is_visible : ''}}" @if(!empty($coupon) && $coupon->is_visible == 1) checked @endif />
                                    <label class="form-check-label" for="is_visible">
                                        Visible?
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label>Coupon Code</label>
                                    <input type="text" name="code" class="form-control" value="{{!empty($coupon) ? $coupon->code : ''}}" />
                                    <div class="invalid-feedback"></div>
                                    <i class="form-group__bar"></i>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="rule" class="col-form-label">Select Rule:</label>
                                    <select id="rule" class="form-control rule-search" name="rule_id" style="width:100%">
                                        @if (!empty ($coupon->rule))
                                            <option value="{{$coupon->rule->id}}" selected="selected">{{ $coupon->rule->name }}</option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('scripts')
    <script type="text/javascript">
        // - Change Input on off
        $(document).on('change', 'input[type=checkbox]', function() {
            this.value = this.checked ? 1 : 0;
        }).change();
    </script>
@endpush

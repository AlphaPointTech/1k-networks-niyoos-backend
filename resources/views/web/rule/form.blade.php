@extends('web.layouts.app')

@if(empty($rule))
    @section('title', 'Create Rule')
@else
    @section('title', 'Edit Rule')
@endif


@section('content')

<style>
    .select2-container .select2-selection--single
    {
        height:32px !important;
    }
</style>

    <div class="content__inner">
        <ul class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item"><a href="{{route('web::rules.index')}}">Rules</a></li>
            <li class="breadcrumb-item active">{{empty($rule) ? 'Create' : $rule->id}}</li>
        </ul>
        <h1 class="h2">{{!empty($rule) ? $rule->name : "Create Rule"}}</h1>

        <form class="form" method="POST"
              action="{{empty($rule) ? route('web::rules.store') : route('web::rules.detail.update', $rule->id)}}"
              data-destination="{{route('web::rules.index')}}">

            <div class="row mt-4">
                <div class="col-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i> Primary Information</h4>
                            <div class="col-12" id="card-basic">
                                <div class="form-group">
                                    <label>Type</label>
                                    <div class="form-inline">
                                        <div class="form-check">
                                            <input name="type" value="pricing" type="radio" class="form-check-input">
                                            <label class="form-check-label">Pricing</label>
                                        </div>
                                        <div class="form-check ml-5">
                                            <input name="type" value="product" type="radio" class="form-check-input">
                                            <label class="form-check-label">Product</label>
                                        </div>
                                        <div class="form-check ml-5">
                                            <input name="type" value="order" type="radio" class="form-check-input">
                                            <label class="form-check-label">Order</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="label">MODE [Cannot be changed after creation]</label>
                                    <select class="form-control" name="mode" {{empty($rule) ? '' : 'disabled'}}>
                                        <option value="auto" {{!empty($rule) && $rule->mode == "auto" ? 'selected' : ''}}>
                                            Auto</option>
                                        <option value="coupon" {{!empty($rule) && $rule->mode == "coupon" ? 'selected' : ''}}>
                                            Coupon</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="label">COUPON [Cannot be changed after creation. Only for mode - Coupon]</label>
                                    <input class="form-control" type="text" name="coupon" {{empty($rule) ? '' : 'readonly'}}
                                    value="{{!empty($rule) && $rule->mode == "coupon" ? $rule->coupons->first()->code : null}}" />
                                </div>
                                <div class="form-group">
                                    <label class="label">NAME</label>
                                    <input class="form-control" type="text" name="name"
                                           value="{{empty($rule) ? null : $rule->name}}" />
                                </div>
                                <div class="form-group">
                                    <label class="label">Description</label>
                                    <textarea type="number" class="form-control" name="description" rows="3">{{empty($rule) ? null : $rule->description}}</textarea>
                                </div>
                                <div class="row">
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label>Status</label>
                                            <select class="form-control" name="status">
                                                <option value="1" {{!empty($rule) && $rule->status == 1 ? 'selected' : ''}}>
                                                    Active</option>
                                                <option value="0" {{!empty($rule) && $rule->status == 0 ? 'selected' : ''}}>
                                                    Inactive</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label>Position</label>
                                            <input class="form-control" type="number" value="{{empty($rule) ? 1 : $rule->position}}" name="position">
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label>Last & Final Offer</label>
                                            <select class="form-control" name="stop">
                                                <option value="1"
                                                    {{!empty($rule) && $rule->stop == 1 ? 'selected' : ''}}>
                                                    Yes</option>
                                                <option value="0"
                                                    {{!empty($rule) && $rule->stop == 0 ? 'selected' : ''}}>
                                                    No</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label>Start at</label>
                                            <input class="form-control datetimepicker"
                                                   id="datetime-start"
                                                   type="text"
                                                   name="start_at"
                                                   readonly
                                                   value="{{empty($rule) ? (new DateTime())->format('d M, Y h:i A') : (new DateTime($rule->start_at))->format('d M, Y h:i A')}}"
                                            >
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label>End at</label>
                                            <input class="form-control datetimepicker"
                                                   id="datetime-end"
                                                   type="text"
                                                   name="end_at"
                                                   readonly
                                                   value="{{empty($rule) || empty($rule->end_at) ? null : (new DateTime($rule->end_at))->format('d M, Y h:i A')}}"
                                            >
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i> LIMITS</h4>
                            <div class="row">
                                <div class="col-6">
                                    <label class="label">Max usage per user</label>
                                    <input type="number" class="form-control" name="user_limit"
                                           value="{{empty($rule) ? null : $rule->user_limit}}" min="1" />
                                </div>
                                <div class="col-6">
                                    <label class="label">Max usage per device</label>
                                    <input type="number" class="form-control" name="device_limit"
                                           value="{{empty($rule) ? null : $rule->device_limit}}" min="1" />
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-6">
                                    <label class="label">Max usage per store</label>
                                    <input type="number" class="form-control" name="store_limit"
                                           value="{{empty($rule) ? null : $rule->store_limit}}" min="1" />
                                </div>
                                <div class="col-6">
                                    <label class="label">Max total usage</label>
                                    <input type="number" class="form-control" name="total_limit"
                                           value="{{empty($rule) ? null : $rule->total_limit}}" min="1" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mt-3">
                        <div class="card-body">
                            <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i> Terms</h4>
                            <textarea type="number" class="form-control" name="terms" rows="8">{{empty($rule) ? null : $rule->terms}}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div id="conditions">
                        <h4 class="card-title">WHEN [Condition]</h4>
                        <div class="expressions">

                        </div>
                        <div class="mt-5 text-center">
                            <button type="button" class="btn btn-sm btn-outline-secondary btn-expression">
                                <i class="fa fa-plus"></i> <span class="bold">AND</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body" id="action-card">
                    <h4 class="card-title"><i class="zmdi zmdi-fire mr-1"></i> DO [Action]</h4>
                    <div class="form-group">
                        <label>Offer</label>
                        <div class="form-inline">
                            <div class="form-check offer offer-product offer-order">
                                <input name="actions[0][type]" value="percentage" type="radio" class="form-check-input">
                                <label class="form-check-label">% Discount</label>
                            </div>
                            <div class="form-check ml-5 offer offer-product offer-order">
                                <input name="actions[0][type]" value="flat"  type="radio" class="form-check-input">
                                <label class="form-check-label">Flat discount</label>
                            </div>
                            <div class="form-check ml-5 offer offer-product">
                                <input name="actions[0][type]" value="flat_per_item"  type="radio" class="form-check-input">
                                <label class="form-check-label">Flat Per Item/Unit</label>
                            </div>
                            <div class="form-check ml-5 offer offer-pricing offer-product offer-order">
                                <input name="actions[0][type]" value="new_price" type="radio" class="form-check-input">
                                <label class="form-check-label">New Price</label>
                            </div>
                            <div class="form-check ml-5 offer offer-pricing">
                                <input name="actions[0][type]" value="margin_flat" type="radio" class="form-check-input">
                                <label class="form-check-label">Get a Flat Margin</label>
                            </div>
                            <div class="form-check ml-5 offer offer-pricing">
                                <input name="actions[0][type]" value="margin_percentage" type="radio" class="form-check-input">
                                <label class="form-check-label">Get a Percentage Margin</label>
                            </div>
                            <div class="form-check ml-5 offer offer-product offer-order">
                                <input name="actions[0][type]" value="free" type="radio" class="form-check-input">
                                <label class="form-check-label">Free Product / Buy X get Y</label>
                            </div>
                        </div>
                    </div>
                    <div id="action" class="mt-5"></div>
                </div>
            </div>

            <div class="text-right">
                <button type="submit" class="btn btn-primary">Save Rule</button>
            </div>
        </form>

    </div>

    @include('web.rule._expression')
    @include('web.rule._selectors')
    @include('web.rule._actions')

@endsection

@push('scripts')
    <script type="text/javascript" src="/js/plugins/datetimepicker/jquery.datetimepicker.full.js"></script>
    <link rel="stylesheet" href="/js/plugins/datetimepicker/jquery.datetimepicker.min.css">
    <script type="text/javascript">
        let ruleData = {type: "product"};
        let attributes = [];
        let actionData = {};
        @if(!empty($rule))
            ruleData = {!! $rule->toJson() !!};
            actionData = {!! $action->toJson() !!};
            attributes = {!! $attributes->toJson() !!};
        @endif
        $('.datetimepicker').datetimepicker({
            format:'d M, Y h:i A',
            autoclose: true,
            validateOnBlur: false
        });
    </script>
    <script type="text/javascript" src="{{mix('/js/rule.js', 'web')}}"></script>
@endpush

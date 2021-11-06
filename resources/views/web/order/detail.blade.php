@extends('web.layouts.app')

@section('title', 'Order Details')

@section('content')
<header class="content__title">
    <div class="d-flex justify-content-between align-items-end">
        <div>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item"><a href="{{route('web::orders.index')}}">Orders</a></li>
                <li class="breadcrumb-item">Detail</li>
            </ol>
            <div class="h2">
                {{$order->ref_id}}
            </div>
        </div>
        <div class="mb-2">
            @if($order->status == "hold")
            <div>
                <form class="form" method="get" action="{{route('web::orders.pending-status', ['id' => $order->id]) }}">
                    <button type="submit" class="btn btn-primary"> Move to Pending</button>
                </form>
            </div>
            @endif
            @if($order->canCancel())
            <div>
                <form class="form" method="get" action="{{route('web::orders.cancel', ['id' => $order->id]) }}">
                    <button type="submit" class="btn btn-danger"> Cancel Order </button>
                </form>
            </div>
            @endif
        </div>
    </div>
</header>
<div>
    <div class="row">
        <div class="col-12 col-sm-8">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i>&nbsp;Items ({{$order->items->count()}})</h4>
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Item</th>
                                <th>Status</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Discount</th>
                                <th class="text-sm-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                            <tr>
                                <td>
                                    <span>{{++$loop->index}}</span>
                                </td>
                                <td>
                                    <a href="{{route('web::products.edit', $item->product->id)}}" target="_blank">{{$item->product->name}}</a>
                                    @if(in_array("GASOIL",$item->product->tags->pluck('name')->toArray()))
                                    <i class="zmdi zmdi-ticket-star text-danger"></i>
                                    @endif
                                    @if($item->status == 'returned' && !empty($item->parent_id))
                                    <div>
                                        <small><a href="{{route('web::orders.view', $item->parentItem->order->id)}}" target="_blank">Against Item #{{$item->parentItem->id}}</a></small>
                                    </div>
                                    @endif
                                </td>
                                <td>{{$item->status}}</td>
                                <td>
                                    <div>
                                        {{$item->price}}
                                    </div>
                                    @if($item->original_price && $item->original_price != $item->price)
                                        <small>
                                            [{{$item->original_price}}]
                                        </small>
                                    @endif
                                </td>
                                <td>{{$item->quantity}}</td>
                                <td class="{{$item->discount > 0 ? "text-danger font-weight-bold" : ""}}">
                                    <span>{{$item->discount}}</span>
                                    @if($item->discount > 0)
                                    <small class="expand-discount-row pointer text-blue" data-id="{{ $item->id }}" style="cursor:pointer">View Breakup</small>
                                    @endif
                                </td>
                                <td class="text-sm-right">{{$item->total}}</td>
                            </tr>
                            @if($item->discount > 0)
                            <tr id="discount-row-{{$item->id}}" class="discount-row d-none p-5">
                                <td colspan="12">
                                        @foreach($item->discounts as $discount)
                                            <div class="pl-5">
                                                <i class="zmdi zmdi-label"></i>
                                                <span class="text-black">{{$discount->rule_id ? "Offer: ".$discount->rule->name : "Manual"}}</span>, Discount: <span class="text-red">{{$discount->value}}</span>
                                            </div>
                                        @endforeach
                                </td>
                            </tr>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                    <div class="row mt-4">
                        <div class="col-12 col-sm-6">
                            <div class="px-4 py-2">
                                <span class="font-weight-bold">Note:</span> {{$order->note ?? "none"}}
                            </div>
                            @if(!empty($order->cancellation_reason))
                            <div class="px-4 py-2">
                                <span class="font-weight-bold">Cancellation Reason:</span> {{$order->cancellation_reason}}
                            </div>
                            @endif
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="row text-sm-right px-4 py-2 font-weight-bolder">
                                <div class="col-6">
                                    Subtotal
                                </div>
                                <div class="col-6">
                                    {{$order->subtotal}}
                                </div>
                            </div>
                            <div class="row text-sm-right px-4 py-2 font-weight-bolder">
                                <div class="col-6">
                                    Tax
                                </div>
                                <div class="col-6">
                                    {{$order->tax}}
                                </div>
                            </div>
                            <div class="row text-sm-right px-4 py-2 font-weight-bolder">
                                <div class="col-6">
                                    Discount
                                </div>
                                <div class="col-6 text-danger">
                                    {{$order->discount}}
                                </div>
                            </div>
                            <div class="row text-sm-right px-4 py-2 font-weight-bolder">
                                <div class="col-6">
                                    Rounded (+/-)
                                </div>
                                <div class="col-6">
                                    {{$order->rounded}}
                                </div>
                            </div>
                            <div class="row text-sm-right px-4 py-2 font-weight-bolder">
                                <div class="col-6">
                                    Total
                                </div>
                                <div class="col-6 text-success">
                                    {{$order->total}}
                                </div>
                            </div>
                        </div>
                    </div>
                    @if($appliedRules->isNotEmpty())
                    <div class="row mt-4">
                        <div class="col-12 col-sm-6">
                            <div class="font-weight-bolder">
                                Applied Offers:
                            </div>
                            @foreach($appliedRules as $rule)
                            <div class="mt-2">
                                &bull; {{$rule}}
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>

        </div>

        <div class="col-12 col-sm-4">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><i class="zmdi zmdi-info mr-1"></i>&nbsp;Basic Info</h4>
                    <div class="row">
                        <dt class="col-12 col-sm-5">
                            Order Status
                        </dt>
                        <dd class="col-12 col-sm-7">
                            @if($order->status === "fulfilled")
                            <span class="badge badge-success badge-pill" style="padding: 4px 6px">Fulfilled</span>
                            @elseif($order->status === "pending")
                            <span class="badge badge-warning badge-pill" style="padding: 4px 6px">Pending</span>
                            @elseif($order->status === "pending_payment")
                            <span class="badge badge-warning badge-pill" style="padding: 4px 6px">Pending Payment</span>
                            @elseif($order->status === "confirmed")
                            <span class="badge badge-info badge-pill" style="padding: 4px 6px">Confirmed</span>
                            @elseif($order->status === "cancelled")
                            <span class="badge badge-danger badge-pill" style="padding: 4px 6px">Cancelled</span>
                            @endif
                        </dd>
                        <dt class="col-12 col-sm-5">
                            Store
                        </dt>
                        <dd class="col-12 col-sm-7">
                            {{$order->store->name}}
                        </dd>
                        @if(!empty($order->invoice_number))
                        <dt class="col-12 col-sm-5">
                            Invoice Number
                        </dt>
                        <dd class="col-12 col-sm-7">
                            {{$order->invoice_number}}
                        </dd>
                        @endif
                        @if(!empty($order->receipt_number))
                        <dt class="col-12 col-sm-5">
                            Receipt Number
                        </dt>
                        <dd class="col-12 col-sm-7">
                            {{$order->receipt_number}}
                        </dd>
                        <dt class="col-12 col-sm-5">
                            Shipping Mode
                        </dt>
                        <dd class="col-12 col-sm-7">
                            {{empty($order->shippingAddress) ? "Pickup" : "Delivery"}}
                        </dd>
                        @endif
                        <dt class="col-12 col-sm-5">
                            Created By
                        </dt>
                        <dd class="col-12 col-sm-7">
                            {{!empty($order->createdBy) ? $order->createdBy->name : "Customer"}}
                        </dd>
                    </div>
                </div>
            </div>
            @if($order->customer)
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><i class="zmdi zmdi-info mr-1"></i>&nbsp;Customer</h4>
                    <div class="row">
                        <dt class="col-12 col-sm-6">
                            Name
                        </dt>
                        <dd class="col-12 col-sm-6">
                            {{$order->customer->name}}
                        </dd>

                        <dt class="col-12 col-sm-6">
                            Mobile
                        </dt>
                        <dd class="col-12 col-sm-6">
                            {{$order->customer->mobile}}
                        </dd>

                        @if(!empty($order->shippingAddress))
                            <dt class="col-12 col-sm-6">
                                Address
                            </dt>
                            <dd class="col-12 col-sm-6">
                                {{$order->shippingAddress->address}}, {{$order->shippingAddress->city->name}}
                            </dd>
                            <dt class="col-12 col-sm-6">
                                Landmark
                            </dt>
                            <dd class="col-12 col-sm-6">
                                {{$order->shippingAddress->landmark}}
                            </dd>
                            <dt class="col-12 col-sm-6">
                                Pincode
                            </dt>
                            <dd class="col-12 col-sm-6">
                                {{$order->shippingAddress->pincode}}
                            </dd>
                            <dt class="col-12 col-sm-6">
                                Address Type
                            </dt>
                            <dd class="col-12 col-sm-6">
                                {{$order->shippingAddress->title}}
                            </dd>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><i class="zmdi zmdi-money-box mr-1"></i>&nbsp;Payments</h4>
                    <div class="row">
                        @foreach($order->payments as $payment)
                            <dt class="col-12 col-sm-6 text-uppercase">
                                <div>{{$payment->method}} {{$payment->value < 0 ? "(REFUND)" : ""}}</div>
                            </dt>
                            <dd class="col-12 col-sm-6">
                                <span class="mr-3">&#8377;{{abs($payment->value)}}</span>
                                <span class="badge {{$payment->status == "completed" ? "badge-success": "badge-danger"}}">{{$payment->status}}</span>
                            </dd>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><i class="zmdi zmdi-info mr-1"></i>&nbsp;Activity</h4>
                    <div class="row">
                        <dt class="col-12 col-sm-5">
                            Order At
                        </dt>
                        <dd class="col-12 col-sm-7">
                            {{$order->getLocalDate($order->ordered_at)}}
                        </dd>
                        @if (!empty ($order->invoiced_at))
                        <dt class="col-12 col-sm-5">
                            Invoiced At
                        </dt>
                        <dd class="col-12 col-sm-7">
                            {{$order->getLocalDate($order->invoiced_at)}}
                        </dd>
                        @endif
                        <dt class="col-12 col-sm-5">
                            Last Updated
                        </dt>
                        <dd class="col-12 col-sm-7">
                            {{($order->updated_at_local)}}
                        </dd>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push ('scripts')
    <script type="text/javascript">
        $(document).ready(function () {
            $(document).on('click', '.expand-discount-row', function () {
                const id = $(this).data('id'),
                      $element = $('#discount-row-' + id);

                if ($element.hasClass('d-none')) {
                    $(this).css({ "transform": "rotate(-180deg)" });
                    $element.removeClass('d-none');
                } else {
                    $(this).css({ "transform": "rotate(0deg)" });
                    $element.addClass('d-none');
                }
            });
        });
    </script>
@endpush

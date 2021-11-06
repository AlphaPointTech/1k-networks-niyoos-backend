@extends('web.layouts.app')

@section('title', 'Store Virtual Payments')

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('web::vpa.stores.index')}}">Virtual Accounts</a></li>
                    <li class="breadcrumb-item">Payments</li>
                </ol>
                <h2 class="h2">{{$store->name}}  </h2>
                <h2 class="h2">Account ID: {{$vpa}} </h2>
            </div>
        </div>
    </header>

    <div>
          <div class="margin-t-30">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i> Payments</h4>
                    <table class="table table-hover table-striped mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Payment ID</th>
                                <th>User VPA</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payments as $payment)
                            <tr>
                                <td>{{$loop->index+1}}</td>
                                <td>{{$payment['id']}}</td>
                                <td>{{$payment['vpa']}}</td>
                                <td>&#8377; {{number_format($payment['amount'] / 100.0 , 2)}}</td>
                                <td>{{$payment['status']}}</td>
                                <?php
                                    // $dt = new DateTime();
                                    // $dateTime = $dt->setTimestamp( $payment['created_at'] )->setTimezone('Asia/Kolkata')->format("Y-m-d H:m :s");
                                    $dateTime = \Carbon\Carbon::createFromTimestamp($payment['created_at'])->setTimezone('Asia/Kolkata')->toDateTimeString();
                                ?>
                                <td>{{$dateTime}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
          </div>
    </div>
@endsection

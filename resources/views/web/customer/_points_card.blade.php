@if(isset($customer->pointsDetail))
    <div class="card">
        <div class="card-body">
            <h4 class="card-title" style="display: inline-block"><i class="zmdi zmdi-layers mr-1"></i> Loyalty Points</h4>

            <div class="row quick-stats">
                <div class="col-sm-3">
                    <div class="quick-stats__item bg-success">
                        <div class="card-block">
                            <div class="quick-stats__info">
                                <h2 class="font-weight-bold">{{ $customer->pointsDetail->earned }}</h2>
                                <small>Earned</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="quick-stats__item bg-info">
                        <div class="card-block">
                            <div class="quick-stats__info">
                                <h2 class="font-weight-bold">{{ $customer->pointsDetail->redeemed }}</h2>
                                <small>Redeemed</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="quick-stats__item bg-danger">
                        <div class="card-block">
                            <div class="quick-stats__info">
                                <h2 class="font-weight-bold">{{ $customer->pointsDetail->expired }}</h2>
                                <small>Expired</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="quick-stats__item bg-blue-grey">
                        <div class="card-block">
                            <div class="quick-stats__info">
                                <h2 class="font-weight-bold">{{ $customer->pointsDetail->balance }}</h2>
                                <small>Balance</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <hr />

            <div class="mt-5">
                <h4 class="card-title" style="display: inline-block"><i class="zmdi zmdi-layers mr-1"></i> Transactions Summary</h4>
                <a href="{{route('web::customers.points', $customer->id)}}" class="btn btn-primary btn--icon-text btn-sm float-right">View All Points Transactions</a>

                <table class="table table-hover table-striped mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Order ID</th>
                            <th>Status</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Created At</th>
                            <th>Points</th>
                        </tr>
                    </thead>

                    <tbody>
                        @if (!empty ($customer->points))
                            @foreach ($customer->points as $point)
                                <tr>
                                    <td>{{$point->id}}</td>
                                    <td>{{$point->order_id}}</td>
                                    <td class="text-center">{{$point->status}}</td>
                                    <td class="text-center">{{$point->type}}</td>
                                    <td>{{$point->description}}</td>
                                    <td>{{$point->created_at}}</td>
                                    <td class="text-center {{$point->status === 1 ? 'text-green' : 'text-red'}}"><b>{{$point->status === 1 ? '+' : '-'}}{{$point->points}}</b></td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="">
                                    No transactions found.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
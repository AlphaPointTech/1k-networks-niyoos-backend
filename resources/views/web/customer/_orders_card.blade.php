<div class="card">
    <div class="card-body">
        <h4 class="card-title" style="display: inline-block"><i class="zmdi zmdi-layers mr-1"></i> Order History</h4>
        <a href="{{route('web::customers.orders', $customer->id)}}" class="btn btn-primary btn--icon-text btn-sm float-right">View All Orders History</a>
        <table class="table table-hover table-striped mb-0">
            <thead>
            <tr>
                <th>#</th>
                <th>Ref ID</th>
                <th>Invoice Number</th>
                <th>Store</th>
                <th>Total</th>
                <th>Status</th>
                <th>Ordered At</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($customer->orders as $order)
                <tr>
                    <td>{{$order->id}}</td>
                    <td class="text-capitalize">{{$order->ref_id}}</td>
                    <td class="text-capitalize">{{$order->invoice_number}}</td>
                    <td class="text-capitalize">
                        {{ $order->store->name }}
                    </td>
                    <td class="text-capitalize">{{$order->total}}</td>
                    <td class="text-capitalize">{{$order->status}}</td>
                    <td class="text-capitalize">{{$order->ordered_at}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
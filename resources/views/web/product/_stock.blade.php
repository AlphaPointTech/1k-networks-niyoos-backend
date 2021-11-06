<div class="card">
    <div class="card-body">
        <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i> Inventory</h4>
        <table class="table table-hover table-striped mb-0">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Store</th>
                    <th>Quantity</th>
                    <th>Batch Number</th>
                    <th>Expiry Date</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody>
                @foreach($product->inventories as $inventory)
                <tr>
                    <td>{{$inventory->id}}</td>
                    <td>{{$inventory->store->name}}</td>
                    <td>{{$inventory->quantity}}</td>
                    <td>{{$inventory->batch_number ?? "-"}}</td>
                    <td>{{$inventory->expiry_date ?? "-"}}</td>
                    <td>{{$inventory->created_at}}</td>
                    <td><button class="btn btn-secondary btn-sm">View Transactions</button></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

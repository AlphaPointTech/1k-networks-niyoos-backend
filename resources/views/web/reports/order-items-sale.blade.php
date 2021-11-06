@extends('web.layouts.app')

@section('title', 'Order Items Sale Details')

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">Order items sale report</li>
                </ol>
                <div class="h2">
                    Order items sale
                </div>
            </div>
            <div class="mb-2">
            </div>
        </div>
    </header>
    <div>
        <div class="row">
            <div class="col-12 col-sm-12">
                <div class="card">
                    <form class="" action="" method="get">
                    <div class="card-body bg-light mb-0 pb-0 shadow">
                        <div class="form-row">
                            <div class="form-group col-md-4 mb-0 pb-0">
                                <label>Select date range</label>
                                <div id="dateRangePicker">
                                    <input type="text" class="form-control">
                                    <i class="form-group__bar"></i>
                                </div>
                                <input value="{{$formData['start_date']}}" type="hidden" name="start_date">
                                <input value="{{$formData['end_date']}}" type="hidden" name="end_date">
                            </div>
                            <div class="form-group col-12 col-lg-3">
                                <label class="d-block">&nbsp;</label>
                                <button type="submit" class="btn btn-primary float-left">
                                    Load Statistics
                                </button>
                            </div>
                        </div>
                    </div>
                    </form>
                    <div class="card-body">
                        <h4 class="card-title border-bottom d-block pb-3"><i class="zmdi zmdi-layers mr-1"></i>Sales</h4>
                        <div class="table-responsive">
                            <table class="table-with-paging display table table-hover table-striped mb-0" id="orderItemMetricsTable">
                            <thead>
                            <tr>
                                <th>Order</th>
                                <th>Invoice</th>
                                <th>Date</th>
                                <th>Store</th>
                                <th>Product</th>
                                <th>HSN</th>
                                <th>Brand</th>
                                <th>Qty</th>
                                <th>MRP</th>
                                <th>Price</th>
                                <th>Discount</th>
                                <th>Tax</th>
                                <th>Subtotal</th>
                                <th>Total</th>
                                <th>Commission</th>
                                <th>Platform</th>
                                <th>Tag</th>
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <link rel="stylesheet" href="//cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>

    @include('plugins.daterangepicker')
    <script type="text/javascript">
        $(function() {
            let startDate = '{{$formData['start_date']}}';
            let endDate = '{{$formData['end_date']}}';
            let jsonRoute = "{!! $jsonRoute !!}";
            initDateRangePicker(startDate, endDate, $("#dateRangePicker"));

            const tableColumnsDef = [
                { "data": "ref_id", "name" : "ref_id", "searchable": "true", "orderable": "true" },
                { "data": "invoice_number", "name" : "invoice_number", "searchable": "true", "orderable": "true" },
                { "data": "date", "name" : "date", "searchable": "true", "orderable": "true" },
                { "data": "store_name", "name" : "store_name", "searchable": "false", "orderable": "true" },
                { "data": "product_name", "name" : "product_name" },
                { "data": "hsn", "name" : "hsn" },
                { "data": "brand_name", "name": "Brand" },
                { "data": "total_quantity", "name" : "total_quantity" },
                { "data": "mrp", "name" : "mrp" },
                { "data": "price", "name": "price" },
                { "data": "discount", "name": "discount" },
                { "data": "tax", "name": "tax" },
                { "data": "sub_total", "name": "sub_total" },
                { "data": "total", "name" : "total" },
                { "data": "total_commission", "name": "total_commission"},
                { "data": "platform", "name": "Platform", "searchable": "true"},
                { "data": "commission_tag", "name": "commission_tag"}
            ];

            $('#orderItemMetricsTable thead th').each(function() {
                const title = $('#orderItemMetricsTable thead th').eq($(this).index()).text();
                if(title == "Order" || title == "Invoice" || title == "Store" || title == "Date" || title == "Product" || title == "Tag")
                {
                    $(this).html('<input class="table_filter" name="'+title.toLowerCase()+'" type="text" placeholder="Search ' + title + '">');
                }
            });

            const orderItemMetricsTable = $("#orderItemMetricsTable").DataTable({
                "lengthMenu": [ 10, 25, 50, 75, 100 ],
                "processing": true,
                "serverSide": true,
                "order": [[ 1, "desc" ]],
                "bInfo" : true,
                "dom": 'BlftiprP',
                buttons: [
                    {
                        text: 'CSV Export',
                        className: 'btn btn-primary',
                        action: function() {
                            let filters = {
                                "start_date": '{{$formData['start_date']}}',
                                "end_date": '{{$formData['end_date']}}'
                            };
                            filters.columns = [];
                            $(".table_filter").each(function(i){
                                filters.columns.push(
                                    {
                                        "data": tableColumnsDef[i].name,
                                        "search": {
                                            "value": $(this).val()
                                        }
                                    }
                                );
                            });
                            filters.search = {
                                "value": $("input[type='search']").val()
                            };

                            const exportPath = "{{route('web::order-items.sales-report.csv')}}?"+$.param(filters);
                            window.open(exportPath, '_blank');
                        }
                    }
                ],
                "ajax": jsonRoute,
                "columns": tableColumnsDef,
                "columnDefs": [
                    {
                        targets: 0,
                        render: function ( data, type, row, meta ) {
                            if(type === 'display'){
                                data = '<a target="_blank" href="/orders/' + encodeURIComponent(row.order_id) + '">' + data + '</a>';
                            }
                            return data;
                        }
                    },
                    {
                        targets: 2,
                        render: function ( data, type, row, meta ) {
                            if(type === 'display'){
                                data = '<a target="_blank" href="/stores/' + encodeURIComponent(row.store_id) + '">' + data + '</a>';
                            }
                            return data;
                        }
                    },
                    {
                        targets: 3,
                        render: function ( data, type, row, meta ) {
                            if(type === 'display'){
                                data = '<a target="_blank" href="/products/' + encodeURIComponent(row.product_id) + '">' + data + '</a>';
                            }
                            return data;
                        }
                    }
                ]
            });


            orderItemMetricsTable.columns().eq(0).each(function(colIdx) {
                $('input', orderItemMetricsTable.column(colIdx).header()).on('keyup change', function() {
                    orderItemMetricsTable
                        .column(colIdx)
                        .search(this.value)
                        .draw();
                });

                $('input', orderItemMetricsTable.column(colIdx).header()).on('click', function(e) {
                    e.stopPropagation();
                });
            });
        });
    </script>
@endpush

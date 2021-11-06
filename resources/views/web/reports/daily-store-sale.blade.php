@extends('web.layouts.app')

@section('title', 'Daily Store Order Details')

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">Daily store sale</li>
                </ol>
                <div class="h2">
                    Daily Store Sale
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
                        <table class="table-with-paging display responsive nowrap table table-hover table-striped mb-0" id="storeMetricsTable">
                            <thead>
                            <tr>
                                <th>Date</th>
                                <th>Store</th>
                                <th>Sales</th>
                                <th>Orders</th>
                                <th>Customers</th>
                                <th>Avg.<br>order<br>size</th>
                                <th>Max<br>order</th>
                                <th>Min<br>order</th>
                                <th>First<br>order</th>
                                <th>Last<br>order</th>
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

@endsection

@push('scripts')
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <link rel="stylesheet" href="//cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.4/css/responsive.dataTables.min.css">
    <script src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>t>
    <script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>

    @include('plugins.daterangepicker')
    <script type="text/javascript">
        $(function() {
            let startDate = '{{$formData['start_date']}}';
            let endDate = '{{$formData['end_date']}}';
            let jsonRoute = "{!! $jsonRoute !!}";
            initDateRangePicker(startDate, endDate, $("#dateRangePicker"));

            const tableColumnsDef = [
                { "data": "date", "name" : "date", "searchable": "true", "orderable": "true" },
                { "data": "name", "name" : "name", "searchable": "true", "orderable": "true" },
                { "data": "total_amount", "name" : "total_sales", "searchable": "false", "orderable": "true" },
                { "data": "total_orders" },
                { "data": "total_customers" },
                { "data": "avg_basket_size" },
                { "data": "max_order_amount" },
                { "data": "min_order_amount" },
                { "data": "first_order_hours" },
                { "data": "last_order_hours" },
            ];

            $('#storeMetricsTable thead th').each(function() {
                const title = $('#storeMetricsTable thead th').eq($(this).index()).text();
                if(title == "Date" || title == "Store")
                {
                    $(this).html('<input class="table_filter" name="'+title.toLowerCase()+'" type="text" placeholder="Search ' + title + '">');
                }
            });

            const storeMetricsTable = $("#storeMetricsTable").DataTable({
                "processing": true,
                "serverSide": true,
                "order": [[ 0, "desc" ]],
                "bInfo" : true,
                "language": {
                    "search": "Filter"
                },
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
                            const exportPath = "{{route('web::store.sales-report.csv')}}?"+$.param(filters);
                            window.open(exportPath, '_blank');
                        }
                    }
                ],
                "ajax": jsonRoute,
                "columns": tableColumnsDef,
            });

            storeMetricsTable.columns().eq(0).each(function(colIdx) {
                $('input', storeMetricsTable.column(colIdx).header()).on('keyup change', function() {
                    storeMetricsTable
                        .column(colIdx)
                        .search(this.value)
                        .draw();
                });

                $('input', storeMetricsTable.column(colIdx).header()).on('click', function(e) {
                    e.stopPropagation();
                });
            });
        });
    </script>
@endpush

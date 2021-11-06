@extends('web.layouts.app')

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">Store sale</li>
                </ol>
                <div class="h2">
                    Store Sales
                </div>
            </div>
            <div class="mb-2">
            </div>
        </div>
    </header>
<div class="col-12">
    <div class="col-12 bg-white pt-4 px-4">
        <form class="" action="" method="get">
            <div class="row">
                    <div class="col-12 col-lg-3">
                        <div class="form-group">
                            <label>Select date range</label>
                            <div id="dateRangePicker">
                                <input type="text" class="form-control">
                                <i class="form-group__bar"></i>
                            </div>
                            <input value="{{$formData['start_date']}}" type="hidden" name="start_date">
                            <input value="{{$formData['end_date']}}" type="hidden" name="end_date">
                        </div>
                    </div>

                    <div class="col-12 col-lg-3">
                        <div class="form-group">
                            <label class="d-block">&nbsp;</label>
                            <button type="submit" class="btn btn-primary float-left">
                                Load Statistics
                            </button>
                        </div>
                    </div>
            </div>
        </form>
    </div>

    <div class="col-12 bg-white p-4 mt-4">
        <h4>Store Sales</h4>
        <hr>
        <div class="row">
            <div class="col-lg-12">
                <div class="box">
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
                        <table class="table" id="topStores">
                            <thead>
                            <tr class="border-bottom text-middle">
                                <th style="width: 10px">#</th>
                                <th>Store</th>
                                <th>Total Orders</th>
                                <th>Customers</th>
                                <th>Net Sales</th>
                                <th>MRP Sales</th>
                                <th>SP Sales</th>
                                <th>App Orders</th>
                                <th>App Sales</th>
                                <th>Promotions</th>
                                <th>Discount</th>
                                <th>Commission</th>
                                <th>Promotions %</th>
                                <th>Discount %</th>
                                <th>Commission %</th>
                                <th>Avg Order Size</th>
                                <th>Avg Basket Size</th>
                                <th>Online Payment</th>
                                <th>Loyalty Payment</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($store_info as $store)
                                <tr class="border-bottom">
                                    <td style="width: 10px">{{$loop->index + 1}}</td>
                                    <td>{{$store['store_name']}}</td>
                                    <td>{{$store['total_orders']}}</td>
                                    <td>{{$store['customers']}}</td>
                                    <td>{{number_format($store['net_sales'])}}</td>
                                    <td>{{number_format($store['mrp_sales'])}}</td>
                                    <td>{{number_format($store['sp_sales'])}}</td>
                                    <td>{{number_format($store['app_orders'])}}</td>
                                    <td>{{number_format($store['app_sales'])}}</td>
                                    <td>{{number_format($store['promotions'])}}</td>
                                    <td>{{number_format($store['discount'])}}</td>
                                    <td>{{number_format($store['commission'])}}</td>
                                    <td>{{number_format($store['promoPerc'], 2)}}%</td>
                                    <td>{{number_format($store['discountPerc'], 2)}}%</td>
                                    <td>{{number_format($store['commissionPerc'], 2)}}%</td>
                                    <td>{{number_format($store['avg_order_size'])}}</td>
                                    <td>{{number_format($store['avg_basket_size'])}}</td>
                                    <td>{{number_format($store['onlinePayment'])}}</td>
                                    <td>{{number_format($store['loyaltyPayment'])}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.box -->
            </div>
        </div>
    </div>
    {{-- <div class="col-sm-6 col-md-3">
      <a href="{{route('web::products.sync')}}">Test Sync</a>
    </div> --}}
</div>

@endsection

@push('scripts')
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <link rel="stylesheet" href="//cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    @include('plugins.daterangepicker')
    <script type="text/javascript">
        $(function() {
            let startDate = '{{$formData['start_date']}}';
            let endDate = '{{$formData['end_date']}}';
            initDateRangePicker(startDate, endDate, $("#dateRangePicker"));

            $("#storeList").select2();
            $("#topStores").DataTable({
                paging: false,
                bInfo : false,
                "language": {
                    "search": "Filter"
                }
            });
        });
    </script>
@endpush

    @extends('web.layouts.app')

@section('content')
<header class="content__title">
    <h1>Dashboard</h1>
    <div class="actions">
        <a href="{{route('web::store.sales-report')}}" class="btn btn-primary">
            <i class="mr-2 zmdi zmdi-trending-up"></i>
            Daily store sale
        </a>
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
                    <div class="col-12 col-lg-6">
                        <div class="form-group">
                            <label>Select Store</label>
                            <select name="stores[]" class="form-control" id="storeList" multiple>
                                @foreach($allStores as $store)
                                    <option @if(in_array($store['id'], $formData['stores'])) selected @endif value="{{$store['id']}}">{{$store['name']}}</option>
                                @endforeach
                            </select>
                            <i class="form-group__bar"></i>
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
    <div class="col-12 bg-white pt-4 px-4 mt-4">
        <h4>Overall Stats</h4>
        <div class="row quick-stats mt-4">
            @foreach($stats as $stat)
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="quick-stats__item {{$colors[array_rand($colors)]}} ">
                        <div class="quick-stats__info">
                            <h2 class="font-weight-bold">{!! $stat['value'] !!}</h2>
                            <small>{{$stat['title']}}</small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="col-12 bg-white pt-4 px-4 mt-4">
        <h4>App Stats</h4>
        <div class="row quick-stats mt-4">
            @foreach($stats_app as $stat)
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="quick-stats__item {{$colors[array_rand($colors)]}} ">
                        <div class="quick-stats__info">
                            <h2 class="font-weight-bold">{!! $stat['value'] !!}</h2>
                            <small>{{$stat['title']}}</small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>


{{--    <div class="col-12 bg-white p-4 mt-4" style="overflow-x: scroll">--}}
{{--        <h4>Store Sales</h4>--}}
{{--        <small class="text-danger">This data is being cached on 30 minutes interval. Click "LOAD STATISTICS" button on the top to refresh the results.</small>--}}
{{--        <hr>--}}
{{--        <div class="row">--}}
{{--            <div class="col-lg-12">--}}
{{--                <div class="box">--}}
{{--                    <!-- /.box-header -->--}}
{{--                    <div class="box-body no-padding">--}}
{{--                        <table class="table" id="topStores">--}}
{{--                            <thead>--}}
{{--                            <tr class="border-bottom text-middle">--}}
{{--                                <th style="width: 10px">#</th>--}}
{{--                                <th>Store</th>--}}
{{--                                <th>Total Orders</th>--}}
{{--                                <th>Customers</th>--}}
{{--                                <th>Net Sales</th>--}}
{{--                                <th>MRP Sales</th>--}}
{{--                                <th>SP Sales</th>--}}
{{--                                <th>App Orders</th>--}}
{{--                                <th>App Sales</th>--}}
{{--                                <th>Promotions</th>--}}
{{--                                <th>Discount</th>--}}
{{--                                <th>App Discount</th>--}}
{{--                                <th>PoS Discount</th>--}}
{{--                                <th>Commission</th>--}}
{{--                                <th>Promotions %</th>--}}
{{--                                <th>Discount %</th>--}}
{{--                                <th>Commission %</th>--}}
{{--                                <th>Avg Order Size</th>--}}
{{--                                <th>Avg Basket Size</th>--}}
{{--                                <th>Online Payment</th>--}}
{{--                                <th>Loyalty Payment</th>--}}
{{--                            </tr>--}}
{{--                            </thead>--}}
{{--                            <tbody>--}}
{{--                            @foreach($store_info as $store)--}}
{{--                                <tr class="border-bottom">--}}
{{--                                    <td style="width: 10px">{{$loop->index + 1}}</td>--}}
{{--                                    <td>{{$store['store_name']}}</td>--}}
{{--                                    <td>{{$store['total_orders']}}</td>--}}
{{--                                    <td>{{$store['customers']}}</td>--}}
{{--                                    <td>{{number_format($store['net_sales'])}}</td>--}}
{{--                                    <td>{{number_format($store['mrp_sales'])}}</td>--}}
{{--                                    <td>{{number_format($store['sp_sales'])}}</td>--}}
{{--                                    <td>{{number_format($store['app_orders'])}}</td>--}}
{{--                                    <td>{{number_format($store['app_sales'])}}</td>--}}
{{--                                    <td>{{number_format($store['promotions'])}}</td>--}}
{{--                                    <td>{{number_format($store['discount'])}}</td>--}}
{{--                                    <td>{{number_format($store['app_discount'])}}</td>--}}
{{--                                    <td>{{number_format($store['pos_discount'])}}</td>--}}
{{--                                    <td>{{number_format($store['commission'])}}</td>--}}
{{--                                    <td>{{number_format($store['promoPerc'], 2)}}%</td>--}}
{{--                                    <td>{{number_format($store['discountPerc'], 2)}}%</td>--}}
{{--                                    <td>{{number_format($store['commissionPerc'], 2)}}%</td>--}}
{{--                                    <td>{{number_format($store['avg_order_size'])}}</td>--}}
{{--                                    <td>{{number_format($store['avg_basket_size'])}}</td>--}}
{{--                                    <td>{{number_format($store['onlinePayment'])}}</td>--}}
{{--                                    <td>{{number_format($store['loyaltyPayment'])}}</td>--}}
{{--                                </tr>--}}
{{--                            @endforeach--}}
{{--                            </tbody>--}}
{{--                        </table>--}}
{{--                    </div>--}}
{{--                    <!-- /.box-body -->--}}
{{--                </div>--}}
{{--                <!-- /.box -->--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    <div class="col-12 bg-white p-4 mt-4">--}}
{{--        <h4>Top Stores</h4>--}}
{{--        <hr>--}}
{{--        <div class="row">--}}
{{--            <div class="col-lg-12">--}}
{{--                <div class="box">--}}
{{--                    <!-- /.box-header -->--}}
{{--                    <div class="box-body no-padding">--}}
{{--                        <table class="table" id="topStores">--}}
{{--                            <thead>--}}
{{--                            <tr class="border-bottom text-middle">--}}
{{--                                <th style="width: 10px">#</th>--}}
{{--                                <th>Store</th>--}}
{{--                                <th>Gross Sales</th>--}}
{{--                                <th>Total Orders</th>--}}
{{--                                <th>Customers</th>--}}
{{--                            </tr>--}}
{{--                            </thead>--}}
{{--                            <tbody>--}}
{{--                            @foreach($top_stores['top_stores'] as $topStore)--}}
{{--                                <tr class="border-bottom">--}}
{{--                                    <td style="width: 10px">{{$loop->index + 1}}</td>--}}
{{--                                    <td>{{$topStore['name']}}</td>--}}
{{--                                    <td class="text-right">{{number_format($topStore['total_sales'])}}</td>--}}
{{--                                    <td class="text-right">{{$topStore['total_orders']}}</td>--}}
{{--                                    <td class="text-right">{{$topStore['total_customers']}}</td>--}}
{{--                                </tr>--}}
{{--                            @endforeach--}}
{{--                            </tbody>--}}
{{--                        </table>--}}
{{--                    </div>--}}
{{--                    <!-- /.box-body -->--}}
{{--                </div>--}}
{{--                <!-- /.box -->--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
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
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.4/css/responsive.dataTables.min.css">
    <script src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>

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

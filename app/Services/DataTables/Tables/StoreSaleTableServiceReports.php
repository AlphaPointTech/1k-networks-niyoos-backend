<?php


namespace App\Services\DataTables\Tables;


use App\Helpers\DataTableHelper;
use App\Models\Order;
use App\Services\DataTables\DataTableJSReports;
use Illuminate\Support\Facades\DB;

class StoreSaleTableServiceReports extends DataTableJSReports
{
    public function count($startDate, $endDate, $filters = [], $globalFilter = null)
    {
        $allRows = DB::table(DB::raw("(select store_id FROM orders
                where convert_tz(invoiced_at, '+00:00', '+05:30') between '".$startDate."' and '".$endDate."'
                and status = 'fulfilled'
                group by DATE_FORMAT(convert_tz(invoiced_at, '+00:00', '+05:30'), '%Y-%m-%d'), store_id
            ) as a"))
            ->selectRaw('count(*) as total_rows')->first();

        $filters = DataTableHelper::getFiltersKeyValArray($filters);

        if(!empty($globalFilter) || !empty($filters))
        {
            $joinStatements = '';
            $whereStatements = '';

            if(!empty($globalFilter))
            {
                $whereStatements .= " and (s.name LIKe '%".$globalFilter."%' or convert_tz(o.invoiced_at, '+00:00', '+05:30') like '%".$globalFilter."%')";
                $joinStatements .= " left join stores as s on s.id = o.store_id";
            }
            elseif(!empty($filters))
            {
                foreach ($filters as $key=>$val) {
                    if($key == "date")
                    {
                        $whereStatements .= ' and convert_tz(invoiced_at, "+00:00", "+05:30") like "%'.$val.'%"';
                    }
                    elseif($key == "name")
                    {
                        $joinStatements .= " left join stores as s on s.id = o.store_id";
                        $whereStatements .= ' and s.name like "%'.$val.'%"';
                    }
                }
            }

            $filteredRows = DB::table(DB::raw("(select o.store_id FROM orders as o ".$joinStatements."
                where convert_tz(invoiced_at, '+00:00', '+05:30') between '".$startDate."' and '".$endDate."' ".$whereStatements."
                and o.status = 'fulfilled'
                group by o.store_id, DATE_FORMAT(o.invoiced_at, '%Y-%m-%d')
            ) as a"))
                ->selectRaw('count(*) as total_rows')->first();
        }
        else
        {
            $filteredRows = $allRows;
        }

        return array(
            "total_rows" => $allRows->total_rows,
            "filtered_rows" => $filteredRows->total_rows
        );
    }

    public function json($startDate, $endDate, $skip = 0, $take = 10, $filters = [], $order = [], $globalFilter = null)
    {
        $filters = DataTableHelper::getFiltersKeyValArray($filters);
        $orderBy = DataTableHelper::getSortingColumnAndDir($order, $this->columns());

        $query = Order::selectRaw('
            DATE_FORMAT(convert_tz(orders.invoiced_at,"+00:00", "+05:30"), "%Y-%m-%d") as date,
            stores.name as name,
            ROUND(sum(orders.total), 2) as total_amount,
            count(distinct orders.id) as total_orders,
            count(distinct orders.customer_id) as total_customers,
            ROUND((sum(orders.total) / count(distinct orders.id)), 2) as avg_basket_size,
            ROUND(max(orders.total), 2) as max_order_amount,
            ROUND(min(orders.total), 2) as min_order_amount,
            DATE_FORMAT(min(convert_tz(orders.invoiced_at,"+00:00", "+05:30")), "%H:%i") as first_order_hours,
            DATE_FORMAT(max(convert_tz(orders.invoiced_at,"+00:00", "+05:30")), "%H:%i") as last_order_hours
        ')
            ->join("stores as stores", "orders.store_id", "=", "stores.id")
            ->groupBy(
                'orders.store_id',
                DB::raw('DATE_FORMAT(convert_tz(orders.invoiced_at,"+00:00", "+05:30"), "%Y-%m-%d")')
            );

//        $query->whereRaw("orders.invoiced_at between '".$startDate."' and '".$endDate."'");
        $query->whereRaw('convert_tz(orders.invoiced_at, "+00:00", "+05:30") between "'.$startDate.'" and "'.$endDate.'"');
        $query->where('orders.status', 'fulfilled');

        if(!empty($globalFilter))
        {
            $query = $query->where(function($query) use ($globalFilter) {
                $query->where("stores.name", 'LIKE', '%'.$globalFilter.'%')
                    ->orWhere("orders.invoiced_at", 'LIKE', '%'.$globalFilter.'%');
            });
        }
        elseif(!empty($filters))
        {
            foreach ($filters as $key=>$val) {
                if($key == "date")
                {
                    $query->where("orders.invoiced_at", "LIKE", '%'.$val.'%');
                }
                elseif($key == "name")
                {
                    $query->where("stores.name", 'LIKE', '%'.$val.'%');
                }
            }
        }

        if(!empty($orderBy))
        {
            foreach ($orderBy as $field=>$direction) {
                $query->orderBy($field, $direction);
            }
        }
        else
        {
            $query->orderBy('date', 'desc');
        }

        if($take > 0) $query->skip($skip)->take($take);

        return $query->get();
    }

    public function columns()
    {
        return [
            'date', 'name', 'total_amount', 'total_orders', 'total_customers', 'avg_basket_size', 'max_order_amount',
            'min_order_amount', 'first_order_hours', 'last_order_hours'
        ];
    }
}

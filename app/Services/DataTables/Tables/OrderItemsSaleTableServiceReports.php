<?php


namespace App\Services\DataTables\Tables;


use App\Helpers\DataTableHelper;
use App\Services\DataTables\DataTableJSReports;
use Illuminate\Support\Facades\DB;

class OrderItemsSaleTableServiceReports extends DataTableJSReports
{
    public function count($startDate, $endDate, $filters = [], $globalFilter = null)
    {
        $filters = DataTableHelper::getFiltersKeyValArray($filters);

        $allRows = DB::table(DB::raw("(select oi.order_id, oi.product_id FROM order_items as oi, orders o
                    where oi.order_id = o.id and o.invoiced_at between '".$startDate."' and '".$endDate."'
                    and oi.status in ('fulfilled', 'returned')
                    group by oi.order_id, oi.product_id
                ) as a"))
            ->selectRaw('count(*) as total_rows')
            ->first();


        $joinStatements = "";
        $whereStatements = "";
        if(!empty($globalFilter))
        {
            // global filter
            $joinStatements .= " left join orders as o on oi.order_id = o.id";
            $joinStatements .= " left join stores as s on o.store_id = s.id";
            $joinStatements .= " left join products as p on p.id = oi.product_id";
            $joinStatements .= " left join commission_tag_product as cp on cp.product_id = oi.product_id";
            $joinStatements .= " left join commission_tags as ct on ct.id = cp.commission_tag_id";

            $whereStatements .= " and
                (s.name LIKe '%".$globalFilter."%'
                or o.ref_id LIKe '%".$globalFilter."%'
                or o.ordered_at LIKe '%".$globalFilter."%')
                or p.name LIKe '%".$globalFilter."%'
                or ct.name LIKe '%".$globalFilter."%'
            ";
        }
        else if(!empty($filters))
        {
            $joinStatements .= " left join orders as o on oi.order_id = o.id";
            foreach ($filters as $field=>$filter) {
                switch ($field)
                {
                    case "store_name":
                        $joinStatements .= " left join stores as s on o.store_id = s.id";
                        $whereStatements .= " and s.name LIKe '%".$filter."%' ";
                        break;
                    case "ref_id":
                        $whereStatements .= " and o.ref_id LIKe '%".$filter."%' ";
                        break;
                    case "product_name":
                        $joinStatements .= " left join products as p on p.id = oi.product_id";
                        $whereStatements .= " and p.name LIKe '%".$filter."%' ";
                        break;
                    case "date":
                        $whereStatements .= " and o.invoiced_at LIKe '%".$filter."%' ";
                        break;
                }
            }
        }

        if(!empty($globalFilter) || !empty($filters))
        {
            $filtered = DB::table(DB::raw("(select oi.order_id, oi.product_id FROM order_items as oi
                    ".$joinStatements."
                    where (o.invoiced_at between '".$startDate."' and '".$endDate."')
                    ".$whereStatements." and oi.status in ('fulfilled', 'returned')
                    group by oi.order_id, oi.product_id
                ) as a"))
                ->selectRaw('count(*) as total_rows')
                ->first();
        }
        else
        {
            $filtered = $allRows;
        }

        return array(
            "total_rows" => $allRows->total_rows,
            "filtered_rows" => $filtered->total_rows
        );
    }

    public function json($startDate, $endDate, $skip = 0, $take = 10, $filters = [], $orderBy = [], $globalFilter = null)
    {
        $filters = DataTableHelper::getFiltersKeyValArray($filters);
        $orderBy = DataTableHelper::getSortingColumnAndDir($orderBy, $this->columns());

        $fullSelect = '
                o.id as order_id,
                o.ref_id as ref_id,
                o.invoice_number as invoice_number,
                convert_tz(o.invoiced_at, "+00:00", "+05:30") as date,
                s.name as store_name,
                s.id as store_id,
                p.name as product_name,
                p.hsn_sac_code as hsn,
                p.mrp as mrp,
                p.price as price,
                b.name as brand_name,
                ROUND(sum(oi.quantity),2) as total_quantity,
                ROUND(sum(oi.subtotal),2) as sub_total,
                ROUND(sum(oi.tax),2) as tax,
                ROUND(sum(oi.discount),2) as discount,
                ROUND(sum(oi.total),2) as total,
                ROUND(sum(oc.commission),2) as total_commission,
                o.platform as platform,
                oi.product_id as product_id,
                ct.name as commission_tag,
                it.tax_percent as tax_rate,
                it.cgst as cgst,
                it.sgst as sgst,
                it.igst as igst,
                it.cess_rate as cess_rate,
                it.cess as cess
            ';

        $query = DB::table(DB::raw('order_items as oi'))
            ->selectRaw($fullSelect)
            ->leftJoin("orders as o", "oi.order_id", "=", "o.id")
            ->leftJoin("stores as s", "o.store_id", "=", "s.id")
            ->leftJoin("products as p", "oi.product_id", "=", "p.id")
            ->leftJoin("brands as b", "p.brand_id", "=", "b.id")
            ->leftJoin("commission_tag_product as cp", "cp.product_id", "=", "oi.product_id")
            ->leftJoin("commission_tags as ct", "ct.id", "=", "cp.commission_tag_id")
            ->leftJoin("order_item_commission as oc", "oi.id", "=", "oc.order_item_id")
            ->leftJoin(DB::raw("(select oit.order_item_id,
            ifnull(sum(if(oit.name LIKE '%GST',oit.percentage,0)),0) as tax_percent,
            ifnull(sum(if(oit.name = 'CGST',oit.value,0)),0) as cgst,
            ifnull(sum(if(oit.name = 'SGST',oit.value,0)),0) as sgst,
            ifnull(sum(if(oit.name = 'IGST',oit.value,0)),0) as igst,
            ifnull(sum(if(oit.name LIKE '%CESS',oit.percentage,0)),0) as cess_rate,
            ifnull(sum(if(oit.name = 'CESS',oit.value,0)),0) as cess
            from order_item_taxes oit
            group by oit.order_item_id
            ) it"), function($join) {
                $join->on('it.order_item_id', '=', 'oi.id');
            })
            ->whereIn('oi.status', ['fulfilled', 'returned'])
            ->whereRaw('convert_tz(o.invoiced_at, "+00:00", "+05:30") between "'.$startDate.'" and "'.$endDate.'"');
//            ->whereRaw("o.invoiced_at between '" . $startDate . "' and '" . $endDate . "'");


        if (!empty($globalFilter))
        {
            $query = $query->where(function($query) use ($globalFilter) {
                $query->where("s.name", 'LIKE', '%'.$globalFilter.'%')
                    ->orWhere("o.ref_id", 'LIKE', '%'.$globalFilter.'%')
                    ->orWhere("p.name", 'LIKE', '%'.$globalFilter.'%')
                    ->orWhere("o.ordered_at", 'LIKE', '%'.$globalFilter.'%')
                    ->orWhere("ct.name", 'LIKE', '%'.$globalFilter.'%');
            });
        }
        else
        {
            foreach ($filters as $field=>$filter) {
                switch ($field)
                {
                    case "store_name":
                        $query->where("s.name", 'LIKE', '%'.$filter.'%');
                        break;
                    case "ref_id":
                        $query->where("o.ref_id", 'LIKE', '%'.$filter.'%');
                        break;
                    case "product_name":
                        $query->where("p.name", 'LIKE', '%'.$filter.'%');
                        break;
                    case "date":
                        $query->where("o.invoiced_at", 'LIKE', '%'.$filter.'%');
                        break;
                    case "commission_tag":
                        $query->where("ct.name", 'LIKE', '%'.$filter.'%');
                        break;
                }
            }
        }

        if(!empty($orderBy))
        {
            foreach ($orderBy as $field=>$direction) {
                $query->orderBy($field, $direction);
            }
        }

        $query->groupBy('oi.order_id', 'oi.product_id', 'cp.commission_tag_id');

        if($take > 0) $query->skip($skip)->take($take);

        return $query->get();
    }

    public function columns()
    {
        return array(
            "ref_id", "invoice_number", "date", "store_name", "product_name", "hsn", "brand_name", "total_quantity", "mrp", "price",
            "discount", "tax", "sub_total", "total", "total_commission", "platform", "commission_tag", "product_id"
        );
    }
}

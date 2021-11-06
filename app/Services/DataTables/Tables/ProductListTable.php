<?php


namespace App\Services\DataTables\Tables;


use App\Helpers\DataTableHelper;
use App\Models\Product;
use App\Services\DataTables\DataTableJSTables;

class ProductListTable extends DataTableJSTables
{
    public function count($filters = [], $globalFilter = null)
    {
        $query = $this->getProductsQuery($filters, $globalFilter);
        return [
            'total_rows' => Product::count(),
            'filtered_rows' => $query->count()
        ];
    }

    public function json($skip = 0, $take = 10, $filters = [], $order = [], $globalFilter = null)
    {
        $query = $this->getProductsQuery($filters, $globalFilter);

        if($take > 0)
        {
            $query->skip($skip)->take($take);
        }

        return $query->get();
    }

    public function columns()
    {
        return ['id', 'name', 'brand', 'category', 'hsn', 'uom', 'barcode', 'mrp', 'tax', 'nt_id', 'status'];
    }

    private function getProductsQuery($filters = [], $globalFilter = null)
    {
        $query = Product::with(['brand', 'taxGroup', 'category', 'ntId', 'commissionTags']);
        $filters = DataTableHelper::getFiltersKeyValArray($filters);

        if(!empty($globalFilter))
        {
            $query = $query->where('name', 'LIKE', '%'.$globalFilter.'%');
            $query = $query->orWhere('barcode', 'LIKE', '%'.$globalFilter.'%');
            $query = $query->orWhereHas('brand', function($bQuery) use ($globalFilter) {
                return $bQuery->where('name', 'LIKE', '%'.$globalFilter.'%');
            });
            $query = $query->orWhereHas('category', function($bQuery) use ($globalFilter) {
                return $bQuery->where('name', 'LIKE', '%'.$globalFilter.'%');
            });
            $query = $query->WhereHas('ntId', function($bQuery) use ($globalFilter) {
                return $bQuery->where('vendor_product_identifier', 'LIKE', '%'.$globalFilter.'%');
            });
        }
        elseif(!empty($filters))
        {
            foreach ($filters as $key=>$val) {
                if($key == "brand.name")
                {
                    $query->WhereHas('brand', function($bQuery) use ($val) {
                        return $bQuery->where('name', 'LIKE', '%'.$val.'%');
                    });
                }
                elseif($key == "category.name")
                {
                    $query->WhereHas('category', function($bQuery) use ($val) {
                        return $bQuery->where('name', 'LIKE', '%'.$val.'%');
                    });
                }
                elseif($key == "nt_id.vendor_product_identifier")
                {
                    $query->WhereHas('ntId', function($bQuery) use ($val) {
                        return $bQuery->where('vendor_product_identifier', 'LIKE', '%'.$val.'%');
                    });
                }
                elseif($key == "commission_tags[0].name")
                {
                    $query->WhereHas('commissionTags', function($bQuery) use ($val) {
                        return $bQuery->where('name', 'LIKE', '%'.$val.'%');
                    });
                }
                else
                {
                    $query->where($key, 'LIKE', '%'.$val.'%');
                }
            }
        }

        return $query;
    }
}

<?php
namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\Product;

class ProductGrid extends BaseGrid
{
    protected function setGrid(Grid $grid)
    {
        $grid->setName('product-grid');
        $grid->addColumn("id")->setSortable();
        $grid->addColumn("name")->setSearchFilter();
        $grid->addColumn("brand.name","Brand")->setSearchFilter();
        $grid->addColumn("category.name","Category")->setSearchFilter();
        $grid->addColumn("hsn_sac_code", "HSN/SAC")->setSearchFilter();
        $grid->addColumn("uom", "UOM")->setSearchFilter();
        $grid->addColumn("barcode")->setSearchFilter();
        $grid->addColumn("mrp","MRP")->setSearchFilter();
        $grid->addColumn("taxGroup.name","Tax")->setSearchFilter();
        $grid->addColumn("nt_id")->setSearchFilter()->setCallback(function ($val, $dp) {
            $query = $dp->getSrc();
            $vendor = !empty($query->vendors) ? $query->vendors->where('pivot.vendor_id', '1')->first() : null;
            return !empty($vendor) ? $vendor->pivot->vendor_product_identifier : '';
        })->setFilteringFunc(function ($val, $dp) {
            $query = $dp->getBuilder();
            $query->whereHas('vendors', function ($q) use ($val) {
              $q->where('vendor_product_identifier', $val)->where('vendor_id',1);
            });
        });
        $grid->addColumn("status")->setBooleanFilter("Active", "Inactive");
        $grid->addColumn("view", "Action")->setLink(route('web::products.edit', ['id' => '%s']), ['id'], 'btn btn-sm  btn-secondary', 'view');
        return $grid;
    }

    protected function getQuery()
    {
        return Product::with('brand','category','taxGroup', 'vendors');
    }
}

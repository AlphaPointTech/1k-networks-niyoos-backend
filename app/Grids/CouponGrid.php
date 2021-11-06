<?php
namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\Coupon;

class CouponGrid extends BaseGrid
{
    protected function setGrid(Grid $grid)
    {
        $grid->setName('coupon-grid');
        $grid->addColumn("id");
        $grid->addColumn("code", "Coupon Code")->setSearchFilter();
        $grid->addColumn("rule.name", "Rule")->setSearchFilter();
        $grid->addColumn("activates_at")->isDate();
        $grid->addColumn("expires_at")->isDate();
        // $grid->addColumn("is_visible", "Visible")->setBooleanFilter('Yes', 'No');
        $grid->addColumn("view", "Visibility")->setCallback(function ($val, $dp) {
            $coupon = $dp->getSrc();
            return "<label class='switch'><input name='coupon-visibility' type='checkbox' data-id='$coupon->id' ". ($coupon->is_visible == 1 ? 'checked' : '') ."><span class='slider'></span></label>";
        });
        return $grid;
    }

    protected function getQuery()
    {
        return Coupon::with('rule');
    }
}

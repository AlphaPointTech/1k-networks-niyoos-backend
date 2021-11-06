<?php
namespace App\Http\Composers\Web;

use Illuminate\View\View;
use App\Models\Store;

class MasterViewComposer
{
    public function compose(View $view)
    {
        //TODO: get stores basis user permissions
        $stores = Store::get();
        $view->with('stores', $stores);
    }
}

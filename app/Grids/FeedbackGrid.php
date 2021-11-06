<?php
namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\Feedback;
use App\Models\Customer;

class FeedbackGrid extends BaseGrid
{
    protected function setGrid(Grid $grid)
    {
        $grid->setName('feedback-grid');
        $grid->setDefaultSort(['created_at' => 'desc']);
        $grid->addColumn("id")->setSearchFilter()->setSortable();
        $grid->addColumn('creator.name', 'created By')->setSearchFilter()->setFilteringFunc(function ($val, $dp) {
            $query = $dp->getBuilder();
            $query->whereHasMorph('creator', '*', function ($query, $type) use ($val) {
                if ($type == Customer::class) {
                    $query->where('first_name', 'like', "$val%")
                          ->orWhere('last_name', 'like', "$val%");
                } else {
                    $query->where('name', 'like', "%$val%");
                }
            });
        });
        $grid->addColumn('creator.mobile', 'mobile')->setSearchFilter()->setFilteringFunc(function ($val, $dp) {
            $query = $dp->getBuilder();
            $query->whereHasMorph('creator', '*', function ($query, $type) use ($val) {
                if ($type == Customer::class) {
                  $query->where('mobile', 'like', "%$val%");
                } else {
                  $query->where('mobile', 'like', "%$val%");
                }
            });
        });
        $grid->addColumn("type")->setSearchFilter()->setCallback(function ($var, $row) {
            $type = $row->getSrc()->type;
            return ($type == 'product_request') ? 'Product Request' : 'Feedback';
        });
        $grid->addColumn("rating")->setSearchFilter()->setCallback(function ($var, $row) {
            $feedback = $row->getSrc()->feedback;
            $feedback = json_decode($feedback);
            return !empty($feedback->rating) ? $feedback->rating : '';
        });
        $grid->addColumn("description")->setSearchFilter()->setCallback(function ($var, $row) {
            $feedback = $row->getSrc()->feedback;
            $feedback = json_decode($feedback);
            if (!empty($feedback->product_name)) {
                return $feedback->product_name;
            }
            return !empty($feedback->review) ? $feedback->review : '';
        });
        $grid->addColumn('created_at','created at')->setSortable();
        // $grid->addColumn("view", "Action")->setLink(route('web::customers.profile', ['id' => '%s']), ['id'], 'btn btn-sm  btn-secondary', 'view');
        return $grid;
    }

    protected function getQuery()
    {
        return Feedback::with('creator');
    }
}

<?php

namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\AppNotification;
use Carbon\Carbon;
use DateTimeZone;

class AppNotificationGrid extends BaseGrid
{

    protected function setGrid(Grid $grid)
    {
        $grid->setName('app-notification-grid');
        $grid->addColumn("id")->setSortable();
        $grid->addColumn("name")->setSearchFilter();
        $grid->addColumn("title")->setSearchFilter();
        $grid->addColumn("status")->setBooleanFilter("active", "inactive");
        $grid->addColumn("sent")->setBooleanFilter("true", "false");
        $grid->addColumn("published_date")->setSortable()->isDate('d M, Y \a\t h:i A', new DateTimeZone("Asia/Kolkata"));
        $grid->addColumn("edit", "Action")->setCallback(function ($val, $dp) {
            $row = $dp->getSrc();
            // dd($row);
            if ($row->published_date > Carbon::now() || $row->status === 0) {
                return "<a href=" . route('web::app-notifications.edit', ['id' => $row->id]) . " class='btn btn-sm btn-secondary'>Edit</a>";
            }

            return null;
        });
        return $grid;
    }

    protected function getQuery()
    {
        return AppNotification::query();
    }
}

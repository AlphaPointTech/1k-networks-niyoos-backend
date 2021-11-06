<?php
namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\Importer;

class ImporterGrid extends BaseGrid
{
    protected function setGrid(Grid $grid)
    {
		$grid->setName("importer_actions");

		$grid->addColumn("id");
		$grid->addColumn("type")->setSearchFilter();
        $grid->addColumn("input")->setLink(asset("importer/%s"), ["input"]);
		$grid->addColumn("output")->setLink(asset("importer/%s"), ["output"]);
		$grid->addColumn("users.name", "User")->setSearchFilter();
        $grid->addColumn("status")->setSelectFilter();
        $grid->addColumn("created_at", "Date")->setCallback(function ($val, $dp) {
                return $dp->getSrc()->created_at_local;
        });

        return $grid;
    }

    protected function getQuery()
    {
        return Importer::with('users');
    }
}

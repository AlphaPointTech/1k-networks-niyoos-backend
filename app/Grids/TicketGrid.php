<?php
namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\Ticket;

class TicketGrid extends BaseGrid
{   
    protected function setGrid(Grid $grid)
    {
        $grid->setName('ticket-grid');
        $grid->addColumn("id")->setSortable();
        $grid->addColumn("status")->setSelectFilter($this->getTicketStatusOptions());
        $grid->addColumn("subject")->setSearchFilter();
        $grid->addColumn("customer.name", "Customer")->setSearchFilter()->setFilteringFunc(function ($val, $dp) {
            $query = $dp->getBuilder();
            $query->whereHas('customer', function ($query) use ($val) {
                $query->where('first_name', 'like', "$val%")
                      ->orWhere('last_name', 'like', "$val%");
            });
        });;
        $grid->addColumn("store.name", "Related Store")->setSearchFilter();
        $grid->addColumn("created_at")->isDate();
        $grid->addColumn("view", "Edit")->setLink(route('web::ticket.form', ['id' => '%s']), ['id'], 'btn btn-sm btn-secondary', 'Edit');
        return $grid;
    }

    protected function getQuery()
    {
        return Ticket::with('customer', 'store');
    }
     private function getTicketStatusOptions()
    {
        return Ticket::getConstants("STATUS");
    }
}

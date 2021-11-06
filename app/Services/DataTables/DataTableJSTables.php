<?php


namespace App\Services\DataTables;


abstract class DataTableJSTables
{
    abstract function count($filters = [], $globalFilter = null);
    abstract function json($skip = 0, $take = 10, $filters = [], $order = [], $globalFilter = null);
    abstract function columns();
}

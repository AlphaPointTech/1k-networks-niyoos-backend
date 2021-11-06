<?php


namespace App\Services\DataTables;


abstract class DataTableJSReports
{
    abstract function count($startDate, $endDate, $filters = [], $globalFilter = null);
    abstract function json($startDate, $endDate, $skip = 0, $take = 10, $filters = [], $orderBy = [], $globalFilter = null);
    abstract function columns();
}

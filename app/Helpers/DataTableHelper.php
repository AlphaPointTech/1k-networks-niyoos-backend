<?php


namespace App\Helpers;


class DataTableHelper
{
    public static function getFiltersKeyValArray($columns = [])
    {
        $filters = [];
        foreach ($columns as $relevantColumn) {
            if(!empty($relevantColumn['search']['value']))
            {
                $filters[$relevantColumn['data']] = $relevantColumn['search']['value'];
            }
        }

        return $filters;
    }

    public static function getSortingColumnAndDir($order = [], $columns)
    {
        foreach ($order as $item) {
            $col = $columns[$item['column']];
            $dir = $item['dir'];
            return [$col => $dir];
        }

        return null;
    }
}

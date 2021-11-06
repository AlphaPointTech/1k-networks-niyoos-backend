<?php


namespace App\Queries;


trait StoresQueries
{
    public static function getActiveStoreList()
    {
        return self::WithoutTestStores()->active()->get();
    }

    public static function getStoreById($id)
    {
        return self::find($id);
    }
}

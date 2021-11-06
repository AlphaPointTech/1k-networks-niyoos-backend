<?php

namespace App\Services\RapidCart;

use Illuminate\Http\Request;

class MetaDto
{
    public string $deviceId;

    public static function from(Request $request)
    {
        $object = new self;
        $object->deviceId = $request->device_id;
        return $object;
    }
}

<?php

namespace App\Services\FluidOrder\Dtos;

use Illuminate\Http\Request;
use App\Models\Model;

class OrderMetaDto
{
    public ?string $deviceId;
    public ?float $latitude;
    public ?float $longitude;

    public static function create(Request $request)
    {
        $object = new self;
        $object->deviceId = $request->device_id;
        $object->latitude = $request->latitude;
        $object->longitude = $request->longitude;
        return $object;
    }
}

<?php

namespace App\Services\CoinMaster\Dtos;

use App\Models\Model;

class PointDto
{
    public string $customerId;
    public int $points;
    public Model $source;
    public string $category;
}

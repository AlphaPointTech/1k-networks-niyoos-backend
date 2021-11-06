<?php


namespace App\Http\Controllers\Api\Customer\V1;


use App\Http\Controllers\Controller;
use App\Services\Games\ScanGame\ScanGameService;
use Illuminate\Http\Request;

class ScanGameController extends Controller
{
    public function levels(Request $request, ScanGameService $service)
    {
        $service->generateLevels();
        return $service->fetchGames($request);
    }

    public function start($id, Request $request, ScanGameService $service)
    {
        return $service->startGame($id, $request);
    }

    public function end($id, Request $request, ScanGameService $service)
    {
        return $service->endGame($id, $request);
    }
}

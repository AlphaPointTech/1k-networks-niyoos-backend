<?php

namespace App\Http\Controllers\Api\Agent\V1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Agent\V1\StockAudit\StartRequest;
use App\Http\Resources\Api\Agent\V1\StockAuditResource;
use App\Models\StockAudit;
use App\Services\StockAuditService;

class StockAuditController extends Controller
{
    public function start(StartRequest $request, StockAuditService $service)
    {
        $audit = $service->create($request);
        return new StockAuditResource($audit);
    }

    public function end()
    {
    }

}

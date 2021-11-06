<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Chain\UpdateRequest;
use App\Models\Chain;
use App\Services\ChainService;
use Illuminate\Http\Request;

class ChainController extends Controller
{
    public function index(Request $request)
    {
        $chain = Chain::findOrFail($request->chain_id);
        return view('web.chain.index', compact('chain'));
    }

    public function update(UpdateRequest $request, ChainService $service)
    {
        $chain = $service->update($request);
        $chain['message'] = "Chain Profile Updated!";
        return response()->json($chain);
    }
}

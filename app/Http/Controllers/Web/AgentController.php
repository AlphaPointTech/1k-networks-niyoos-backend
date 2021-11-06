<?php

namespace App\Http\Controllers\Web;

use App\Grids\AgentGrid;
use App\Http\Controllers\Controller;
use App\Services\AgentService;
use Illuminate\Http\Request;
use App\Models\Agent;
use App\Http\Requests\Web\Agent as AgentRequest;

class AgentController extends Controller
{
    public function index(Request $request)
    {
        $grid = AgentGrid::get();
        if ($request->ajax()) {
            return $grid;
        }
        return view('web.agents.index', [
            'grid' => $grid
        ]);
    }

    public function create()
    {

        $types = Agent::getConstants('TYPE');
        return view('web.agents.form', compact('types'));
    }

    public function edit($id)
    {

        $agent = Agent::find($id);
        abort_if(empty($agent), 404);
        $types = Agent::getConstants('TYPE');
        return view('web.agents.form', [
            'agent' => $agent,
        ], compact('types'));
    }

    public function store(AgentRequest\StoreRequest $request, AgentService $agentService)
    {
        $agent = $agentService->create($request);
        $agent['message'] = "Agent Created!";
        return response()->json($agent);
    }

    public function update(AgentRequest\UpdateRequest $request, AgentService $agentService)
    {
        $agent = $agentService->update($request);
        $agent['message'] = "Agent Updated!";
        return response()->json($agent);
    }

    public function delete(AgentRequest\DeleteRequest $request,AgentService $agentService)
    {
        $agentService->delete($request);
        return redirect()->route('web::agents.index');
    }
}

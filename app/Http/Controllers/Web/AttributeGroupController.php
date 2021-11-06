<?php

namespace App\Http\Controllers\Web;

use App\Exceptions\ServiceException;
use App\Grids\AttributeGroupGrid;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\AttributeGroup\StoreRequest;
use App\Http\Requests\Web\AttributeGroup\UpdateRequest;
use App\Services\AttributeGroupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttributeGroupController extends Controller
{
    public function index(Request $request)
    {
        $grid = AttributeGroupGrid::get();
        if($request->ajax()){
            return $grid;
        }
        return view('web.store.attribute-group.index', compact('grid'));
    }

    public function store(StoreRequest $request, AttributeGroupService $service): JsonResponse
    {
        $attributeGroup = $service->create($request);
        $attributeGroup['message'] = "Attribute Group Created!";
        return response()->json($attributeGroup);
    }

    public function update(UpdateRequest $request, AttributeGroupService $service): JsonResponse
    {
        try {
            $attributeGroup = $service->update($request);
        } catch (ServiceException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }
        $attributeGroup['message'] = 'Attribute Group Updated!';
        return response()->json($attributeGroup);
    }
}

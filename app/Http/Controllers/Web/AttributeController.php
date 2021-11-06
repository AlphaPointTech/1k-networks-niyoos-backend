<?php

namespace App\Http\Controllers\Web;

use App\Exceptions\ServiceException;
use App\Grids\AttributeGrid;
use App\Http\Controllers\Controller;
use App\Models\AttributeGroup;
use App\Services\AttributeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttributeController extends Controller
{
    public function index($id, Request $request)
    {
        $attributeGroup = AttributeGroup::find($id);
        abort_if(empty($attributeGroup), 404);
        $grid = AttributeGrid::get(['id' => $id]);
        if ($request->ajax()) {
            return $grid;
        }
        return view('web.store.attribute-group.attribute.index', compact('grid', 'attributeGroup'));
    }

    public function store(Request $request, AttributeService $attributeService): JsonResponse
    {
        $attribute = $attributeService->create($request);
        $attribute['message'] = 'Attribute Saved!';
        return response()->json($attribute);
    }

    public function update(Request $request, AttributeService $attributeService): JsonResponse
    {
        try {
            $attribute = $attributeService->update($request);
        } catch (ServiceException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }
        $attribute['message'] = 'Attribute Updated!';
        return response()->json($attribute);
    }

    public function updateStatus(Request $request, AttributeService $attributeService): JsonResponse
    {
        try {
            $attribute = $attributeService->toggleStatus($request);
        } catch (ServiceException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }
        $attribute['message'] = 'Attribute Updated!';
        return response()->json($attribute);
    }
}

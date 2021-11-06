<?php


namespace App\Services;


use App\Exceptions\ServiceException;
use Illuminate\Http\Request;
use App\Models\AttributeGroup;

class AttributeGroupService extends Service
{
    public function create(Request $request): AttributeGroup
    {
        $attributeGroup = $this->processData($request, (new AttributeGroup()));
        $attributeGroup->save();
        return $attributeGroup;
    }

    public function update(Request $request): AttributeGroup
    {
        $attributeGroup = AttributeGroup::find($request->id);
        if (empty($attributeGroup)) {
            throw new ServiceException('Invalid Attribute Group');
        }
        $attributeGroup = $this->processData($request, $attributeGroup);
        $attributeGroup->save();
        return $attributeGroup;
    }

    private function processData(Request $request, AttributeGroup $attributeGroup): AttributeGroup
    {
        $attributeGroup->name = $request->name;
        $attributeGroup->description = $request->description;
        $attributeGroup->position = $request->position;
        return $attributeGroup;
    }
}

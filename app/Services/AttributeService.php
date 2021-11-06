<?php


namespace App\Services;


use App\Exceptions\ServiceException;
use App\Models\Attribute;
use Illuminate\Http\Request;

class AttributeService extends Service
{
    public function create(Request $request): Attribute
    {
        $attribute = $this->processData($request, (new Attribute()));
        $attribute->save();
        return $attribute;
    }

    private function processData(Request $request, Attribute $attribute): Attribute
    {
        $attribute->name = $request->name;
        $attribute->type = $request->type;
        $attribute->input_type = $request->input_type;
        $attribute->default_value = $request->default_value;
        $attribute->is_required = $request->is_required == 'on' ? 1 : 0;
        $attribute->status = $request->status == 'on' ? 1 : 0;
        $attribute->attribute_group_id = $request->attribute_group_id;
        $attribute->position = $request->position;
        return $attribute;
    }

    public function update(Request $request): Attribute
    {
        $attribute = Attribute::find($request->id);
        if (empty($attribute)) {
            throw new ServiceException('Invalid attribute');
        }
        $attribute = $this->processData($request, $attribute);
        $attribute->save();
        return $attribute;
    }

    public function toggleStatus(Request $request): Attribute
    {
        $attribute = Attribute::find($request->id);
        if (empty($attribute)) {
            throw new ServiceException('Invalid Attribute');
        }
        $attribute->status = !$attribute->status;
        $attribute->save();
        return $attribute;
    }
}

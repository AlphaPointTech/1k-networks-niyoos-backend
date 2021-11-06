@php
    $values = null;
    if(!empty($store) && ($store->group_attributes->isNotEmpty() && !empty($store->group_attributes->where('attribute_id', $attribute->id)->first()))){
        $values = $store->group_attributes->where('attribute_id', $attribute->id)->first()->value;
        $dateFrom = $store->group_attributes->where('attribute_id', $attribute->id)->first()->date_from;
        $dateTo = $store->group_attributes->where('attribute_id', $attribute->id)->first()->date_to;
        $status = $store->group_attributes->where('attribute_id', $attribute->id)->first()->status;
    }
    $defaultValues = $attribute->default_value;
    if($attribute->input_type != \App\Models\Attribute::INPUT_TYPE_NUMBER && ($attribute->input_type != \App\Models\Attribute::INPUT_TYPE_STRING)){
        $defaultValues = explode(',', $attribute->default_value);
        $values = !empty($values) ? explode(',', $values) : null;
    }
@endphp
<div class="form-group col-md-3">
    <label>{{$attribute->name}}</label>
    @switch($attribute->input_type)
        @case(\App\Models\Attribute::INPUT_TYPE_NUMBER)
        <input type="number" class="form-control store-attributes-input" value="{{empty($values) ? $defaultValues : $values}}"
               name="storeAttributes[{{$attribute->id}}][value]">
        @break

        @case(\App\Models\Attribute::INPUT_TYPE_SINGLE_SELECT)
        <select class="custom-select attribute-single-select store-attributes-input" name="storeAttributes[{{$attribute->id}}][value]">
            @foreach($defaultValues as $value)
                @if($value == $values)
                    <option value="{{$value}}" selected>{{$value}}</option>
                @else
                    <option value="{{$value}}" selected>{{$value}}</option>
                @endif
            @endforeach
        </select>
        @break

        @case(\App\Models\Attribute::INPUT_TYPE_MULTI_SELECT)
        <select class="custom-select attribute-multi-select store-attributes-input" name="storeAttributes[{{$attribute->id}}][value]"
                multiple="multiple">
            @foreach($defaultValues as $value)
                @if(!empty($values))
                    <option value="{{$value}}">{{$value}}</option>
                @else
                    <option value="{{$value}}" selected>{{$value}}</option>
                @endif
            @endforeach
            @if(!empty($values))
                @foreach($values as $value)
                    <option value="{{$value}}" selected>{{$value}}</option>
                @endforeach
            @endif
        </select>
        @break

        @case(\App\Models\Attribute::INPUT_TYPE_RADIO)
        <br>

        @foreach($defaultValues as $value)
            <input type="radio" name="storeAttributes[{{$attribute->id}}][value]" @if(!empty($values) && $values[0] == trim($value)) checked
                   @endif class="custom-radio ml-2 @if(!empty($values) && $values[0] == trim($value)) store-attributes-input @endif" value="{{trim($value)}}"> {{$value}}
        @endforeach

        @break

        @default
        <input type="text" class="form-control store-attributes-input" value="{{empty($values) ? $defaultValues : $values}}"
               name="storeAttributes[{{$attribute->id}}][value]">
    @endswitch
    <div class="invalid-feedback"></div>
</div>

<div class="form-group col-3">
    <label>Date From</label>
    <input type="date" name="storeAttributes[{{$attribute->id}}][date_from]" class="form-control store-attributes-input"
           @if(!empty($values)) value="{{$dateFrom}}" @endif>
    <div class="invalid-feedback"></div>
</div>
<div class="form-group col-3">
    <label>Date To</label>
    <input type="date" name="storeAttributes[{{$attribute->id}}][date_to]" class="form-control store-attributes-input"
           @if(!empty($values)) value="{{$dateTo}}"@endif min="{{\Carbon\Carbon::today()->toDateString()}}">
    <div class="invalid-feedback"></div>
</div>
<div class="form-group col-3">
    <label>Status</label>
    <select name="storeAttributes[{{$attribute->id}}][status]" class="custom-select store-attributes-input">
        <option value="1" @if(!empty($values) && ($status == '1')) selected @endif>Active</option>
        <option value="0" @if(!empty($values) && ($status == '1')) selected @endif>In Active</option>
    </select>
</div>
<input type="hidden" name="storeAttributes[{{$attribute->id}}][is_required]" value="{{$attribute->is_required}}">




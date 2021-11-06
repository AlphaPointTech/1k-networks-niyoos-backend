<ul class="mt-1 list-properties text-capitalize">
    @if ($data->active !== 1)
        <li class="text-danger">In Active</li>
    @endif

    @if ($type === "component" && !empty($id))
        <li>
            Id:
            <span class="badge badge-primary badge-sm" style="padding: 3px 6px;">{{ $id }}</span>
        </li>
    @endif
        
    @if ($type === "unit" && !empty($unitable_id))
        <li>
            Id:
            <span class="badge badge-primary badge-sm" style="padding: 3px 6px;">{{ $unitable_id }}</span>
        </li>
    @endif
    
    @if (!empty($data->page))
        <li class="text-primary">{{ $data->page }}</li>
    @endif

    @if (!empty($data->type))
        <li class="text-info">
            {{ $data->type }}
            @if (!empty($data->rows) && !empty($data->columns))
                ({{$data->rows}}x{{$data->columns}})
            @endif
        </li>
    @endif
    
    @if (!empty($data->deeplink))
        <li class="nomalize-text">
            <small class="text-muted"><b>Deeplink:</b> </small>
            {{ $data->deeplink }}
        </li>
    @endif

    @if (!empty ($data->ratio_x) && !empty ($data->ratio_y)) 
        <li>
            <small class="text-muted"><b>Ratio:</b></small>
            {{$data->ratio_x}}:{{$data->ratio_y}}
        </li>
    @endif

    @if (!empty ($data->orientation)) 
        <li>
            <small class="text-muted"><b>Orientation:</b></small>
            {{$data->orientation}}
        </li>
    @endif

    @if (!empty ($data->width)) 
        <li>
            <small class="text-muted"><b>Width:</b></small>
            {{$data->width}}
        </li>
    @endif

    @if (!empty ($data->duration)) 
        <li>
            <small class="text-muted"><b>Duration:</b></small>
            {{$data->duration}}ms
        </li>
    @endif

    @if (!empty ($data->valid_from) || !empty ($data->valid_to))
        <li>
            <small class="text-muted"><b>Validity: </b></small>
            @if (!empty ($data->valid_from))
            {{$data->valid_from->toFormattedDateString()}}
            @else 
            _
            @endif 
            -> 
            @if (!empty ($data->valid_to))
            {{$data->valid_to->toFormattedDateString()}}
            @else 
            _
            @endif
        </li>
    @endif
</ul>
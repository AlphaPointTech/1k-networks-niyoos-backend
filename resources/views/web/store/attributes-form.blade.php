@isset($store)
    <form class="form form-store-attributes" action="{{route('web::stores-attributes.update')}}"
          method="POST">
        <input type="hidden" name="store_id" value="{{$store->id}}">
@endif
<div class="card">
    <div class="card-body">
        <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i>Attributes</h4>
        @foreach($groupedAttributes as $group=>$attributes)
            <h5>{{$group}}</h5>
            <hr>
            <div class="row ml-3">
                @foreach($attributes as $attribute)
                    @include('web.store.partials._inputs')
                @endforeach
            </div>
        @endforeach
    </div>
    <div class="card-footer">
        <button
            class="btn btn-primary float-right mb-2 @if(isset($store)) update-attributes @else create-attributes @endif"
            @if(!isset($store)) type="submit" data-action=".form-store" @else type="submit"
            data-action=".form-store-attributes"@endif>
            <i
                class="zmdi zmdi-floppy"></i> Save
            @if(!empty($store)) Attributes @endif
        </button>
    </div>

</div>
@isset($store) </form>@endif




<div class="images-list">
    <div id="component-images" class="images-holder mb-3">
        @if (!empty ($item->images))
            @foreach ($item->images as $image)
                @include ('web.app_component.components.image')
            @endforeach
        @endif
    </div>

    <div
        class="image add-image"
        data-toggle="modal"
        data-target="#addImageModal"
        data-type="component"
        data-type_id="{{ $item->id }}"
    >
        <i class="zmdi zmdi-photo-size-select-large"></i>
    </div>
</div>
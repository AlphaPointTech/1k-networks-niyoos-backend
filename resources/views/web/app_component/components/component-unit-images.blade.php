<div class="images-list">
    <div id="unit-images" class="images-holder">
        @if (!empty($unit->unitable))
            @if (!empty($unit->unitable->images))
                @foreach ($unit->unitable->images as $image)
                    @include ('web.app_component.components.image')
                @endforeach
            @endif

            <div
                class="image add-image"
                data-toggle="modal"
                data-target="#addImageModal"
                data-type="unit"
                data-type_id="{{ $unit->unitable->id }}"
            >
                <i class="zmdi zmdi-photo-size-select-large"></i>
            </div>
        @endif
    </div>
</div>
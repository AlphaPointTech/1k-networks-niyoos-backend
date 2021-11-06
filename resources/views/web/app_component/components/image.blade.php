<!-- TODO: use type to differentiate between component and unit images -->
<div id="image-{{ $image->id }}" class="image mr-2" style="background-image: url('{{ $image->full_path }}')">
    <div class="actions">
        <a href="{{ $image->full_path }}" data-toggle="lightbox">
            <i  class="zmdi zmdi-eye text-success mr-2"></i>
        </a>

        <i
            class="zmdi zmdi-delete text-danger delete-button"
            data-id="{{ $image->id }}"
            data-target="{{route('web::app-images.destroy', $image->id) }}"
            data-type="component-image"
            data-type_id="{{ $item->id }}"
        ></i>
    </div>

    <div class="info">
        @if (!empty ($image->type))
            <div class="type">{{ $image->type }}</div>
        @endif
        
        @if (!empty ($image->locale))
            <div class="locale">{{ $image->locale }}</div>
        @endif
    </div>
</div>
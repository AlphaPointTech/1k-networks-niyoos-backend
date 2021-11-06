
<!-- Modal: Add Component Modal -->
<div class="modal fade" id="addComponentModal" role="dialog" aria-labelledby="addComponentModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addComponentModalLabel">Component</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form
                    action="{{route('web::app-components.store')}}"
                    method="POST"
                    class="ajax"
                    data-type="add-component"
                >
                    {{ csrf_field() }}
                    <div class="row no-gutters">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="component-name" class="col-form-label">Component Name:</label>
                                <input type="text" class="form-control" id="component-name" name="name" value="" required />
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-group">
                                <label for="component-type" class="col-form-label">Type:</label>
                                @if (!empty($types))
                                    <select class="form-control form-control-sm component-type" id="component-type" name="type" value="" required>
                                        <option selected default disabled>Select Component Type</option>
                                        @foreach ($types as $type)
                                            <option value="{{ $type }}">{{ $type }}</option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-group">
                                <label for="component-page" class="col-form-label">Page:</label>
                                <select class="form-control form-control-sm" id="component-page" name="page" required>
                                    @if (!empty($pages))
                                        @foreach ($pages as $page)
                                            <option value="{{ $page }}">{{ $page }}</option>
                                        @endforeach
                                    @else
                                        <option disabled default selected>No page found</option>
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="row no-gutters row-column-fields"></div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="store" class="col-form-label">Select Store:</label>
                                <select id="store" class="form-control store-search" name="store_id" style="width:100%"></select>
                            </div>
                        </div>
                        
                        <div class="col-6">
                            <div class="form-group">
                                <label for="component-valid_from" class="col-form-label">Valid From:</label>
                                <input type="datetime-local" class="form-control" id="component-valid_from" name="valid_from" value="" />
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-group">
                                <label for="component-valid_to" class="col-form-label">Valid To:</label>
                                <input type="datetime-local" class="form-control" id="component-valid_to" name="valid_to" value="" />
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="component-active" name="active" value="1" checked />
                                <label class="form-check-label" for="component-active">
                                    Active?
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 text-right">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Add Unit Modal -->
<div class="modal fade" id="addUnitModal" role="dialog" aria-labelledby="addUnitModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addUnitModalLabel">Unit</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form
                    action="{{route('web::app-component-units.store')}}"
                    method="POST"
                >
                    {{ csrf_field() }}
                    <input type="hidden" name="component_id" value="" />

                    <div class="row no-gutters">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="unit-name" class="col-form-label">Unit Name:</label>
                                <input type="text" class="form-control" id="unit-name" name="name" value="" required />
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="unit-tyoe" class="col-form-label">Type:</label>
                                <select class="form-control form-control-sm unit-type-select" id="unit-type" name="type">
                                    <option disabled selected default>Select Type</option>
                                    @if (!empty ($unit_types))
                                        @foreach ($unit_types as $type)
                                            <option value="{{ $type }}">{{$type}}</option>
                                        @endforeach
                                    @else 
                                        <option default selected disabled>No unit type found</option>
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="col-12 search-data-fields"></div>
                        
                        <div class="col-12">
                            <div class="row no-gutters">
                                <div class="col-12 col-md-4">
                                    <div class="form-group">
                                        <label for="unit-ratio-x" class="col-form-label">Ratio X:</label>
                                        <input type="number" class="form-control" id="unit-ratio-x" name="ratio_x" value="" />
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="form-group">
                                        <label for="unit-ratio-y" class="col-form-label">Ratio Y:</label>
                                        <input type="number" class="form-control" id="unit-ratio-y" name="ratio_y" value="" />
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="form-group">
                                        <label for="unit-width" class="col-form-label">Width:</label>
                                        <input type="text" class="form-control" id="unit-width" name="width" />
                                    </div>         
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="store" class="col-form-label">Select Store:</label>
                                <select id="store" class="form-control store-search" name="store_id" style="width:100%"></select>
                            </div>
                        </div>
                        
                        <div class="col-6">
                            <div class="form-group">
                                <label for="unit-valid_from" class="col-form-label">Valid From:</label>
                                <input type="datetime-local" class="form-control" id="unit-valid_from" name="valid_from" value="" />
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-group">
                                <label for="unit-valid_to" class="col-form-label">Valid To:</label>
                                <input type="datetime-local" class="form-control" id="unit-valid_to" name="valid_to" value="" />
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="unit-active" name="active" checked value="1" />
                                <label class="form-check-label" for="unit-active">
                                    Active?
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 text-right">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Add Image -->
<div class="modal fade" id="addImageModal" role="dialog" aria-labelledby="addImageModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addImageModalLabel">Upload New Image</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form
                    class="data_form"
                    action="{{route('web::app-images.store')}}"
                    method="POST"
                    data-type=""
                    data-type_id=""
                    enctype="multipart/form-data"
                >
                    {{ csrf_field() }}
                    <input type="hidden" name="imageable_id" value="" />
                    <input type="hidden" name="imageable_type" value="" />

                    <div class="row no-gutters">
                        <div class="col-6">
                            <div class="form-group">
                                <label for="image-type" class="col-form-label">Type:</label>
                                <select class="form-control form-control-sm" id="image-type" name="type" value="">
                                    @if(!empty($image_types))
                                        @foreach ($image_types as $type)
                                            <option value="{{ $type }}" @if($type === 'main') selected @endif>{{$type}}</option>
                                        @endforeach
                                    @else
                                        <option disabled default selected>No image type found</option>
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-group">
                                <label for="image-locale" class="col-form-label">Locale:</label>
                                <select class="form-control form-control-sm" id="image-locale" name="locale" value="">
                                    @if(!empty($locales))
                                        @foreach ($locales as $locale)
                                            <option value="{{ $locale }}" @if($item->locale === $locale) selected @endif>{{$locale}}</option>
                                        @endforeach
                                    @else
                                        <option disabled default selected>No locale found</option>
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="image">Select Image</label>
                                <input type="file" class="form-control-file" name="image" id="image" accept="image/*" />
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 text-right">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Base Dimensions -->
<div class="modal fade" id="base-dimensions" role="dialog" aria-labelledby="viewBaseDimensions" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewBaseDimensions">Dimensions</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="row">Type</th>
                            <th scope="col">Dimensions</th>
                            <th scope="col">Ratio</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row" class="text-primary">Banner</th>
                            <td>400x200</td>
                            <td>2:1</td>
                        </tr>
                                                
                        <tr>
                            <th scope="row" class="text-primary">Image</th>
                            <td>400x200</td>
                            <td>2:1</td>
                        </tr>
                                                
                        <tr>
                            <th scope="row" class="text-primary">Header (Short Height Banner)</th>
                            <td>800x100</td>
                            <td>8:1</td>
                        </tr>

                        <tr>
                            <th scope="row" class="text-primary">Background (Product Carousel)</th>
                            <td>800x400</td>
                            <td>2:1</td>
                        </tr>

                        <tr>
                            <th scope="row" class="text-primary">Grid</th>
                            <td>400x400</td>
                            <td>1:1</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@if (!empty ($item->units))
    <div class="draggable__units units-{{ $item->id }}" data-component_id="{{ $item->id }}">
        @foreach ($item->units as $unit)
            <div id="list-{{ $unit->id }}" class="list @if($unit->active !== 1) inactive @endif" data-id="{{ $unit->id }}">
                <div class="inline">
                    <button class="btn btn-outline-primary drag-handler unit-drag">
                        <i class="zmdi zmdi-format-valign-center"></i>
                    </button>

                    <div class="row">
                        <div class="col-12">
                            <div class="inline">
                                <div class="list-content">
                                    @if (!empty($unit->unitable->name))
                                        <h6 class="text-capitalize">
                                            {{ $unit->unitable->name }}
                                            @if (!empty ($unit->store_id))
                                                <small>({{$unit->store->name}})</small>
                                            @endif
                                        </h6>
                                    @endif
                                    
                                    @include('web.app_component.components.properties', [
                                        'data' => $unit,
                                        'type' => 'unit',
                                        'unitable_id' => $unit->unitable_id
                                    ])
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mt-2">
                            @if ($unit->type !== 'product')
                                @include ('web.app_component.components.component-unit-images')
                            @endif
                        </div>
                    </div>
                </div>

                <div class="inline">
                    <button
                        class="btn btn-sm text-danger delete-button"
                        data-id="{{ $unit->id }}"
                        data-target="{{route('web::app-component-units.destroy', $unit->id)}}"
                        data-type="unit"
                        data-type_id="{{ $item->id }}"
                    >
                        <i class="zmdi zmdi-delete"></i>&nbsp; Delete
                    </button>

                    <button class="btn btn-sm text-info" data-toggle="modal" data-target="#editUnit-{{ $unit->component_id }}-{{ $unit->id }}">
                        <i class="zmdi zmdi-edit"></i>&nbsp; Edit
                    </button>
                </div>
            </div>

            <!-- Edit Unit Modal -->
            <div class="modal fade editUnitModal" id="editUnit-{{ $unit->component_id }}-{{ $unit->id }}" 
                 role="dialog" aria-labelledby="editUnit-{{ $unit->component_id }}-{{ $unit->id }}-Label" aria-hidden="true"
            >
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editUnit-{{ $unit->component_id }}-{{ $unit->id }}-Label">Unit</h5>

                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <form
                                class="data_form"
                                action="{{route('web::app-component-units.update', $unit->id) }}"
                                method="POST"
                            >
                                {{ csrf_field() }}
                                <input type="hidden" name="component_id" value="{{ $item->id }}" />

                                <div class="row no-gutters">
                                    @if (!empty($unit->unitable))
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="unit-name-{{ $item->id }}-{{ $unit->id }}" class="col-form-label">Unit Name:</label>
                                                <input type="text" class="form-control" id="unit-name-{{ $item->id }}-{{ $unit->id }}" name="name" value="{{$unit->unitable->name}}" />
                                            </div>
                                        </div>
                                    @endif
                                    
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="unit-type-{{ $item->id }}-{{ $unit->id }}" class="col-form-label">Type:</label>
                                            <select class="form-control form-control-sm unit-type-select" id="unit-type-{{ $item->id }}-{{ $unit->id }}" disabled>
                                                <option default disabled selected>Select one of the following</option>
                                                @if (!empty ($unit_types))
                                                    @foreach ($unit_types as $type)
                                                        <option value="{{ $type }}" @if($unit->type == $type) selected @endif>{{$type}}</option>
                                                    @endforeach
                                                @else
                                                    <option default selected disabled>No unit types found</option>
                                                @endif
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-12 search-data-fields" style="position: relative;">
                                        @if ($unit->type === 'product')
                                            <input type="hidden" name="unitable_type" value="App\Models\Product" />
                                        
                                            <div class="form-group">
                                                <label for="unit-products-{{ $item->id }}-{{ $unit->id }}" class="col-form-label">Search Products:</label>
                                                <select id="unit-products-{{ $item->id }}-{{ $unit->id }}" class="form-control search-products" name="unitable_id" style="width:100%">
                                                    @if (!empty ($unit->unitable))
                                                        <option value="{{$unit->unitable->id}}" selected="selected">{{ $unit->unitable->name }}</option>
                                                    @endif
                                                </select>
                                            </div>
                                        @elseif ($unit->type === 'object')
                                            <input type="hidden" name="unitable_type" value="App\Models\AppComponent\AppObject" />
                                           
                                            @if (!empty($unit->unitable))
                                                <input type="hidden" name="unitable_id" value="{{ $unit->unitable->id }}" />
                                            @endif

                                            <div class="form-group">
                                                <label for="unit-deeplink-{{ $item->id }}-{{ $unit->id }}" class="col-form-label">Deep Link:</label>
                                                <input type="text" class="form-control" id="unit-deeplink-{{ $item->id }}-{{ $unit->id }}" name="deeplink" value="{{ $unit->deeplink ?? '' }}" @if($unit->type !== 'object') disabled @endif />
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="col-12">
                                        <div class="row no-gutters">
                                            <div class="col-12 col-md-6">
                                                <div class="form-group">
                                                    <label for="unit-ratio-x" class="col-form-label">Ratio X:</label>
                                                    <input type="number" class="form-control" id="unit-ratio-x" name="ratio_x" value="{{$unit->ratio_x}}" />
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <div class="form-group">
                                                    <label for="unit-ratio-y" class="col-form-label">Ratio Y:</label>
                                                    <input type="number" class="form-control" id="unit-ratio-y" name="ratio_y" value="{{$unit->ratio_y}}" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="unit-width" class="col-form-label">Width:</label>
                                            <input type="text" class="form-control" id="unit-width" name="width" value="{{$unit->width}}" />
                                        </div>         
                                    </div>
                        
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="store" class="col-form-label">Select Store:</label>
                                            <select id="store" class="form-control store-search" name="store_id" style="width:100%">
                                                @if (!empty ($unit->store))
                                                    <option value="{{$unit->store->id}}" selected="selected">{{ $unit->store->name }}</option>
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                        
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="unit-valid_from-{{ $item->id }}-{{ $unit->id }}" class="col-form-label">Valid From:</label>
                                            <input type="datetime-local" class="form-control" id="unit-valid_from-{{ $item->id }}-{{ $unit->id }}" 
                                                   name="valid_from" @if(!empty($unit->valid_from))value="{{\Carbon\Carbon::parse($unit->valid_from)->format('Y-m-d\TH:i:s')}}"@endif 
                                                />
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="unit-valid_to-{{ $item->id }}-{{ $unit->id }}" class="col-form-label">Valid To:</label>
                                            <input type="datetime-local" class="form-control" id="unit-valid_to-{{ $item->id }}-{{ $unit->id }}" 
                                                   name="valid_to" @if(!empty($unit->valid_to))value="{{\Carbon\Carbon::parse($unit->valid_to)->format('Y-m-d\TH:i:s')}}"@endif 
                                                />
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="unit-active-{{ $item->id }}-{{ $unit->id }}" name="active" value="{{ $unit->active }}" @if($unit->active == 1) checked @endif />
                                            <label class="form-check-label" for="unit-active-{{ $item->id }}-{{ $unit->id }}">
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
        @endforeach
    </div>
@endif
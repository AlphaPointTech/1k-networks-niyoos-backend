<div class="accordion">
    <div data-toggle="collapse" data-target="#collapse-{{ $item->id }}"
         aria-expanded="false" aria-controls="collapse-{{ $item->id }}"
    >
        <h5 id="component-name" class="mb-0 mr-2">
            {{ $item->name }}
            @if (!empty ($item->store))
                <small>({{$item->store->name}})</small>
            @endif
        </h5>

        @include('web.app_component.components.properties', [
            'data' => $item,
            'type' => 'component',
            'id' => $item->id
        ])
    </div>

    <div class="inline">
        <button
            class="btn btn-sm text-danger delete-button"
            data-id="{{ $item->id }}"
            data-target="{{route('web::app-components.delete', $item->id)}}"
            data-type="component"
        >
            <i class="zmdi zmdi-delete"></i>&nbsp; Delete
        </button>

        <button class="btn text-primary" data-toggle="modal" data-target="#editComponent-{{ $item->id }}">
            <i class="zmdi zmdi-comment-edit"></i>&nbsp; Edit
        </button>

        <button class="btn text-secondary" data-toggle="collapse" data-target="#collapse-{{ $item->id }}"
                aria-expanded="false" aria-controls="collapse-{{ $item->id }}"
        >
            <i class="zmdi zmdi-caret-down-circle"></i>
        </button>
    </div>
</div>

<!-- Modal: Edit Component -->
<div class="modal fade" id="editComponent-{{ $item->id }}" role="dialog"
     aria-labelledby="editComponentLabel-{{ $item->id }}" aria-hidden="true"
>
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editComponentLabel-{{ $item->id }}">Component</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form
                    action="{{route('web::app-components.update', $item->id) }}"
                    method="POST"
                >
                    {{ csrf_field() }}
                    <input type="hidden" name="id" value="{{ $item->id }}" />

                    <div class="row no-gutters">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="component-name-{{ $item->id }}" class="col-form-label">Component Name:</label>
                                <input type="text" class="form-control" id="component-name-{{ $item->id }}" name="name" value="{{ $item->name }}" />
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-group">
                                <label for="component-type-{{ $item->id }}" class="col-form-label">Type:</label>
                                <select class="form-control form-control-sm component-type" id="component-type-{{ $item->id }}" name="type" value="{{ $item->type }}" required>
                                    <option default selected disabled>Select Component Type</option>
                                    @if (!empty($types))
                                        @foreach ($types as $type)
                                            <option value="{{ $type }}" @if($item->type === $type) selected @endif>{{ $type }}</option>
                                        @endforeach
                                    @else
                                        <option default disabled selected>No component type found</option>
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-group">
                                <label for="component-page-{{ $item->id }}" class="col-form-label">Page:</label>
                                <select class="form-control form-control-sm" id="component-page-{{ $item->id }}" name="page" required>
                                    @if (!empty($pages))
                                        @foreach ($pages as $page)
                                            <option value="{{ $page }}" @if($item->page === $page) selected @endif>{{ $page }}</option>
                                        @endforeach
                                    @else
                                        <option disabled default selected>No page found</option>
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="row no-gutters row-column-fields">
                                @if ($item->type === 'grid')
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="component-columns-{{ $item->id }}" class="col-form-label">Number of Columns:</label>
                                            <input type="number" class="form-control" id="component-columns-{{ $item->id }}" name="columns" value="{{ $item->columns }}" min="0" required />
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="component-rows-{{ $item->id }}" class="col-form-label">Number of Rows:</label>
                                            <input type="number" class="form-control" id="component-rows-{{ $item->id }}" name="rows" value="{{ $item->rows }}" min="0" required />
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="orientation" class="col-form-label">Orientation:</label>
                                            <select class="form-control form-control-sm" id="orientation" name="orientation">
                                                <option value="vertical" @if($item->orientation === "vertical") selected @endif>Vertical</option>
                                                <option value="horizontal" @if($item->orientation === "horizontal") selected @endif>Horizontal</option>
                                            </select>
                                        </div>
                                    </div>
                                @elseif ($item->type === "carousel")
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="duration-{{ $item->id }}" class="col-form-label">Duration (ms):</label>
                                            <input type="number" class="form-control" id="duration-{{ $item->id }}" name="duration" value="{{ $item->duration }}" min="0" required />
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="store-{{$item->id}}" class="col-form-label">Select Store:</label>
                                <select id="store-{{$item->id}}" class="form-control store-search" name="store_id" style="width:100%">
                                    @if (!empty ($item->store))
                                        <option value="{{$item->store->id}}" selected="selected">{{ $item->store->name }}</option>
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-group">
                                <label for="component-valid_from-{{ $item->id }}" class="col-form-label">Valid From:</label>
                                <input type="datetime-local" class="form-control" id="component-valid_from-{{ $item->id }}" name="valid_from" @if(!empty($item->valid_from))value="{{\Carbon\Carbon::parse($item->valid_from)->format('Y-m-d\TH:i:s')}}"@endif />
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-group">
                                <label for="component-valid_to-{{ $item->id }}" class="col-form-label">Valid To:</label>
                                <input type="datetime-local" class="form-control" id="component-valid_to-{{ $item->id }}" name="valid_to" @if(!empty($item->valid_to))value="{{\Carbon\Carbon::parse($item->valid_to)->format('Y-m-d\TH:i:s')}}"@endif />
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="component-active-{{ $item->id }}" name="active" value="{{ $item->active }}" @if($item->active) checked @endif />

                                <label class="form-check-label" for="component-active-{{ $item->id }}">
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

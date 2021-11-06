<div class="modal fade" id="attributeModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
     aria-labelledby="attributeModalLabel" aria-hidden="true">
    <div class="modal-dialog  modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="attributeModalLabel">Add Attribute</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{route('web::attributes.store')}}" class="form form-attribute" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="attribute_id">
                    <input type="hidden" name="attribute_group_id" value="{{$attributeGroup->id}}">
                    <div class="row">
                        <div class="form-group col-12">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" id="name" name="name">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="type">Type</label>
                            <select name="type" class="custom-select" id="type">
                                @foreach(\App\Models\Attribute::getConstants('TYPE') as $type)
                                    <option value="{{$type}}">{{$type}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="input_type">Input Type</label>
                            <select name="input_type" class="custom-select" id="input_type">
                                @foreach(\App\Models\Attribute::getConstants('INPUT_TYPE') as $type)
                                    <option value="{{$type}}">{{$type}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-12">
                            <label for="default_value">Default Value</label>
                            <input type="text" class="form-control" id="default_value" name="default_value">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="position">Position</label>
                            <input type="number" class="form-control" id="position" name="position">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="form-group col-md-3">
                            <label for="is_required">
                                Is Required
                            </label>
                            <label class='switch d-block'><input name='is_required' type='checkbox' id="is_required"><span
                                    class='slider'></span></label>
                        </div>

                        <div class="form-group col-md-3">
                            <label for="status">
                                Status
                            </label>
                            <label class='switch d-block'><input name='status' type='checkbox' id="status" checked><span
                                    class='slider'></span></label>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

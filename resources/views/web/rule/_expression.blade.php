<script id="template-expression" type="text/template">
    <div class="expression mt-5 p-3 border">
        <div class="row">
            <div class="col-12 col-sm-3">
                <label class="label">ATTRIBUTE</label>
                <select class="form-control select2-expression-name" name="expressions[<% index %>][name]" style="width:100%">
                </select>
            </div>
            <div class="col-12 col-sm-2">
                <label class="label">OPERATOR</label>
                <select class="form-control" name="expressions[<% index %>][operator]" data-value="<% operator %>">
                    <option value="equal">Equals</option>
                    <option value="unequal">Not Equals</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 values-wrapper"></div>
            <div class="remove-wrapper col-12 col-sm-1 text-center mt-3">
                <button type="button" class="btn btn-outline-secondary btn-remove-expression">
                    <i class="zmdi zmdi-delete"></i>
                </button>
            </div>
        </div>
    </div>
</script>

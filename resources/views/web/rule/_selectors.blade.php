<script id="template-selector-select2" type="text/template">
    <div class="selector-select2">
        <label class="label">ANY ONE FROM</label>
        <select class="form-control" multiple="multiple" style="width:100%"
            name="expressions[<% index %>][values][]"></select>
    </div>
</script>

<script id="template-selector-number" type="text/template">
    <div class="selector-number">
        <div class="row">
            <div class="col-6">
                <label class="label">Min Value</label>
                <input class="form-control" type="text"
                    name="expressions[<% index %>][min_value]"
                    value="<% value %>" />
            </div>
            <div class="col-6">
                <label class="label">Max Value</label>
                <input class="form-control" type="text"
                    name="expressions[<% index %>][max_value]"
                    value="<% max_value %>" />
            </div>
        </div>
    </div>
</script>

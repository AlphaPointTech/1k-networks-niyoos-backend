<script id="template-action-free" type="text/template">
    <div class="action-free">
        <div class="row">
            <div class="col-2">
                <label class="label">For Every/Step {<span class="bold">Quantity</span>}</label>
                <input type="number" class="form-control" name="actions[0][step]" value="<% step %>" min="1" />
            </div>
            <div class="col-2">
                <label class="label">Get {<span class="bold">Quantity</span>} of Y</label>
                <input type="number" class="form-control" name="actions[0][quantity]" value="<% quantity %>" min="1" />
            </div>
            <div class="col-2">
                <label class="label">At Price Of</label>
                <input type="number" class="form-control" name="actions[0][value]" value="<% value %>" step="0.01"/>
            </div>
            <div class="col-2">
                <label class="label">Max Quantity</label>
                <input type="number" class="form-control" name="actions[0][max]" value="<% max %>" min="1" />
            </div>
            <div class="col-4">
                <label class="label">Choose Y [When Y is different from X]</label>
                <select class="form-control selector-product" name="actions[0][products][]" multiple></select>
            </div>
        </div>
    </div>
</script>

<script id="template-action-price" type="text/template">
    <div class="action-price">
        <div class="row">
            <div class="col-2">
                <label class="label">For Every/Step {<span class="bold">Quantity</span>}</label>
                <input type="number" class="form-control" name="actions[0][step]" value="<% step %>" min="1" />
            </div>
            <div class="col-2">
                <label class="label">Offer Value</label>
                <input type="number" class="form-control" name="actions[0][value]" value="<% value %>" step="0.01"/>
            </div>
            <div class="col-2">
                <label class="label">Max Discount</label>
                <input type="number" class="form-control" name="actions[0][max]" value="<% max %>" min="1" />
            </div>
        </div>
    </div>
</script>

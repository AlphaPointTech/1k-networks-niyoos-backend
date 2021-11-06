<div class="templates d-none">
    <div class="selector-product-list">
        <div class="col-12 product-list">
            <input type="hidden" name="product_ids[<% productLength %>]" value="<% productId %>" />
            <div class="row"> 
                <div class="col-1 text-center">
                    <input disabled class="form-control" type="number" value="<% productId %>" />
                </div>

                <div class="col-9">
                    <input disabled class="form-control" type="text" value="<% productName %>" />
                </div>

                <div class="col-2 text-right">
                    <button type="button" class="btn btn-sm btn-secondary btn--icon-text btn-p-xtra delete-product">
                        <i class="zmdi zmdi-delete"></i>Delete
                    </button>
                </div>
            </div>

            <hr />
        </div>
    </div>
</div>

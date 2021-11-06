<div class="templates d-none">
    <div class="selector-customer-list">
        <div class="col-12 customer-list">
            <input type="hidden" name="customer_ids[<% customerLength %>]" value="<% customerId %>" />
            <div class="row">
                <div class="col-3">
                    <input disabled class="form-control" type="text" value="<% firstName %>" />
                </div>

                <div class="col-3">
                    <input disabled class="form-control" type="text" value="<% lastName %>" />
                </div>

                <div class="col-4">
                    <input disabled class="form-control" type="text" value="<% mobileNumber %>" />
                </div>

                <div class="col-2 text-right">
                    <button type="button" class="btn btn-sm btn-secondary btn--icon-text btn-p-xtra delete-customer">
                        <i class="zmdi zmdi-delete"></i>Delete
                    </button>
                </div>
            </div>

            <hr />
        </div>
    </div>
</div>

<div class="modal hide fade" id="exampleModal" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <div>
            <h5 class="modal-title">Test Notification</h5>
            <span class="">Select a customer if you want to test it first.</span>
        </div>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body pb-0">
        <div class="row">
            <div class="col-12">
                <div class="form-group">
                    <label>Associate Customer</label>
                    <select class="form-control customer-search" name="customer_id" style="width:100%"></select>
                    <div class="invalid-feedback"></div>
                    <i class="form-group__bar"></i>
                </div>
            </div>
        </div>
      </div>

      <div class="modal-body pt-0">
        <div class="row no-gutters justify-content-between">
            <div class="col-auto">
                <button type="submit" name="submit" class="btn btn-success" value="publish">Directly Publish</button>
            </div>

            <div class="col-auto">
                <button type="submit" name="submit" class="btn btn-info" value="test">Send a test</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

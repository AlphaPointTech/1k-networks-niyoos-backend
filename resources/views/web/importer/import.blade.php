@extends('web.layouts.app')

@section('title', 'New Import')

@section('content')
  <div class="content__inner">
      <header class="content__title">
          <div class="d-flex justify-content-between align-items-end">
              <div>
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item"><a href="/importers">Importer Actions</a></li>
                    <li class="breadcrumb-item">New Import</li>
                  </ol>
                  <h1 class="h2">New Import</h1>
              </div>
          </div>
      </header>
      <div class="card">
          <div class="card-body">
              <h4 class="card-title"><i class="zmdi zmdi-layers mr-1"></i> Samples</h4>
              <div>
                  <a class="btn-sm btn-secondary" href="{{asset("samples/sample-product-prices.csv")}}">Product Prices</a>
                  <a class="btn-sm btn-secondary" href="{{asset("samples/sample-inventories.csv")}}">Inventories</a>
                  <a class="btn-sm btn-secondary" href="{{asset("samples/sample-product-tags.csv")}}">Product Tags</a>
                  <a class="btn-sm btn-secondary" href="{{asset("samples/sample-pricing-rules.csv")}}">Pricing Rules</a>
              </div>
          </div>
      </div>

      <div class="card">
          <div class="card-body">
              <form class="form form-multipart" method="post" action="{{route("web::importers.store")}}" data-destination="{{route("web::importers.index")}}" autocomplete="off">
                <div class="form-row" autocomplete="off">
                  <div class="col-md-6">
                      <div class="form-group">
                          <label>Type</label>
                          <div class="select">
                              <select class="form-control" name="type">
                                <option value="price">Product Prices</option>
                                <option value="inventory">Inventory</option>
                                <option value="product_tags">Product Tags</option>
                                <option value="rules">Pricing Rules</option>
                              </select>
                          </div>
                      </div>
                  </div>
                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Choose File</label>
                        <input type="file" class="form-control" name="file" />
                      </div>
                  </div>
                  <div class="col-md-12">
                    <div class="flex gutter-between margin-t-30">
                        <button type="submit" class="btn btn-primary button-success">Save</button>
                    </div>
                  </div>
                </div>
              </form>
          </div>
      </div>
  </div>
@endsection

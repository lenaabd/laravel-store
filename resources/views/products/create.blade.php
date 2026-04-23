@extends('layouts.app')

@section('title','Add Product')

@section('content')
<div class="container py-5">

  <div class="mb-4">
    <h2 class="text-white fw-bold mb-1">Add New Product</h2>
    <div class="text-white-50">Aurum Time</div>
  </div>

  <div class="card card-theme p-4">
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
      @csrf

      <div class="row g-3">

        <div class="col-md-6">
          <label class="form-label">Product Name</label>
          <input type="text" name="product_name" class="form-control">
        </div>

        <div class="col-md-6">
          <label class="form-label">Brand</label>
          <input type="text" name="brand" class="form-control">
        </div>

        <div class="col-md-6">
          <label class="form-label">Category</label>
          <input type="text" name="category" class="form-control">
        </div>

        <div class="col-md-6">
          <label class="form-label">Price</label>
          <input type="number" name="price" class="form-control" min="0">
        </div>

        <div class="col-md-6">
          <label class="form-label">Stock Quantity</label>
          <input type="number" name="stock" class="form-control">
        </div>

        <div class="col-md-6">
          <label class="form-label">SKU</label>
          <input type="text" name="sku" class="form-control">
        </div>

        <div class="col-md-6">
          <label class="form-label">Product Image</label>
          <input type="file" name="upload_file" class="form-control">
        </div>

        <div class="col-12">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="3"></textarea>
        </div>

        <div class="col-12">
          <label class="form-label">Select Warehouses</label>

          @foreach($warehouses as $warehouse)
            <div class="form-check">
              <input class="form-check-input"
                     type="checkbox"
                     name="warehouses[]"
                     value="{{ $warehouse->warehouse_id }}">

              <label class="form-check-label">
                {{ $warehouse->warehouse_name }}
              </label>
            </div>
          @endforeach
        </div>

        <div class="col-12 mt-3">
          <label class="form-label">Select Stores</label>

          @foreach($stores as $store)
            <div class="form-check">
              <input class="form-check-input"
                     type="checkbox"
                     name="stores[]"
                     value="{{ $store->store_id }}">

              <label class="form-check-label">
                {{ $store->store_name }}
              </label>
            </div>
          @endforeach
        </div>

      </div>

      <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-gold px-4">
          Save Product
        </button>

        <a href="{{ route('products.dashboard') }}" class="btn btn-outline-light">
          Cancel
        </a>
      </div>

    </form>

  </div>
</div>
@endsection

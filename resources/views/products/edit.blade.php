@extends('layouts.app')

@section('title','Edit Product')

@section('content')
<div class="container py-5">

  <div class="mb-4">
    <h2 class="text-white fw-bold mb-1">Edit Product</h2>
    <div class="text-white-50">Aurum Time</div>
  </div>

  <div class="card card-theme p-4">

    <!--  enctype -->
    <form method="POST" action="{{ route('products.update', $product->product_id) }}" enctype="multipart/form-data">
      @csrf

      <div class="row g-3">

        <!-- عرض الصورة -->
        <div class="col-12 text-center mb-4">
          @if($product->upload_file)
            <img src="{{ asset('uploads/products/' . $product->upload_file) }}"
                 style="max-width:200px; border-radius:10px;">
          @else
            <p>No Image</p>
          @endif
        </div>

        <!--  تغيير الصورة -->
        <div class="col-md-6">
          <label class="form-label">Change Product Image</label>
          <input type="file" name="upload_file" class="form-control">
        </div>

        <!-- الاسم -->
        <div class="col-md-6">
          <label class="form-label">Product Name</label>
          <input type="text" name="product_name" class="form-control" value="{{ $product->product_name }}">
        </div>

        <!-- السعر -->
        <div class="col-md-6">
          <label class="form-label">Price</label>
          <input type="number" name="price" class="form-control" min="0" value="{{ $product->price }}">
        </div>

        <!--  الوصف -->
        <div class="col-12">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="3">{{ $product->description }}</textarea>
        </div>

      </div>

      <div class="mt-4 d-flex gap-2">

        <button type="submit" class="btn btn-gold px-4">
          Update Product
        </button>

        <a href="{{ route('products.dashboard') }}" class="btn btn-outline-light">
          Cancel
        </a>

      </div>
    </form>

  </div>
</div>
@endsection

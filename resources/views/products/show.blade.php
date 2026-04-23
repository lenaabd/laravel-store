@extends('layouts.app')

@section('title','Product Details')

@section('content')
<div class="container py-5">

  <div class="mb-4">
    <h2 class="text-white fw-bold mb-1">Product Details</h2>
    <div class="text-white-50">Aurum Time</div>
  </div>

  <div class="card card-theme p-4">

    <div class="row g-4">

        <div class="col-12 text-center mb-4">
  @if($product->upload_file)
    <img src="{{ asset('uploads/products/' . $product->upload_file) }}"
         style="max-width:300px; border-radius:10px;">
  @else
    <p>No Image</p>
  @endif
</div>

      <div class="col-md-6">
        <h5 class="text-muted">Product Name</h5>
        <div class="fs-4 fw-bold">{{ $product->product_name }}</div>
      </div>

      <div class="col-md-6">
        <h5 class="text-muted">Price</h5>
        <div class="fs-4 fw-bold text-success">{{ $product->price }}</div>
      </div>

      <div class="col-12">
        <h5 class="text-muted">Description</h5>
        <div class="fs-5">{{ $product->description }}</div>
      </div>

      <div class="col-12 mt-4">
  <h5 class="text-muted">Warehouses</h5>

  @if($warehouses->count() > 0)
    <ul>
      @foreach($warehouses as $w)
        <li>{{ $w->warehouse_name }}</li>
      @endforeach
    </ul>
  @else
    <p>No warehouses linked</p>
  @endif
</div>

<div class="col-12 mt-4">
  <h5 class="text-muted">Stores</h5>

  @if($stores->count() > 0)
    <ul>
      @foreach($stores as $s)
        <li>{{ $s->store_name }}</li>
      @endforeach
    </ul>
  @else
    <p>No stores linked</p>
  @endif
</div>

    </div>

    <div class="mt-4">
      <a href="{{ route('products.dashboard') }}" class="btn btn-outline-light">
        Back
      </a>
    </div>

  </div>
</div>
@endsection

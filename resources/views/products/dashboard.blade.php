@extends('layouts.app')

@section('title','Products Dashboard')

@section('content')
<div class="container py-5">

  @if(session('success'))
    <div class="alert alert-success text-center">
      {{ session('success') }}
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger text-center">
      {{ session('error') }}
    </div>
  @endif

  <div class="d-flex align-items-center justify-content-between mb-4">
    <div>
      <h2 class="text-white fw-bold mb-1" style="letter-spacing:1px;">Products Dashboard</h2>
      <div class="text-white-50">Aurum Time</div>
    </div>

    <a href="{{ route('login.form') }}" class="btn btn-outline-light">
      Logout
    </a>
  </div>

  <div class="card card-theme dashboard-card p-5">

    <h5 class="fw-bold mb-4 text-center">Quick Actions</h5>

    <div class="mx-auto" style="max-width:620px;">
      <div class="d-grid gap-4">

        <a href="{{ route('products.create') }}"
           class="btn btn-gold btn-add py-3 fw-bold">
          ➕ Add New Product
        </a>

        <button class="btn btn-dark-soft py-3">📦 View Products</button>
        <button class="btn btn-dark-soft py-3">🏷️ Brands</button>
        <button class="btn btn-dark-soft py-3">💰 Pricing</button>
        <button class="btn btn-dark-soft py-3">📊 Reports</button>

      </div>
    </div>

    <hr class="my-5">

    <h4 class="fw-bold mb-4 text-center">Products List</h4>

    <form method="GET" action="{{ route('products.dashboard') }}" class="mb-4">
      <div class="d-flex gap-2">
        <input type="text"
               name="search"
               class="form-control"
               value="{{ request('search') }}"
               placeholder="Search product...">

        <button type="submit" class="btn btn-gold">
          Search
        </button>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-bordered table-striped table-light text-center align-middle">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Image</th>
            <th>Price</th>
            <th>Description</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($products as $product)
            <tr>
              <td>{{ $product->product_id }}</td>
              <td>{{ $product->product_name }}</td>

              <td>
                @if($product->upload_file)
                  <img src="{{ asset('uploads/products/' . $product->upload_file) }}"
                       width="70"
                       height="70"
                       style="object-fit:cover; border-radius:8px;">
                @else
                  No Image
                @endif
              </td>

              <td>{{ $product->price }}</td>
              <td>{{ $product->description }}</td>

              <td>
                <a href="{{ route('products.edit', $product->product_id) }}"
                   class="btn btn-sm btn-warning">Edit</a>

                <a href="{{ route('products.delete', $product->product_id) }}"
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Are you sure you want to delete this product?')">
                   Delete
                </a>

                <a href="{{ route('products.show', $product->product_id) }}"
                   class="btn btn-sm btn-info">View</a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6">No products found</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <hr class="my-5">

    <h4 class="fw-bold mb-4 text-center">Products Grid View</h4>

    <div class="row">
      @forelse($products as $product)
        <div class="col-md-4 mb-4">
          <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">

            <div class="p-3 bg-light text-center">
              @if($product->upload_file)
                <img src="{{ asset('uploads/products/' . $product->upload_file) }}"
                     alt="Product Image"
                     style="width:100%; height:220px; object-fit:cover; border-radius:10px;">
              @else
                <div class="d-flex align-items-center justify-content-center"
                     style="height:220px; background:#f8f9fa; border-radius:10px;">
                  <span class="text-muted">No Image</span>
                </div>
              @endif
            </div>

            <div class="card-body text-center">
              <h5 class="card-title fw-bold">{{ $product->product_name }}</h5>
              <p class="text-success fw-bold fs-5 mb-2">{{ $product->price }}</p>
              <p class="card-text text-muted">
                {{ $product->description }}
              </p>
            </div>

            <div class="card-footer bg-white border-0 text-center pb-4">
              <a href="{{ route('products.show', $product->product_id) }}"
                 class="btn btn-sm btn-info me-1">View</a>

              <a href="{{ route('products.edit', $product->product_id) }}"
                 class="btn btn-sm btn-warning me-1">Edit</a>

              <a href="{{ route('products.delete', $product->product_id) }}"
                 class="btn btn-sm btn-danger"
                 onclick="return confirm('Are you sure you want to delete this product?')">
                 Delete
              </a>
            </div>

          </div>
        </div>
      @empty
        <div class="col-12">
          <div class="alert alert-secondary text-center">
            No products found
          </div>
        </div>
      @endforelse
    </div>

  </div>
</div>
<script>
document.querySelector('input[name="search"]').addEventListener('keyup', function() {
    let query = this.value;

    fetch('/products/search/live?search=' + query)
    .then(res => res.json())
    .then(data => {
        let tbody = document.querySelector('tbody');
        tbody.innerHTML = '';

        data.forEach(product => {
            tbody.innerHTML += `
                <tr>
                    <td>${product.product_id}</td>
                    <td>${product.product_name}</td>
                    <td>${product.price}</td>
                    <td>${product.description ?? ''}</td>
                </tr>
            `;
        });
    });
});
</script>
@endsection

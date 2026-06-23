@extends('layouts.admin')

@section('title', 'Products Management – Jenny Beauty & Jewelry')
@section('page_title', 'Product Management')

@section('content')

    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <form action="{{ route('admin.products') }}" method="GET" class="d-flex gap-2 max-width-400">
            <input type="text" name="search" class="form-control form-control-custom form-control-sm" placeholder="Search catalog..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-premium-pink py-1 px-3" style="font-size: 0.85rem;"><i class="bi bi-search"></i></button>
        </form>
        <button class="btn btn-premium-pink" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <i class="bi bi-plus-lg"></i> Add Product
        </button>
    </div>

   
    <div class="card border-0 shadow-sm p-4" style="background-color: var(--card-bg); border-radius: 20px;">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-muted small">
                        <th scope="col" style="border-bottom-width: 1px; width: 60px;">Image</th>
                        <th scope="col" style="border-bottom-width: 1px;">Product Name</th>
                        <th scope="col" style="border-bottom-width: 1px;">Category</th>
                        <th scope="col" style="border-bottom-width: 1px;" class="text-end">Regular Price</th>
                        <th scope="col" style="border-bottom-width: 1px;" class="text-end">Sale Price</th>
                        <th scope="col" style="border-bottom-width: 1px;" class="text-center">Stock</th>
                        <th scope="col" style="border-bottom-width: 1px;" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td class="py-3">
                                <img src="{{ !empty($product->images) ? $product->images[0] : 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?q=80&w=600' }}" alt="{{ $product->name }}" class="rounded-3" style="width: 50px; height: 50px; object-fit: cover;">
                            </td>
                            <td class="py-3 fw-bold small">
                                <a href="{{ route('product.show', $product->slug) }}" target="_blank" class="text-reset text-decoration-none">{{ $product->name }}</a>
                            </td>
                            <td class="py-3 text-muted small">{{ $product->category->name }}</td>
                            <td class="py-3 text-end small">${{ number_format($product->price, 2) }}</td>
                            <td class="py-3 text-end small">
                                @if($product->sale_price)
                                    <span class="text-danger">${{ number_format($product->sale_price, 2) }}</span>
                                @else
                                    <span class="text-muted italic">-</span>
                                @endif
                            </td>
                            <td class="py-3 text-center">
                                @if($product->stock > 10)
                                    <span class="badge bg-success-subtle text-success p-2">{{ $product->stock }}</span>
                                @elseif($product->stock > 0)
                                    <span class="badge bg-warning-subtle text-warning p-2">{{ $product->stock }}</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger p-2">Out</span>
                                @endif
                            </td>
                            <td class="py-3 text-end">
                                <button class="btn btn-sm btn-light border me-1" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editProductModal-{{ $product->id }}"
                                        title="Edit Product">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <a href="{{ route('admin.products.delete', $product->id) }}" 
                                   class="btn btn-sm btn-light border text-danger" 
                                   onclick="return confirm('Are you sure you want to delete this product?')"
                                   title="Delete Product">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>

                        
                        <div class="modal fade" id="editProductModal-{{ $product->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content border-0 shadow-lg" style="background-color: var(--card-bg); border-radius: 20px;">
                                    <div class="modal-header border-bottom" style="border-color: var(--border-color) !important;">
                                        <h5 class="modal-title display-font">Edit Product</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-body p-4">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label for="edit_name-{{ $product->id }}" class="form-label small fw-bold">Product Name</label>
                                                    <input type="text" class="form-control form-control-custom" id="edit_name-{{ $product->id }}" name="name" value="{{ $product->name }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="edit_category_id-{{ $product->id }}" class="form-label small fw-bold">Category</label>
                                                    <select class="form-select form-control-custom" id="edit_category_id-{{ $product->id }}" name="category_id" required>
                                                        @foreach($categories as $category)
                                                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="edit_price-{{ $product->id }}" class="form-label small fw-bold">Regular Price ($)</label>
                                                    <input type="number" step="0.01" class="form-control form-control-custom" id="edit_price-{{ $product->id }}" name="price" value="{{ $product->price }}" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="edit_sale_price-{{ $product->id }}" class="form-label small fw-bold">Sale Price ($ - Optional)</label>
                                                    <input type="number" step="0.01" class="form-control form-control-custom" id="edit_sale_price-{{ $product->id }}" name="sale_price" value="{{ $product->sale_price }}">
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="edit_stock-{{ $product->id }}" class="form-label small fw-bold">Stock Quantity</label>
                                                    <input type="number" class="form-control form-control-custom" id="edit_stock-{{ $product->id }}" name="stock" value="{{ $product->stock }}" required>
                                                </div>
                                                <div class="col-12">
                                                    <label for="edit_images-{{ $product->id }}" class="form-label small fw-bold">Image URLs (comma separated)</label>
                                                    <textarea class="form-control form-control-custom" id="edit_images-{{ $product->id }}" name="images" rows="2" required>{{ implode(', ', $product->images ?? []) }}</textarea>
                                                </div>
                                                <div class="col-12">
                                                    <label for="edit_description-{{ $product->id }}" class="form-label small fw-bold">Description</label>
                                                    <textarea class="form-control form-control-custom" id="edit_description-{{ $product->id }}" name="description" rows="4">{{ $product->description }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top p-3" style="border-color: var(--border-color) !important;">
                                            <button type="button" class="btn btn-light border" data-bs-dismiss="modal" style="border-radius: 50px;">Cancel</button>
                                            <button type="submit" class="btn btn-premium-pink">Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    </div>

    
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg" style="background-color: var(--card-bg); border-radius: 20px;">
                <div class="modal-header border-bottom" style="border-color: var(--border-color) !important;">
                    <h5 class="modal-title display-font">Add Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label small fw-bold">Product Name</label>
                                <input type="text" class="form-control form-control-custom" id="name" name="name" placeholder="e.g. Matte Pink Lipstick" required>
                            </div>
                            <div class="col-md-6">
                                <label for="category_id" class="form-label small fw-bold">Category</label>
                                <select class="form-select form-control-custom" id="category_id" name="category_id" required>
                                    <option value="" disabled selected>Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="price" class="form-label small fw-bold">Regular Price ($)</label>
                                <input type="number" step="0.01" class="form-control form-control-custom" id="price" name="price" placeholder="39.99" required>
                            </div>
                            <div class="col-md-4">
                                <label for="sale_price" class="form-label small fw-bold">Sale Price ($ - Optional)</label>
                                <input type="number" step="0.01" class="form-control form-control-custom" id="sale_price" name="sale_price" placeholder="29.99">
                            </div>
                            <div class="col-md-4">
                                <label for="stock" class="form-label small fw-bold">Stock Quantity</label>
                                <input type="number" class="form-control form-control-custom" id="stock" name="stock" placeholder="50" required>
                            </div>
                            <div class="col-12">
                                <label for="images" class="form-label small fw-bold">Upload Images</label>
                                <input type="file" class="form-control form-control-custom" id="images" name="images[]" accept="image/*" multiple required>
                            </div>
                            <div class="col-12">
                                <label for="description" class="form-label small fw-bold">Description</label>
                                <textarea class="form-control form-control-custom" id="description" name="description" rows="4" placeholder="Detailed product specifications or descriptions..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top p-3" style="border-color: var(--border-color) !important;">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal" style="border-radius: 50px;">Cancel</button>
                        <button type="submit" class="btn btn-premium-pink">Add Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

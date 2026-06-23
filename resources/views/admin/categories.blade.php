@extends('layouts.admin')

@section('title', 'Categories Management – Jenny Beauty & Jewelry')
@section('page_title', 'Category Management')

@section('content')

    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <span class="text-muted small">Manage catalog departments</span>
        <button class="btn btn-premium-pink" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            <i class="bi bi-plus-lg"></i> Add Category
        </button>
    </div>

    
    <div class="card border-0 shadow-sm p-4 shadow-sm" style="background-color: var(--card-bg); border-radius: 20px;">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-muted small">
                        <th scope="col" style="border-bottom-width: 1px; width: 60px;">Image</th>
                        <th scope="col" style="border-bottom-width: 1px;">Name</th>
                        <th scope="col" style="border-bottom-width: 1px;">Slug</th>
                        <th scope="col" style="border-bottom-width: 1px;">Description</th>
                        <th scope="col" style="border-bottom-width: 1px;" class="text-center">Products</th>
                        <th scope="col" style="border-bottom-width: 1px;" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td class="py-3">
                                <img src="{{ $category->image }}" alt="{{ $category->name }}" class="rounded-3" style="width: 50px; height: 50px; object-fit: cover;">
                            </td>
                            <td class="py-3 fw-bold small">{{ $category->name }}</td>
                            <td class="py-3 text-muted small">{{ $category->slug }}</td>
                            <td class="py-3 text-muted small text-truncate" style="max-width: 250px;">{{ $category->description }}</td>
                            <td class="py-3 text-center fw-bold small">{{ $category->products()->count() }}</td>
                            <td class="py-3 text-end">
                                <button class="btn btn-sm btn-light border me-1" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editCategoryModal-{{ $category->id }}"
                                        title="Edit Category">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <a href="{{ route('admin.categories.delete', $category->id) }}" 
                                   class="btn btn-sm btn-light border text-danger" 
                                   onclick="return confirm('Are you sure you want to delete this category? All products in it will be deleted!')"
                                   title="Delete Category">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>

                        
                        <div class="modal fade" id="editCategoryModal-{{ $category->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg" style="background-color: var(--card-bg); border-radius: 20px;">
                                    <div class="modal-header border-bottom" style="border-color: var(--border-color) !important;">
                                        <h5 class="modal-title display-font">Edit Category</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-body p-4">
                                            <div class="mb-3">
                                                <label for="edit_name-{{ $category->id }}" class="form-label small fw-bold">Category Name</label>
                                                <input type="text" class="form-control form-control-custom" id="edit_name-{{ $category->id }}" name="name" value="{{ $category->name }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="edit_image-{{ $category->id }}" class="form-label small fw-bold">Image URL</label>
                                                <input type="url" class="form-control form-control-custom" id="edit_image-{{ $category->id }}" name="image" value="{{ $category->image }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="edit_description-{{ $category->id }}" class="form-label small fw-bold">Description</label>
                                                <textarea class="form-control form-control-custom" id="edit_description-{{ $category->id }}" name="description" rows="3">{{ $category->description }}</textarea>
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
    </div>

    
    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="background-color: var(--card-bg); border-radius: 20px;">
                <div class="modal-header border-bottom" style="border-color: var(--border-color) !important;">
                    <h5 class="modal-title display-font">Add Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="name" class="form-label small fw-bold">Category Name</label>
                            <input type="text" class="form-control form-control-custom" id="name" name="name" placeholder="e.g. Lipsticks" required>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label small fw-bold">Upload Image</label>
                            <input type="file" class="form-control form-control-custom" id="image" name="image" accept="image/*" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label small fw-bold">Description</label>
                            <textarea class="form-control form-control-custom" id="description" name="description" rows="3" placeholder="Category brief details..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top p-3" style="border-color: var(--border-color) !important;">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal" style="border-radius: 50px;">Cancel</button>
                        <button type="submit" class="btn btn-premium-pink">Add Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

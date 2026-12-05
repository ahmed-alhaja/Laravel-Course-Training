@extends('layouts.dashboard')

@section('title', 'create New Category')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">

                <!-- Header -->
                <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-semibold">Create New Category</h5>
                </div>

                <!-- Form -->
                <div class="card-body p-4">
                    <form action="#" method="POST" enctype="multipart/form-data">

                        <!-- Category Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold text-dark">Category Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control"
                                placeholder="e.g. Electronics, Fashion...">
                        </div>

                        <!-- Parent Category -->
                        <div class="mb-3">
                            <label for="parent_id" class="form-label fw-semibold text-dark">Parent Category <span
                                    class="text-muted small">(Optional)</span></label>
                            <select name="parent_id" id="parent_id" class="form-select">
                                <option value="">-- None (Main Category) --</option>
                                <option value="1">Category 1</option>
                                <option value="2">Category 2</option>
                            </select>
                        </div>

                        <!-- Category Image -->
                        <div class="mb-4">
                            <label for="image" class="form-label fw-semibold text-dark">Category Image <span
                                    class="text-muted small">(Optional)</span></label>
                            <input type="file" name="image" id="image" accept="image/*" class="form-control">
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-info text-dark fw-semibold py-2">
                                Save Category
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection

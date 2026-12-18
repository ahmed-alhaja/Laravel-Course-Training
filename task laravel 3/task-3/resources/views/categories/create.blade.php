@extends('layouts.dashboard')

@section('title', 'Create Categories')
@section('content')

    <div class="card border shadow-sm rounded-4 overflow-hidden" style="max-width: 650px; background-color: #f8f9fa;">

        <!-- Form Header -->
        <div class="px-4 py-3 d-flex align-items-center gap-2"
            style="background-color: #495057; border-bottom: 1px solid #6c757d;">

            <span class="rounded-circle" style="width: 9px; height: 9px; background-color: #8fc9e8;"></span>

            <h2 class="mb-0 fs-6 fw-bold" style="color: #c5e8fa;">
                Create New Category
            </h2>
        </div>

        <!-- Form Body -->
        <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data" class="p-4">

            @csrf

            <!-- Category Name -->
            <div class="mb-4">
                <label for="name" class="form-label fw-semibold small" style="color: #495057;">
                    Category Name
                </label>

                <input type="text" name="name" id="name" placeholder="Enter category name..."
                    class="form-control">
            </div>

            <!-- Parent Category -->
            <div class="mb-4">
                <label for="parent_id" class="form-label fw-semibold small" style="color: #495057;">
                    Parent Category
                    <span class="text-secondary fw-normal">(Optional)</span>
                </label>

                <select name="parent_id" id="parent_id" class="form-select">
                    <option value="">-- Main Category (No Parent) --</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Image Upload -->
            <div class="mb-4">
                <label for="image" class="form-label fw-semibold small" style="color: #495057;">
                    Image
                </label>

                <input type="file" name="image" id="image" accept="image/*" class="form-control">
            </div>

            <!-- Buttons -->
            <div class="pt-4 border-top d-flex justify-content-end gap-2">

                <a href="#" class="btn btn-light border px-4 btn-sm fw-semibold" style="color: #495057;">
                    Cancel
                </a>

                <button type="submit" class="btn btn-sm px-4 fw-semibold text-white"
                    style="background-color: #6c9fbd; border-color: #6c9fbd;">
                    Create
                </button>

            </div>

        </form>
    </div>

@endsection

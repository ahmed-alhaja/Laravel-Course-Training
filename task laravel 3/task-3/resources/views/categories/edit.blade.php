@extends('layouts.dashboard')

@section('title', 'Edit Category')
@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="max-width: 650px; background-color: #ffffff;">

        <!-- Header -->
        <div class="px-4 py-3 d-flex align-items-center justify-content-between" style="background-color: #495057;">

            <div class="d-flex align-items-center gap-2">
                <span class="rounded-circle" style="width: 9px; height: 9px; background-color: #8fc9e8;"></span>

                <h2 class="mb-0 fs-6 fw-bold text-white">
                    Edit Category
                </h2>
            </div>

            <span class="badge rounded-pill" style="background-color: #6c9fbd; color: #fff;">
                Update
            </span>
        </div>

        <!-- Form Body -->
        <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data"
            class="p-4">

            @csrf
            @method('PATCH')

            <!-- Category Name -->
            <div class="mb-4">
                <label for="name" class="form-label fw-semibold small text-secondary">
                    Category Name
                </label>

                <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}"
                    placeholder="Enter category name..." class="form-control">
            </div>

            <!-- Parent Category -->
            <div class="mb-4">
                <label for="parent_id" class="form-label fw-semibold small text-secondary">
                    Parent Category
                    <span class="text-muted fw-normal">(Optional)</span>
                </label>

                <select name="parent_id" id="parent_id" class="form-select">

                    <option value="">-- Main Category (No Parent) --</option>

                    @foreach ($categories as $item)
                        <option value="{{ $item->id }}"
                            {{ old('parent_id', $category->parent_id) == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <!-- Image Upload -->
            <div class="mb-4">
                <label for="image" class="form-label fw-semibold small text-secondary">
                    Category Image
                </label>

                <input type="file" name="image" id="image" accept="image/*" class="form-control">

                @if ($category->image)
                    <div class="mt-3">
                        <small class="text-secondary d-block mb-2 fw-semibold">
                            Current Image
                        </small>

                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                            class="rounded-3 border shadow-sm" style="width: 110px; height: 90px; object-fit: cover;">
                    </div>
                @endif

                <div class="form-text">
                    Leave empty to keep the current image.
                </div>
            </div>

            <!-- Buttons -->
            <div class="pt-4 border-top d-flex justify-content-end gap-2">

                <a href="{{ route('categories.index') }}"
                    class="btn btn-light border px-4 btn-sm fw-semibold text-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-sm px-4 fw-semibold text-white shadow-sm"
                    style="background-color: #6c9fbd; border-color: #6c9fbd; transition: all 0.2s;"
                    onmouseover="this.style.backgroundColor='#2878b5'; this.style.borderColor='#2878b5';"
                    onmouseout="this.style.backgroundColor='#6c9fbd'; this.style.borderColor='#6c9fbd';">
                    Update Category
                </button>

            </div>

        </form>
    </div>

@endsection

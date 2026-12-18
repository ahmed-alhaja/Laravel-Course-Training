@extends('layouts.dashboard')

@section('title', 'Edit Post')
@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-dark text-white py-3">
                    <h5 class="mb-0 fw-semibold">Add New Item</h5>
                </div>

                <div class="card-body p-4">
                    {{-- متنساش enctype="multipart/form-data" عشان رفع الصور يشتغل --}}
                    <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <!-- Name Field -->
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Name</label>
                            <input type="text" name="name" id="name" value="{{ $post->name }}"
                                class="form-control @error('name') is-invalid @enderror" placeholder="Enter name..."
                                required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description Field -->
                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Description</label>
                            <textarea name="description" id="description" rows="4"
                                class="form-control @error('description') is-invalid @enderror" placeholder="Write a detailed description..."
                                required>{{ $post->description }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Image Field -->

                        <div class="mb-4">
                            <label for="image" class="form-label fw-semibold">Image</label>
                            <input type="file" name="image" id="image" accept="image/*"
                                class="form-control @error('image') is-invalid @enderror" required>

                            @if ($post->image)
                                <div class="mt-3">
                                    <small class="text-secondary d-block mb-2 fw-semibold">
                                        Current Image
                                    </small>

                                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->name }}"
                                        class="rounded-3 border shadow-sm"
                                        style="width: 110px; height: 90px; object-fit: cover;">
                                </div>
                            @endif

                            <div class="form-text">Supported formats: JPG, PNG, WEBP.</div>

                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit & Cancel Buttons -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary px-4">Cancel</a>
                            <button type="submit" class="btn btn-info text-dark fw-semibold px-4">create</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

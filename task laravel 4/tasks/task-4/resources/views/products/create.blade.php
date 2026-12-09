@extends('layouts.dashboard')
@section('title', 'Create Products')
@section('page-name', 'Create Products')

@section('content')
    <div class="max-w-2xl bg-stone-50 rounded-xl shadow-sm border border-gray-300/80 overflow-hidden">
        <!-- Form Header (Dark Navy + Caramel Accent) -->
        <div class="px-6 py-4 bg-gray-900 border-b border-gray-800 flex items-center gap-2.5">
            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
            <h2 class="text-base font-bold tracking-wide text-amber-400">Create New Product</h2>
        </div>

        <!-- Form Body -->
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf
            <!-- Name / Title -->
            <div>
                <label for="title" class="block text-sm font-semibold text-gray-800 mb-1.5">Title</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}"
                    placeholder="Enter post title..."
                    class="w-full px-3.5 py-2.5 text-sm text-gray-900 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition">
                @error('title')
                    <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- short_description -->
            <div>
                <label for="short_description"
                    class="block text-sm font-semibold text-gray-800 mb-1.5">short_description</label>
                <input name="short_description" id="short_description" rows="4" value="{{ old('short_description') }}"
                    placeholder="Write short_description here..."
                    class="w-full px-3.5 py-2.5 text-sm text-gray-900 bg-white border border-gray-300 
                    rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition">
                @error('short_description')
                    <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>


            <!-- long_description -->
            <div>
                <label for="long_description"
                    class="block text-sm font-semibold text-gray-800 mb-1.5">long_description</label>
                <textarea name="long_description" id="long_description" rows="4" placeholder="Write long_description here..."
                    class="w-full px-3.5 py-2.5 text-sm text-gray-900 bg-white border border-gray-300 
                    rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition">{{ old('long_description') }}</textarea>
                @error('long_description')
                    <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>


            <!-- Image Upload -->
            <div>
                <label for="image" class="block text-sm font-semibold text-gray-800 mb-1.5">Image</label>
                <input type="file" name="image" id="image" accept="image/*"
                    class="block w-full text-sm text-gray-700 file:mr-4 file:py-2.5 file:px-4 file:rounded-l-lg file:border-0 file:text-xs file:font-semibold file:bg-gray-900 file:text-amber-400 hover:file:bg-gray-800 border border-gray-300 rounded-lg cursor-pointer bg-white transition">
                @error('image')
                    <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>


            <!-- Buttons -->
            <div class="pt-4 border-t border-gray-200 flex items-center justify-end gap-3">
                <a href=""
                    class="px-4 py-2 text-xs font-semibold text-gray-800 uppercase tracking-widest bg-white border border-gray-300 rounded-md hover:bg-gray-100 transition">
                    Cancel
                </a>

                <x-button>
                    Create
                </x-button>
            </div>
        </form>
    </div>
@endsection

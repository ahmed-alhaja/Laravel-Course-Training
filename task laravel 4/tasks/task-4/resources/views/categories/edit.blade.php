@extends('layouts.dashboard')
@section('title', 'Create Categories')
@section('page-name', 'Create Categories')
@section('content')
    <div class="max-w-2xl bg-stone-50 rounded-xl shadow-sm border border-gray-300/80 overflow-hidden">
        <!-- Form Header (Dark Navy + Caramel Accent) -->
        <div class="px-6 py-4 bg-gray-900 border-b border-gray-800 flex items-center gap-2.5">
            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
            <h2 class="text-base font-bold tracking-wide text-amber-400">Create New Category</h2>
        </div>

        <!-- Form Body -->
        <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data"
            class="p-6 space-y-5">
            @csrf
            @method('PATCH')
            <!-- Category Name -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-800 mb-1.5">CategoryName</label>
                <input type="text" name="name" id="name" value="{{ $category->name }}"
                    placeholder="Enter category name..."
                    class="w-full px-3.5 py-2.5 text-sm text-gray-900 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition">
            </div>

            <!-- Parent Category (parent_id) -->
            <div>
                <label for="parent_id" class="block text-sm font-semibold text-gray-800 mb-1.5">
                    Parent Category <span class="text-xs font-normal text-gray-500">(Optional)</span>
                </label>
                <select name="parent_id" id="parent_id"
                    class="w-full px-3.5 py-2.5 text-sm text-gray-900 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition">
                    <option value="">-- Main Category (No Parent) --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Image Upload -->
            <div>
                <label for="image" class="block text-sm font-semibold text-gray-800 mb-1.5">Image</label>
                <input type="file" name="image" id="image" accept="image/*"
                    class="block w-full text-sm text-gray-700 file:mr-4 file:py-2.5 file:px-4 file:rounded-l-lg file:border-0 file:text-xs file:font-semibold file:bg-gray-900 file:text-amber-400 hover:file:bg-gray-800 border border-gray-300 rounded-lg cursor-pointer bg-white transition">
            </div>

            <!-- Buttons -->
            <div class="pt-4 border-t border-gray-200 flex items-center justify-end gap-3">
                <a href="#"
                    class="px-4 py-2 text-xs font-semibold text-gray-800 uppercase tracking-widest bg-white border border-gray-300 rounded-md hover:bg-gray-100 transition">
                    Cancel
                </a>

                <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-amber-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-amber-500 focus:bg-amber-500 active:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 shadow-sm transition ease-in-out duration-150">
                    Create
                </button>
            </div>

        </form>
    </div>
@endsection

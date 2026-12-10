@extends('layouts.dashboard')
@section('title', 'Categories')
@section('page-name', 'Categories')
@section('page-actions')
    <x-button href="{{ route('categories.create') }}" class="hover:bg-rose-900">
        + Create Category
    </x-button>
@endsection
@section('content')
    <div class="bg-stone-50 rounded-xl shadow-sm border border-gray-300/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <!-- Table Header (Dark Navy + Caramel Text) -->
                <thead>
                    <tr
                        class="bg-gray-900 border-b border-gray-800 text-xs font-bold uppercase tracking-wider text-amber-400">
                        <th class="px-6 py-4">#</th>
                        <th class="px-6 py-4">Image</th>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Parent Category</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <!-- Table Body -->
                <tbody class="divide-y divide-gray-200 text-sm text-gray-800 bg-white">
                    <!-- Row 1: Main Category -->
                    @forelse ($categories as $key => $category)
                        <tr class="hover:bg-amber-50/50 transition">
                            <td class="px-6 py-4 font-semibold text-gray-900">{{ ++$key }}</td>
                            <td class="px-6 py-4">
                                <img src="{{ asset('storage/' . $category->image) }}" alt="not image"
                                    class="w-16 h-16 rounded-lg object-cover border border-gray-200">
                            </td>
                            <td class="px-6 py-4 font-semibold text-gray-900">{{ $category->name }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-900 text-amber-400 border border-gray-700">
                                    {{ $category->parent->name ?? 'this is parent' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('categories.edit', $category->id) }}"
                                        class="px-3 py-1.5 text-xs font-semibold text-amber-950 bg-amber-100 border border-amber-300 rounded-md hover:bg-amber-200 transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST"
                                        class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-3 py-1.5 text-xs font-semibold text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-rose-900 hover:text-stone-100 hover:border-rose-900 transition cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-4 text-center text-rose-950">
                                No categories found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">
        {{ $categories->links() }}
    </div>
@endsection

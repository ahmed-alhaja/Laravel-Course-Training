@extends('layouts.dashboard')

@section('title', 'Show Categories')
@section('content')
    <div class="card shadow-sm border-0 rounded-3 overflow-hidden">

        <!-- Header -->
        <div class="card-header bg-dark text-white py-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-semibold">All Categories</h5>

            <a href="{{ route('categories.create') }}" class="btn btn-info text-dark fw-semibold btn-sm px-3">
                + Add New Category
            </a>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light text-secondary small text-uppercase">
                    <tr>
                        <th scope="col" class="ps-4 py-3" style="width: 7%;">#</th>
                        <th scope="col" class="py-3" style="width: 15%;">Image</th>
                        <th scope="col" class="py-3" style="width: 25%;">Category Name</th>
                        <th scope="col" class="py-3" style="width: 25%;">Parent Category</th>
                        <th scope="col" class="text-end pe-4 py-3" style="width: 28%;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($categories as $key => $category)
                        <tr class="hover:bg-amber-50/50 transition">

                            <td class="ps-4 py-3 fw-semibold text-gray-900">
                                {{ ++$key }}
                            </td>

                            <td class="py-3">
                                <img src="{{ asset('storage/' . $category->image) }}" alt="not image"
                                    class="rounded-lg border border-gray-200 object-cover"
                                    style="width: 55px; height: 55px;">
                            </td>

                            <td class="py-3 fw-semibold text-gray-900">
                                {{ $category->name }}
                            </td>

                            <td class="py-3">
                                <span
                                    class="d-inline-flex align-items-center px-3 py-1 rounded-pill text-xs font-semibold bg-gray-900 text-amber-400 border border-gray-700">
                                    {{ $category->parent->name ?? 'this is parent' }}
                                </span>
                            </td>

                            <td class="py-3 pe-4">
                                <div class="d-flex align-items-center justify-content-end gap-2">

                                    <!-- Edit Button -->
                                    <a href="{{ route('categories.edit', $category->id) }}"
                                        class="px-3 py-2 text-xs font-semibold text-amber-950 bg-amber-100 border border-amber-300 rounded-md hover:bg-sky-600 hover:text-white hover:border-sky-600 transition-all duration-200">
                                        Edit
                                    </a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST"
                                        class="m-0">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="px-3 py-2 text-xs font-semibold text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-rose-700 hover:text-white hover:border-rose-700 transition-all duration-200">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-rose-950">
                                No categories found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
@endsection

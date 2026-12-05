@extends('layouts.dashboard')

@section('title', 'Show Categories')

@section('content')
    <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
        <!-- Header -->
        <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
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
                        <th scope="col" class="ps-4">#</th>
                        <th scope="col">Image</th>
                        <th scope="col">Category Name</th>
                        <th scope="col">Parent Category</th>
                        <th scope="col" class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="ps-4 fw-semibold text-muted">1</td>
                        <td>
                            <img src="" alt="" class="rounded-2 object-fit-cover border" width="55"
                                height="55">
                        </td>
                        <td class="fw-semibold text-dark">Electronics</td>
                        <td>
                            <span class="badge bg-dark text-info px-2 py-1">Main Category</span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-2">
                                <a href="#" class="btn btn-outline-dark btn-sm px-3">Edit</a>
                                <form action="#" method="POST" class="d-inline">
                                    <button type="submit" class="btn btn-outline-danger btn-sm px-3">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="ps-4 fw-semibold text-muted">2</td>
                        <td>
                            <img src="" alt="" class="rounded-2 object-fit-cover border" width="55"
                                height="55">
                        </td>
                        <td class="fw-semibold text-dark">Laptops</td>
                        <td>
                            <span class="badge bg-light text-dark border px-2 py-1">Electronics</span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-2">
                                <a href="#" class="btn btn-outline-dark btn-sm px-3">Edit</a>
                                <form action="#" method="POST" class="d-inline">
                                    <button type="submit" class="btn btn-outline-danger btn-sm px-3">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection

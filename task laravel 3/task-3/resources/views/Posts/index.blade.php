@extends('layouts.dashboard')

@section('title', 'Show Posts')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <!-- Top Bar -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center rounded-3">
                    <h5 class="mb-0 fw-semibold">Posts Feed</h5>
                    <a href="{{ route('posts.create') }}" class="btn btn-info text-dark fw-semibold btn-sm px-3">
                        + Create Post
                    </a>
                </div>
            </div>

            <div class="d-flex flex-column gap-4">
                @foreach ($posts as $key => $post)
                    {{-- @dd(asset($post->image)) --}}
                    <div class="card shadow-sm border-0 rounded-3 overflow-hidden">

                        <div
                            class="card-header bg-white border-0 pt-3 pb-2 px-3 d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-dark text-info fw-bold d-flex align-items-center justify-content-center"
                                    style="width: 40px; height: 40px;">
                                    {{ ++$key }}
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold text-dark">{{ $post->name }}</h6>
                                    <small class="text-muted" style="font-size: 0.75rem;">
                                        {{ $post->created_at ? $post->created_at->diffForHumans() : 'Just now' }}
                                    </small>
                                </div>
                            </div>
                            <div class="d-flex gap-1">
                                <a href="{{ route('posts.edit', $post->id) }}"
                                    class="btn btn-light btn-sm text-dark border">Edit</a>
                                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light btn-sm text-danger border">Delete</button>
                                </form>
                            </div>
                        </div>

                        <div class="card-body pt-1 pb-3 px-3">
                            <p class="card-text text-dark mb-0" style="line-height: 1.6;">
                                {{ $post->description }}
                            </p>
                        </div>


                        @if ($post->image)
                            {{-- @dd(asset('storage/' . $post->image)) --}}
                            <div class="bg-light border-top overflow-hidden" style="aspect-ratio: 3 / 2;">
                                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->name }}"
                                    class="w-100 h-100" style="object-fit: cover; object-position: center;" loading="lazy">
                            </div>
                        @endif


                    </div>
                @endforeach
            </div>

        </div>
    </div>
@endsection

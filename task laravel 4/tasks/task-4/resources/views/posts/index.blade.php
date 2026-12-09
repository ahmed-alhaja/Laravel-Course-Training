@extends('layouts.dashboard')
@section('title', 'Posts')
@section('page-name', 'Posts')
@section('page-actions')
    <x-button href="{{ route('posts.create') }}">
        + Create Post
    </x-button>
@endsection

@section('content')

    <div class="max-w-2xl mx-auto space-y-6">
        @forelse ($posts as $post)
            <article class="bg-stone-50 rounded-xl shadow-sm border border-gray-300/80 overflow-visible">
                <!-- Post Header (Dark Navy + Caramel) -->
                <div
                    class="px-5 py-3.5 bg-gray-900 border-b border-gray-800 rounded-t-xl flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span
                            class="w-9 h-9 rounded-full bg-amber-600/20 border border-amber-500/40 flex items-center justify-center text-amber-400 font-bold text-sm shrink-0">
                            {{ mb_substr( auth()->user()->name, 0, 1) }}
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-amber-400 leading-tight">{{ $post->title }}</h3>
                            <span class="text-xs text-gray-400">{{ $post->created_at?->diffForHumans() }}</span>
                        </div>
                    </div>

                    <!-- 3 Vertical Dots Dropdown (Edit & Delete) -->
                    <div class="relative post-dropdown-container">
                        <button type="button" onclick="togglePostMenu(this)"
                            class="p-1.5 rounded-lg text-amber-400 hover:bg-gray-800 focus:outline-none transition cursor-pointer"
                            aria-label="Post options">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div
                            class="post-dropdown-menu hidden absolute right-0 mt-2 w-36 bg-gray-900 border border-gray-700 rounded-lg shadow-lg py-1.5 z-50">
                            <a href="#"
                                class="flex items-center gap-2 px-4 py-2 text-xs font-semibold text-amber-300 hover:bg-gray-800 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                <span>Edit</span>
                            </a>

                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full flex items-center gap-2 px-4 py-2 text-xs font-semibold text-rose-400 hover:bg-gray-800 transition text-left cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    <span>Delete</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Post Text / Description -->
                <div
                    class="p-5 bg-white text-sm text-gray-800 leading-relaxed whitespace-pre-line {{ !$post->image ? 'rounded-b-xl' : '' }}">
                    {{ $post->description }}
                </div>

                <!-- Post Image -->
                @if ($post->image)
                    <div class="bg-gray-100 border-t border-gray-200 rounded-b-xl overflow-hidden">
                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->name }}"
                            class="w-full max-h-[450px] object-cover">
                    </div>
                @endif
            </article>
        @empty
            <div class="bg-stone-50 rounded-xl shadow-sm border border-gray-300/80 p-8 text-center text-sm text-gray-600">
                No posts found.
            </div>
        @endforelse
    </div>


    {{-- show paginate --}}
    <div class="mt-6">
        {{ $posts->links() }}
    </div>


    <script>
        function togglePostMenu(button) {
            const menu = button.nextElementSibling;

            document.querySelectorAll('.post-dropdown-menu').forEach(el => {
                if (el !== menu) el.classList.add('hidden');
            });
            menu.classList.toggle('hidden');
        }


        document.addEventListener('click', function(e) {
            if (!e.target.closest('.post-dropdown-container')) {
                document.querySelectorAll('.post-dropdown-menu').forEach(el => {
                    el.classList.add('hidden');
                });
            }
        });
    </script>

@endsection

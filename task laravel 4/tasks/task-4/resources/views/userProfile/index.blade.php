@extends('layouts.dashboard')

@section('title', 'Profile')
@section('page-name', 'My Profile')

@section('content')

    <div class="max-w-6xl mx-auto space-y-6 select-none">

        {{-- Profile Header --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

            {{-- Cover --}}
            <div class="h-48 md:h-64 relative bg-gradient-to-r from-slate-900 via-slate-700 to-amber-600">

                <img src="https://images.unsplash.com/photo-1519608487953-e999c86e7455?w=1400" alt="Cover"
                    class="w-full h-full object-cover opacity-60">

                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent pointer-events-none"></div>

                {{-- Cover Dropdown --}}
                <details class="absolute top-4 right-4 z-20">

                    <summary
                        class="list-none cursor-pointer w-10 h-10 flex items-center justify-center rounded-xl bg-black/40 text-white backdrop-blur-md hover:bg-black/60 transition">
                        <i class="fa-solid fa-camera"></i>
                    </summary>

                    <div
                        class="absolute right-0 mt-2 w-52 bg-white rounded-xl shadow-xl border border-gray-100 overflow-hidden">

                        <a href="#"
                            class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 transition">

                            <i class="fa-regular fa-eye text-amber-600"></i>
                            View Cover Photo

                        </a>

                        <label
                            class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 transition cursor-pointer border-t border-gray-100">

                            <i class="fa-solid fa-camera-rotate text-amber-600"></i>
                            Change Cover Photo

                            <input type="file" accept="image/*" class="hidden">

                        </label>

                    </div>

                </details>

            </div>


            {{-- Profile Info --}}
            <div class="px-6 md:px-10 pb-7">

                <div class="flex flex-col md:flex-row md:items-end md:justify-between">

                    {{-- Avatar --}}
                    <div class="-mt-16 relative z-20">

                        <details class="relative">

                            <summary class="list-none cursor-pointer">

                                <div class="relative group">

                                    <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=300"
                                        alt="Profile Picture"
                                        class="w-32 h-32 rounded-2xl object-cover border-4 border-white shadow-lg">

                                    <div
                                        class="absolute inset-0 rounded-2xl bg-black/0 group-hover:bg-black/30 transition flex items-center justify-center">

                                        <i
                                            class="fa-solid fa-camera text-white opacity-0 group-hover:opacity-100 transition text-xl"></i>

                                    </div>

                                </div>

                            </summary>

                            {{-- Profile Dropdown --}}
                            <div
                                class="absolute left-0 top-full mt-3 w-52 bg-white rounded-xl shadow-xl border border-gray-100 overflow-hidden z-30">

                                <a href="#"
                                    class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 transition">

                                    <i class="fa-regular fa-eye text-amber-600"></i>
                                    View Profile Photo

                                </a>

                                <label
                                    class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 transition cursor-pointer border-t border-gray-100">

                                    <i class="fa-solid fa-camera-rotate text-amber-600"></i>
                                    Change Profile Photo

                                    <input type="file" accept="image/*" class="hidden">

                                </label>

                            </div>

                        </details>

                    </div>


                    {{-- Actions --}}
                    <div class="flex gap-3 mt-5 md:mt-0">

                        <button type="button"
                            class="px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-700 transition duration-300 shadow-sm">

                            <i class="fa-solid fa-pen-to-square mr-2"></i>
                            Edit Profile

                        </button>

                        <button type="button"
                            class="w-11 h-11 flex items-center justify-center rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-100 transition">

                            <i class="fa-solid fa-ellipsis"></i>

                        </button>

                    </div>

                </div>


                {{-- Name & Bio --}}
                <div class="mt-5">

                    <h2 class="text-2xl font-bold text-slate-900">
                        Ahmed Abdelmonem
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Web Developer
                    </p>

                    <p class="text-gray-600 text-sm mt-4 max-w-2xl leading-7">
                        Passionate about web development, technology and building
                        creative digital experiences. Always learning something new.
                    </p>

                    <div class="flex flex-wrap gap-5 mt-4 text-sm text-gray-500">

                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-location-dot text-amber-600"></i>
                            Egypt
                        </span>

                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-calendar-days text-amber-600"></i>
                            Joined December 2026
                        </span>

                    </div>

                </div>


                {{-- Statistics --}}
                <div class="grid grid-cols-3 max-w-xl gap-3 mt-7 pt-6 border-t border-gray-100">

                    <div class="text-center">

                        <h3 class="text-2xl font-bold text-slate-900">
                            {{ $postsUser->count() }}
                        </h3>

                        <p class="text-xs text-gray-500 mt-1">
                            Posts
                        </p>

                    </div>

                    <div class="text-center border-x border-gray-100">

                        <h3 class="text-2xl font-bold text-slate-900">
                            1.2k
                        </h3>

                        <p class="text-xs text-gray-500 mt-1">
                            Followers
                        </p>

                    </div>

                    <div class="text-center">

                        <h3 class="text-2xl font-bold text-slate-900">
                            320
                        </h3>

                        <p class="text-xs text-gray-500 mt-1">
                            Following
                        </p>

                    </div>

                </div>

            </div>

        </div>


        {{-- My Posts Section --}}
        <div class="space-y-5">

            {{-- Section Heading --}}
            <div class="flex items-center justify-between">

                <div class="flex items-center gap-3">

                    <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">

                        <i class="fa-solid fa-layer-group text-lg"></i>

                    </div>

                    <div>

                        <h2 class="text-xl font-bold text-slate-900">
                            My Posts
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            Posts shared by me
                        </p>

                    </div>

                </div>

                <span class="text-xs font-semibold text-amber-700 bg-amber-50 border border-amber-100 px-3 py-2 rounded-lg">

                    <i class="fa-solid fa-newspaper mr-1"></i>
                    My Activity

                </span>

            </div>


            {{-- Posts Grid --}}
            <div class="w-full min-w-0 space-y-6">
                @foreach ($postsUser as $postuser)
                    <article
                        class="group w-full md:w-[65%] mx-auto min-w-0 bg-white rounded-2xl border border-gray-200 shadow-sm
                   hover:shadow-md transition duration-300 overflow-visible relative">

                        <!-- Post Header -->
                        <div class="flex items-center justify-between p-4">

                            <div class="flex items-center gap-3 min-w-0">

                                <img src="https://i.pravatar.cc/100?img=12" alt="User"
                                    class="w-10 h-10 shrink-0 rounded-full object-cover ring-2 ring-amber-100">

                                <div class="min-w-0">
                                    <h3 class="text-sm font-bold text-gray-800 truncate">
                                        {{ $postuser->user->name }}
                                    </h3>

                                    <p class="text-xs text-gray-400 mt-0.5 truncate">
                                        December 23, 2026 · 2 hours ago
                                    </p>
                                </div>

                            </div>

                            <!-- Post Options -->
                            <details class="relative shrink-0">

                                <summary aria-label="Post options"
                                    class="list-none cursor-pointer w-8 h-8 flex items-center justify-center rounded-lg
                               text-gray-500 hover:bg-gray-100 transition select-none">
                                    <i class="fa-solid fa-ellipsis"></i>
                                    <span class="text-xs leading-none tracking-widest">•••</span>
                                </summary>

                                <!-- Dropdown -->
                                <div
                                    class="absolute right-0 top-9 z-30 w-36 bg-white
                               rounded-xl border border-gray-200 shadow-lg py-1.5">


                                    <a href="{{ route('posts.edit', $postuser->id) }}"
                                        class="w-full flex items-center gap-2.5 px-3.5 py-2 text-xs sm:text-sm text-gray-600
                                   hover:bg-blue-50 hover:text-blue-600 transition text-left">

                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />

                                        </svg>

                                        <span>Edit</span>

                                    </a>

                                    <form action="{{ route('posts.destroy', $postuser->id) }}" method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="w-full flex items-center 
                                            gap-2.5 px-3.5 py-2 text-xs sm:text-sm
                                             text-gray-600
                                                hover:bg-red-50 hover:text-rose-800 transition text-left">

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">

                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />

                                            </svg>

                                            <span>Delete</span>

                                        </button>

                                    </form>

                                </div>

                            </details>

                        </div>

                        <!-- Post Content -->
                        <div class="px-4 pb-3 min-w-0">

                            <span
                                class="inline-block text-[11px] font-semibold text-amber-700 bg-amber-50
                           px-2.5 py-1 rounded-full mb-2">
                                Technology
                            </span>

                            <h2 class="text-base sm:text-lg font-bold text-gray-800 mb-1.5 break-words">
                                {{ $postuser->title }}
                            </h2>

                            <p class="text-xs sm:text-sm leading-6 text-gray-600 break-words">
                                {{ $postuser->description }}
                            </p>

                        </div>

                        <!-- Post Image -->
                        <div class="px-4">
                            @if ($postuser->image)
                                <div
                                    class="bg-gray-100 border-t border-gray-200
                                rounded-b-xl overflow-hidden">

                                    <img src="{{ asset('storage/' . $postuser->image) }}" alt="{{ $postuser->title }}"
                                        class="w-full max-h-[450px] object-cover
                                   transition-transform duration-500
                                   hover:scale-[1.02]">

                                </div>
                            @else
                                <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085" alt="Post Image"
                                    class="w-full max-h-[220px] object-cover rounded-xl">
                        </div>
                @endif

                <!-- Likes and Comments Count -->
                <div
                    class="flex items-center justify-between px-4 py-2.5 mt-1.5
                       text-xs text-gray-500">

                    <div class="flex items-center gap-1.5">
                        <span
                            class="w-4 h-4 flex items-center justify-center
                               rounded-full bg-blue-500 text-white text-[9px]">
                            <i class="fa-solid fa-thumbs-up"></i>
                        </span>

                        <span>124 Likes</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span>18 Comments</span>
                        <span>5 Shares</span>
                    </div>

                </div>

                <div class="border-t border-gray-100 mx-4"></div>

                <!-- Post Actions -->
                <div class="grid grid-cols-3 gap-2 px-4 py-2">

                    <button type="button"
                        class="flex items-center justify-center gap-2 py-2 rounded-lg
                           text-xs sm:text-sm font-medium text-gray-500
                           hover:text-blue-600 hover:bg-blue-50 transition">

                        <i class="fa-regular fa-thumbs-up text-sm sm:text-base"></i>
                        <span>Like</span>

                    </button>

                    <button type="button"
                        class="flex items-center justify-center gap-2 py-2 rounded-lg
                           text-xs sm:text-sm font-medium text-gray-500
                           hover:text-amber-600 hover:bg-amber-50 transition">

                        <i class="fa-regular fa-comment text-sm sm:text-base"></i>
                        <span>Comment</span>

                    </button>

                    <button type="button"
                        class="flex items-center justify-center gap-2 py-2 rounded-lg
                           text-xs sm:text-sm font-medium text-gray-500
                           hover:text-green-600 hover:bg-green-50 transition">

                        <i class="fa-solid fa-share text-sm sm:text-base"></i>
                        <span>Share</span>

                    </button>

                </div>

                </article>
                @endforeach
            </div>

            <script>
                document.addEventListener('click', function(event) {
                    document.querySelectorAll('details').forEach(function(dropdown) {
                        if (!dropdown.contains(event.target)) {
                            dropdown.removeAttribute('open');
                        }
                    });
                });
            </script>

        </div>

    </div>

@endsection


<script>
    document.addEventListener('click', function(event) {

        document.querySelectorAll('details').forEach(function(dropdown) {

            if (!dropdown.contains(event.target)) {
                dropdown.removeAttribute('open');
            }

        });

    });
</script>

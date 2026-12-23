@extends('layouts.dashboard')
@section('title', 'Home')
@section('content')
    <div class="min-h-screen bg-[#F7F4EF] p-5 md:p-8">

        <!-- Welcome Hero -->
        <section class="relative overflow-hidden rounded-2xl bg-[#172235] p-8 md:p-12 mb-10 shadow-lg">

            <div class="absolute -right-16 -top-20 w-72 h-72 rounded-full bg-[#C18A50]/20 blur-3xl"></div>
            <div class="absolute -left-16 -bottom-20 w-64 h-64 rounded-full bg-[#702D43]/30 blur-3xl"></div>

            <div class="relative z-10 max-w-2xl">

                <span class="inline-block bg-[#C18A50]/20 text-[#E5B879] px-4 py-2 rounded-full text-sm font-semibold">
                    WELCOME TO MYBLOG
                </span>

                <h1 class="text-4xl md:text-5xl font-bold text-white mt-6 leading-tight">
                    Discover Stories <br>
                    <span class="text-[#D9A45F]">That Matter.</span>
                </h1>

                <p class="text-gray-300 mt-5 leading-7 text-base md:text-lg">
                    Explore interesting articles, discover new topics,
                    and stay updated with the latest stories.
                </p>

                <a href="{{ route('posts.index') }}"
                    class="inline-flex items-center gap-2 mt-8 bg-[#C18A50] text-white px-7 py-3.5 rounded-lg font-semibold shadow-md hover:bg-[#702D43] hover:-translate-y-1 transition duration-300">
                    Explore Posts
                    <span>→</span>
                </a>

            </div>

            <div
                class="hidden lg:flex absolute right-16 top-1/2 -translate-y-1/2
                    w-64 h-64 rounded-full border border-[#C18A50]/40
                    items-center justify-center">

                <div
                    class="w-48 h-48 rounded-full bg-[#C18A50]/15
                        flex items-center justify-center text-8xl">
                    📚
                </div>

            </div>

        </section>


        <!-- Posts Section -->
        <section id="posts" class="mb-14">

            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-7">

                <div>
                    <span class="text-[#C18A50] text-sm font-bold uppercase tracking-widest">
                        Our Blog
                    </span>

                    <h2 class="text-3xl font-bold text-[#172235] mt-2">
                        Latest Posts
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Discover our latest articles and stories.
                    </p>
                </div>

                <a href="{{ route('posts.index') }}" class="text-[#C18A50] font-bold hover:text-[#702D43] transition">
                    View All Posts →
                </a>

            </div>


            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-7">

                <!-- Post 1 -->

                @foreach ($posts->take(3) as $post)
                    <article
                        class="bg-white rounded-2xl overflow-hidden border border-[#E9DFD2]
                            shadow-sm hover:shadow-xl hover:-translate-y-1
                            hover:border-[#702D43] transition duration-300 group">

                        <div class="relative overflow-hidden">
                            @if ($post->image)
                                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->name }}"
                                    class="w-full h-full object-cover">
                            @else
                                <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800"
                                    alt="Programming"
                                    class="w-full h-56 object-cover group-hover:scale-110 transition duration-500">
                            @endif

                            <span
                                class="absolute top-4 left-4 bg-[#172235] text-[#E5B879]
                                 px-4 py-2 rounded-lg text-xs font-bold">
                                {{ $post->title }}
                            </span>
                        </div>

                        <div class="p-6">

                            <p class="text-xs text-gray-400 mb-3">
                                {{ $post->created_at?->diffForHumans() }}
                            </p>

                            <h3 class="text-base font-bold text-[#172235] group-hover:text-[#702D43] transition">
                                {{ $post->description }}
                            </h3>

                            <p class="text-gray-500 text-sm leading-7 mt-3">
                                Learn the basics of programming and discover
                                modern web development technologies.
                            </p>

                            <div class="border-t border-[#EEE7DE] mt-6 pt-5">
                                <a href="#"
                                    class="inline-flex items-center gap-2
                                           text-[#C18A50] font-bold text-sm
                                           group-hover:text-[#702D43] transition">
                                    Read Article <span>→</span>
                                </a>
                            </div>

                        </div>
                    </article>
                @endforeach



            </div>
        </section>


        <!-- Categories Section -->
        <section id="categories">

            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-7 gap-4">
                <div>
                    <span class="text-[#C18A50] text-sm font-bold uppercase tracking-widest">
                        Browse Topics
                    </span>

                    <h2 class="text-3xl font-bold text-[#172235] mt-2">
                        Explore Categories
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Find articles based on your favorite topics.
                    </p>
                </div>

                <a href="{{ route('categories.index') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl
                  bg-[#172235] text-white text-sm font-bold
                  hover:bg-[#702D43] transition duration-300 self-start sm:self-auto">
                    View All Categories
                    <span>→</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                @foreach ($categories->take(4) as $category)
                    <a href="{{ route('categories.show', $category->id) }}"
                        class="bg-white border border-[#E9DFD2] rounded-2xl p-6
                      hover:bg-[#172235] hover:border-[#702D43]
                      hover:shadow-xl transition duration-300 group">

                        <div
                            class="w-14 h-14 rounded-xl bg-[#F5EBDD] text-[#A66D36]
                           flex items-center justify-center text-3xl overflow-hidden
                           group-hover:bg-[#702D43] group-hover:text-white transition">
                            @if ($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                                    class="w-full h-full object-cover">
                            @else
                                📁
                            @endif
                        </div>

                        <h3
                            class="text-lg font-bold text-[#172235] mt-5
                           group-hover:text-[#E5B879] transition">
                            {{ $category->name }}
                        </h3>

                        <p class="text-gray-500 text-sm mt-2 group-hover:text-gray-300">
                            {{ $category->description ?? 'Explore ' . $category->name . ' articles.' }}
                        </p>

                        <div
                            class="mt-5 text-[#C18A50] font-bold text-sm
                           group-hover:text-[#E5B879]">
                            Explore →
                        </div>

                    </a>
                @endforeach

            </div>

        </section>

    </div>


@endsection

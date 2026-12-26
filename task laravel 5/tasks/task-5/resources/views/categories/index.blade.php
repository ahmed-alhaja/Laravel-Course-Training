  @extends('layouts.dashboard')
  @section('title', 'Category Create')
  @section('content')
      <!-- Main Content -->
      <main class="max-w-6xl mx-auto px-6 py-10">

          <!-- Header -->
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
              <div>
                  <h1 class="text-2xl font-bold text-[#f8f5f0]">Categories</h1>
                  <p class="text-sm text-[#c68b59] mt-1">Manage and organize your categories</p>
              </div>
              <a href="{{ route('categories.create') }}"
                  class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-[#c68b59] hover:bg-[#b57a48] text-[#0b132b] text-sm font-semibold transition shadow-lg">
                  + New Category
              </a>
          </div>

          <!-- Table Card -->
          <div class="bg-[#111c3a] border border-[#c68b59]/25 rounded-2xl shadow-xl overflow-hidden">
              <div class="overflow-x-auto">
                  <table class="w-full text-left border-collapse">
                      <thead>
                          <tr
                              class="bg-[#0b132b]/70 border-b border-[#c68b59]/20 text-xs uppercase tracking-wider text-[#c68b59]">
                              <th class="px-6 py-4 font-semibold">#</th>
                              <th class="px-6 py-4 font-semibold">Image</th>
                              <th class="px-6 py-4 font-semibold">Name</th>
                              <th class="px-6 py-4 font-semibold">Slug</th>
                              <th class="px-6 py-4 font-semibold">Description</th>
                              <th class="px-6 py-4 font-semibold">Status</th>
                              <th class="px-6 py-4 font-semibold text-right">Actions</th>
                          </tr>
                      </thead>
                      <tbody class="divide-y divide-[#c68b59]/15 text-sm">

                          <!-- Sample Row 1 -->
                          @forelse ($categories as $key => $category)
                              <tr class="hover:bg-[#0b132b]/40 transition">
                                  <td class="px-6 py-4 text-[#f8f5f0]/70">{{ ++$key }}</td>
                                  <td class="px-6 py-4">
                                      <img src="  {{ asset('storage/' . $category->image) }}" alt="Category"
                                          class="w-12 h-12 rounded-lg object-cover border border-[#c68b59]/30">
                                  </td>
                                  <td class="px-6 py-4 font-medium text-[#f8f5f0]">{{ $category->name }}</td>
                                  <td class="px-6 py-4 text-[#f8f5f0]/60 font-mono text-xs">{{ $category->slug }}</td>
                                  <td class="px-6 py-4 text-[#f8f5f0]/70 max-w-xs truncate">
                                      {{ $category->description }}
                                  </td>
                                  @if ($category->status == true)
                                      <td class="px-6 py-4">
                                          <span
                                              class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-900/40 text-emerald-300 border border-emerald-500/30">
                                              Active
                                          </span>
                                      </td>
                                  @else
                                      <td class="px-6 py-4">
                                          <span
                                              class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#800020]/30 text-[#e06c75] border border-[#800020]/50">
                                              Inactive
                                          </span>
                                      </td>
                                  @endif

                                  <td class="px-6 py-4 text-right whitespace-nowrap">
                                      <div class="inline-flex items-center gap-2">
                                          <a href="#"
                                              class="px-3 py-1.5 rounded-lg border border-[#c68b59]/40 text-[#c68b59] hover:bg-[#c68b59] hover:text-[#0b132b] text-xs font-medium transition">
                                              Edit
                                          </a>
                                          <form method="POST" action="{{ route('categories.destroy', $category->id) }}">
                                              @csrf
                                              @method('DELETE')
                                              <button type="submit"
                                                  class="px-3 py-1.5 rounded-lg border border-[#800020]/60 text-[#e06c75] hover:bg-[#800020] hover:text-[#f8f5f0] text-xs font-medium transition">
                                                  Delete
                                              </button>
                                          </form>
                                      </div>
                                  </td>
                              </tr>
                          @empty
                              <span
                                  class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-900/40 text-emerald-300 border border-emerald-500/30">
                                  no data
                              </span>
                              </td>
                          @endforelse

                      </tbody>
                  </table>
              </div>
          </div>

      </main>
  @endsection

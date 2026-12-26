  @extends('layouts.dashboard')
  @section('title', 'Category Create')
  @section('content')
      <!-- Main Content -->
      <main class="max-w-2xl mx-auto px-6 py-10">

          <!-- Header -->
          <div class="mb-8">
              <a href="#" class="text-sm text-[#c68b59] hover:underline">← Back to Categories</a>
              <h1 class="text-2xl font-bold text-[#f8f5f0] mt-2">Create New Category</h1>
              <p class="text-sm text-[#f8f5f0]/60 mt-1">Fill in the details below to add a new category.</p>
          </div>

          <!-- Form Card -->
          <div class="bg-[#111c3a] border border-[#c68b59]/25 rounded-2xl shadow-xl p-8">
              <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                  @csrf
                  <!-- Category Name -->
                  <div>
                      <label for="name" class="block text-sm font-medium text-[#f8f5f0] mb-1.5">
                          Category Name
                      </label>
                      <input id="name" type="text" name="name" placeholder="e.g. Smart Watches"
                          class="w-full rounded-lg bg-[#0b132b] border border-[#c68b59]/30 px-4 py-2.5 text-[#f8f5f0] placeholder-[#f8f5f0]/30 focus:outline-none focus:ring-2 focus:ring-[#c68b59] focus:border-transparent transition">
                  </div>

                  <!-- Description -->
                  <div>
                      <label for="description" class="block text-sm font-medium text-[#f8f5f0] mb-1.5">
                          Description
                      </label>
                      <textarea id="description" name="description" rows="4" placeholder="Write a brief description..."
                          class="w-full rounded-lg bg-[#0b132b] border border-[#c68b59]/30 px-4 py-2.5 text-[#f8f5f0] placeholder-[#f8f5f0]/30 focus:outline-none focus:ring-2 focus:ring-[#c68b59] focus:border-transparent transition"></textarea>
                  </div>

                  <!-- Image Upload with Preview -->
                  <div>
                      <label class="block text-sm font-medium text-[#f8f5f0] mb-1.5">
                          Category Image
                      </label>
                      <label for="image"
                          class="flex flex-col items-center justify-center w-full h-44 border-2 border-dashed border-[#c68b59]/40 rounded-xl cursor-pointer bg-[#0b132b] hover:border-[#c68b59] transition overflow-hidden relative">

                          <div id="upload-placeholder" class="flex flex-col items-center justify-center py-6">
                              <svg class="w-9 h-9 mb-2 text-[#c68b59]" fill="none" stroke="currentColor"
                                  viewBox="0 0 24 24">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                              </svg>
                              <p class="text-sm text-[#f8f5f0]/80">
                                  <span class="text-[#c68b59] font-medium">Click to upload</span> or drag and drop
                              </p>
                              <p class="text-xs text-[#f8f5f0]/40 mt-1">PNG, JPG, WEBP (Max 2MB)</p>
                          </div>

                          <img id="image-preview" src="" alt="Preview" class="hidden w-full h-full object-cover">
                          <input id="image" type="file" name="image" class="hidden" onchange="previewImage(event)">
                      </label>
                  </div>

                  <!-- Status Toggle -->
                  <div class="flex items-center gap-3">
                      <input id="status" type="checkbox" name="status" checked
                          class="w-4 h-4 rounded border-[#c68b59]/40 bg-[#0b132b] text-[#c68b59] focus:ring-[#c68b59]">
                      <label for="status" class="text-sm text-[#f8f5f0]/90 cursor-pointer">
                          Active (visible in store)
                      </label>
                  </div>

                  <!-- Actions -->
                  <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#c68b59]/15">
                      <a href="#"
                          class="px-5 py-2.5 rounded-lg border border-[#c68b59]/40 text-[#f8f5f0] hover:bg-[#0b132b] text-sm font-medium transition">
                          Cancel
                      </a>
                      <button type="submit"
                          class="px-6 py-2.5 rounded-lg bg-[#c68b59] hover:bg-[#b57a48] text-[#0b132b] text-sm font-semibold transition shadow-lg">
                          Save Category
                      </button>
                  </div>

              </form>
          </div>

      </main>

      <script>
          function previewImage(event) {
              const file = event.target.files[0];
              if (!file) return;
              const reader = new FileReader();
              reader.onload = function(e) {
                  const img = document.getElementById('image-preview');
                  const placeholder = document.getElementById('upload-placeholder');
                  img.src = e.target.result;
                  img.classList.remove('hidden');
                  placeholder.classList.add('hidden');
              };
              reader.readAsDataURL(file);
          }
      </script>
  @endsection

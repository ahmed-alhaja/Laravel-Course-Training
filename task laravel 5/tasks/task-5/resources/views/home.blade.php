  @extends('layouts.dashboard')
  @section('title', 'dashboard')
  @section('content')
      <main class="max-w-6xl mx-auto px-6 py-10">

          <!-- Header -->
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
              <div>
                  <h1 class="text-2xl font-bold text-[#f8f5f0]">Welcome Back</h1>
                  <p class="text-sm text-[#c68b59] mt-1">Overview of your categories and products</p>
              </div>
              <div class="flex items-center gap-3">
                  <a href="{{ route('categories.create') }}"
                      class="px-4 py-2 rounded-lg border border-[#c68b59]/40 text-[#f8f5f0] hover:bg-[#111c3a] text-sm font-medium transition">
                      + New Category
                  </a>
                  <a href="#"
                      class="px-4 py-2 rounded-lg bg-[#c68b59] hover:bg-[#b57a48] text-[#0b132b] text-sm font-semibold transition shadow">
                      + New Product
                  </a>
              </div>
          </div>

          <!-- Stats Cards -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-10">
              <div class="bg-[#111c3a] border border-[#c68b59]/25 rounded-2xl p-6 shadow-lg">
                  <p class="text-sm text-[#c68b59] font-medium">Categories</p>
                  <p class="text-4xl font-bold text-[#f8f5f0] mt-2">12</p>
              </div>

              <div class="bg-[#111c3a] border border-[#c68b59]/25 rounded-2xl p-6 shadow-lg">
                  <p class="text-sm text-[#c68b59] font-medium">Products</p>
                  <p class="text-4xl font-bold text-[#f8f5f0] mt-2">48</p>
              </div>

              <div class="bg-[#111c3a] border border-[#c68b59]/25 rounded-2xl p-6 shadow-lg">
                  <p class="text-sm text-[#c68b59] font-medium">Active Users</p>
                  <p class="text-4xl font-bold text-[#f8f5f0] mt-2">5</p>
              </div>
          </div>

          <!-- Quick Links -->
          <div class="bg-[#111c3a] border border-[#c68b59]/25 rounded-2xl p-6 shadow-lg">
              <h2 class="text-lg font-semibold text-[#f8f5f0] mb-4">Quick Actions</h2>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <a href="#"
                      class="flex items-center justify-between p-4 rounded-xl bg-[#0b132b] border border-[#c68b59]/20 hover:border-[#c68b59] transition">
                      <div>
                          <p class="font-medium text-[#f8f5f0]">Manage Categories</p>
                          <p class="text-xs text-[#f8f5f0]/60 mt-0.5">View, add, edit, or delete categories</p>
                      </div>
                      <span class="text-[#c68b59] text-lg">→</span>
                  </a>

                  <a href="#"
                      class="flex items-center justify-between p-4 rounded-xl bg-[#0b132b] border border-[#c68b59]/20 hover:border-[#c68b59] transition">
                      <div>
                          <p class="font-medium text-[#f8f5f0]">Manage Products</p>
                          <p class="text-xs text-[#f8f5f0]/60 mt-0.5">View, add, edit, or delete products</p>
                      </div>
                      <span class="text-[#c68b59] text-lg">→</span>
                  </a>
              </div>
          </div>

      </main>
  @endsection

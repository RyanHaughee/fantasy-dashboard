<template>
  <header class="bg-gray-800 text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center py-6">
        <div class="flex items-center">
          <h1 class="text-2xl font-bold text-white">
            Fantasy Football Dashboard
          </h1>
        </div>
        <nav class="hidden md:flex space-x-8">
          <a href="#" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
            Dashboard
          </a>
          <a href="#" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
            Leagues
          </a>
          <a href="#" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
            Players
          </a>
        </nav>
        <div class="md:hidden">
          <!-- Mobile menu button -->
          <button class="text-gray-300 hover:text-white">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup lang="ts">
// Header component logic will go here
</script> 
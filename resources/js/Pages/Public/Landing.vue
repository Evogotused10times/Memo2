<script setup>
import { useForm } from '@inertiajs/vue3'
import { ArrowRight } from 'lucide-vue-next'
</script>

<template>
  <div class="min-h-screen flex flex-col justify-center items-center bg-gradient-to-b from-green-50 to-white text-gray-800 px-6">
    <!-- Logo / Title -->
    <h1 class="text-4xl font-extrabold text-green-700 tracking-wide">MemoraBeth</h1>
    <p class="mt-3 text-lg text-gray-600 text-center max-w-lg">
      An advanced alternative for burial services at <span class="font-medium">Bethany Memorial Park, Tubigon</span>.
    </p>

    <!-- Action -->
    <a
      href="Public/Apply"
      class="mt-8 flex items-center gap-2 px-6 py-3 bg-green-600 text-white text-lg font-medium rounded-2xl shadow-lg hover:bg-green-700 transition-all"
    >
      Apply for Burial Services
      <ArrowRight class="w-5 h-5" />
    </a>
    <a :href="route('login')" 
       class="mt-4 text-green-700 underline hover:text-green-900">
      Admin Login
    </a>
    <!-- Footer -->
    <footer class="mt-12 text-sm text-gray-500">
      © 2025 MemoraBeth. All rights reserved.
    </footer>
  </div>
</template>

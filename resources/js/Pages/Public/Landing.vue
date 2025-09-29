<script setup>
import { ArrowRight, LogIn } from 'lucide-vue-next'
</script>

<template>
  <div class="min-h-screen flex flex-col justify-center items-center bg-gradient-to-b from-green-50 via-white to-green-50 text-gray-800 px-6">
    <!-- Logo / Title -->
    <h1 class="text-5xl font-extrabold text-green-700 tracking-tight drop-shadow-sm">
      MemoraBeth
    </h1>
    <p class="mt-4 text-lg text-gray-600 text-center max-w-xl leading-relaxed">
      A modern and reliable platform for managing <br />
      <span class="font-semibold text-green-700">burial services</span> at
      <span class="font-medium">Bethany Memorial Park, Tubigon</span>.
    </p>

    <!-- Actions -->
    <div class="mt-10 flex flex-col items-center gap-4 w-full max-w-sm">
      <a
        href="Public/Apply"
        class="w-full flex items-center justify-center gap-3 px-6 py-4 bg-green-600 text-white text-lg font-semibold rounded-xl shadow-md hover:shadow-lg hover:bg-green-700 transition-all"
      >
        Apply for Burial Services
        <ArrowRight class="w-5 h-5" />
      </a>

      <a
        :href="route('login')"
        class="w-full flex items-center justify-center gap-2 px-6 py-3 border border-green-600 text-green-700 text-base font-medium rounded-xl hover:bg-green-50 transition-all"
      >
        <LogIn class="w-4 h-4" />
        Admin Login
      </a>
    </div>

    <!-- Footer -->
    <footer class="mt-16 text-sm text-gray-500">
      © {{ new Date().getFullYear() }} MemoraBeth · All rights reserved.
    </footer>
  </div>
</template>

<script setup>
import { useForm, Link } from '@inertiajs/vue3'
import { Mail, Lock, LogIn } from 'lucide-vue-next'

const form = useForm({
  email: '',
  password: ''
})

function submit() {
  form.post(route('login'))
}
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-green-50 via-white to-green-100 px-6">
    <!-- Outer Card -->
    <div class="w-full max-w-md bg-white/90 backdrop-blur-md border border-green-100 shadow-2xl rounded-2xl p-8">
      <!-- Brand Header -->
      <div class="text-center mb-8">
        <div class="flex justify-center mb-3">
          <div class="h-14 w-14 rounded-2xl bg-green-600 flex items-center justify-center">
            <span class="text-white text-xl font-extrabold">MB</span>
          </div>
        </div>
        <h1 class="text-3xl font-extrabold text-green-700 tracking-tight">MemoraBeth</h1>
        <p class="mt-1 text-gray-500 text-sm">Administrator Access Portal</p>
      </div>

      <!-- Login Form -->
      <form @submit.prevent="submit" class="space-y-6">
        <!-- Email -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
          <div class="relative">
            <Mail class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" />
            <input
              v-model="form.email"
              type="email"
              placeholder="admin@example.com"
              class="w-full pl-9 pr-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
            />
          </div>
          <p v-if="form.errors.email" class="text-red-500 text-sm mt-1">{{ form.errors.email }}</p>
        </div>

        <!-- Password -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
          <div class="relative">
            <Lock class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" />
            <input
              v-model="form.password"
              type="password"
              placeholder="••••••••"
              class="w-full pl-9 pr-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
            />
          </div>
          <p v-if="form.errors.password" class="text-red-500 text-sm mt-1">{{ form.errors.password }}</p>
        </div>

        <!-- Submit -->
        <button
          type="submit"
          class="w-full flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white py-2.5 rounded-lg font-semibold transition-all duration-200"
          :disabled="form.processing"
        >
          <LogIn class="w-5 h-5" />
          Log in
        </button>
      </form>

      <!-- Links -->
      <div class="mt-8 text-center space-y-2">
        <Link href="/" class="inline-flex items-center gap-1 text-green-700 hover:text-green-800 text-sm font-medium transition">
          ← Back to Landing Page
        </Link>
        <p class="text-xs text-gray-400">© {{ new Date().getFullYear() }} MemoraBeth · All rights reserved</p>
      </div>
    </div>
  </div>
</template>

<style scoped>
/* Add subtle motion and elegance */
input {
  transition: all 0.2s ease;
}
input:focus {
  box-shadow: 0 0 0 3px rgba(34,197,94,0.15);
}
</style>

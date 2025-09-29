<script setup>
import { useForm, Link } from '@inertiajs/vue3'

const form = useForm({
  email: '',
  password: ''
})

const submit = () => {
  form.post(route('login'))
}
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-b from-green-50 to-white px-6">
    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-md">
      <!-- Header -->
      <div class="text-center mb-6">
        <h1 class="text-3xl font-extrabold text-green-700">Admin Login</h1>
        <p class="mt-1 text-gray-500 text-sm">Access your administrator dashboard</p>
      </div>

      <!-- Form -->
      <form @submit.prevent="submit" class="space-y-5">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
          <input
            v-model="form.email"
            type="email"
            placeholder="admin@example.com"
            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
          />
          <span v-if="form.errors.email" class="text-red-500 text-sm">{{ form.errors.email }}</span>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
          <input
            v-model="form.password"
            type="password"
            placeholder="••••••••"
            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
          />
          <span v-if="form.errors.password" class="text-red-500 text-sm">{{ form.errors.password }}</span>
        </div>

        <!-- Submit -->
        <button
          type="submit"
          class="w-full bg-green-600 hover:bg-green-700 text-white py-2.5 rounded-lg font-medium transition"
          :disabled="form.processing"
        >
          Log in
        </button>
      </form>

      <!-- Extra links -->
      <div class="mt-6 text-center space-y-2">
        <Link href="/" class="text-green-600 hover:text-green-800 text-sm font-medium">
          ← Back to Landing Page
        </Link>
        <p class="text-xs text-gray-400">© 2025 MemoraBeth. All rights reserved.</p>
      </div>
    </div>
  </div>
</template>

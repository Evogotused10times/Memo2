<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-b from-green-50 to-white px-6 py-12">
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-xl p-8">
      <!-- Header -->
      <div class="text-center mb-8">
        <h1 class="text-3xl font-extrabold text-green-700">Burial Service Application</h1>
        <p class="mt-2 text-gray-600">Fill in the details below to apply for burial services.</p>
      </div>

      <!-- Back to Home -->
      <div class="flex justify-end mb-6">
        <button 
          type="button" 
          class="btn-landing"
          @click="goHome"
        >
          Back to Home
        </button>
      </div>

      <!-- Form -->
      <form @submit.prevent="submit" class="space-y-6">
        <!-- Applicant -->
        <section>
          <h2 class="text-lg font-semibold text-gray-800 mb-2">Applicant Details</h2>
          <div class="grid gap-4">
            <input v-model="form.applicant_name" placeholder="Full name (e.g. Juan dela Cruz)" class="input" />
            <input v-model="form.applicant_email" placeholder="Email (Gmail preferred)" class="input" />
            <input v-model="form.applicant_phone" placeholder="Phone (09xx or landline)" class="input" />
            <small class="text-xs text-gray-500">Provide an active phone number for updates.</small>
          </div>
        </section>

        <!-- Deceased -->
        <section>
          <h2 class="text-lg font-semibold text-gray-800 mb-2">Deceased Details</h2>
          <div class="grid gap-4">
            <input v-model="form.deceased_name" placeholder="Full name of deceased" class="input" />
            <input type="date" v-model="form.deceased_dod" class="input" />
            <input v-model="form.deceased_age" placeholder="Age (optional)" class="input" />
          </div>
        </section>

        <!-- Preferences -->
        <section>
          <h2 class="text-lg font-semibold text-gray-800 mb-2">Burial Preferences</h2>
          <div class="grid gap-4">
            <select v-model="form.service_type" class="input">
              <option>Lawn Lot</option>
              <option>Garden Lot</option>
              <option>Mausoleum</option>
              <option>Ossuary</option>
            </select>

            <textarea v-model="form.remarks" placeholder="Remarks / preferred plot examples (optional)" class="input"></textarea>
            <small class="text-xs text-gray-500">Example: Preferred plot: Lot L-12, Block B2 — near entrance.</small>
          </div>
        </section>

        <!-- Actions -->
        <div class="flex gap-3 justify-end pt-4">
          <button type="submit" class="btn-primary" :disabled="form.processing">
            Submit Application
          </button>
          <button type="button" class="btn-ghost" @click="reset">Reset</button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { useForm, router } from '@inertiajs/vue3'
import Swal from 'sweetalert2'

const form = useForm({
  applicant_name: '',
  applicant_email: '',
  applicant_phone: '',
  applicant_address: '',
  facebook_messenger: '',
  next_of_kin: '',
  next_of_kin_contact: '',
  deceased_name: '',
  deceased_dod: '',
  deceased_age: '',
  service_type: 'Lawn Lot',
  preferred_plots: [],
  terms: '',
  remarks: ''
})

function goHome() {
  router.visit('/') // ✅ matches landing page navigation
}

function submit() {
  form.post(route('apply.store'), {
    onSuccess: () => {
      Swal.fire({
        icon: 'success',
        title: 'Application Submitted',
        text: 'Your application has been received. We will contact you via email shortly.',
        confirmButtonText: 'OK'
      }).then(() => {
        router.visit('/')  // ✅ redirect after confirmation
      })
      form.reset()
    }
  })
}

function reset() {
  form.reset()
}
</script>

<style scoped>
.input {
  width: 100%;
  padding: 0.75rem;
  border: 1px solid #d1d5db;
  border-radius: 10px;
  font-size: 0.95rem;
  transition: border-color 0.2s;
}
.input:focus {
  outline: none;
  border-color: #16a34a;
  box-shadow: 0 0 0 2px rgba(34,197,94,0.2);
}

.btn-primary {
  background: linear-gradient(180deg, #1f7a3a, #0f5f2a);
  color: white;
  padding: 0.7rem 1.4rem;
  border-radius: 10px;
  font-weight: 600;
  transition: background 0.2s;
}
.btn-primary:hover {
  background: #14532d;
}

.btn-ghost {
  background: transparent;
  border: 1px solid #cbd5e1;
  padding: 0.7rem 1.4rem;
  border-radius: 10px;
  font-weight: 500;
  color: #374151;
  transition: background 0.2s;
}
.btn-ghost:hover {
  background: #f1f5f9;
}

.btn-landing {
  background: #2563eb;
  color: white;
  padding: 0.6rem 1.2rem;
  border-radius: 10px;
  font-weight: 600;
  transition: background 0.2s;
}
.btn-landing:hover {
  background: #1d4ed8;
}
</style>

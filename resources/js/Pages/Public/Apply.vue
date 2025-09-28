<template>
  <div class="max-w-3xl mx-auto p-6 bg-white rounded shadow">
    <h1 class="text-2xl font-semibold mb-4">Apply for Burial Services</h1>

    <form @submit.prevent="submit">
      <section class="mb-4">
        <h2 class="font-medium">Applicant details</h2>
        <input v-model="form.applicant_name" placeholder="Full name (e.g. Juan dela Cruz)" class="input" />
        <input v-model="form.applicant_email" placeholder="Email (Gmail preferred)" class="input" />
        <input v-model="form.applicant_phone" placeholder="Phone (09xx or landline)" class="input" />
        <small class="text-xs text-gray-500">Example: If you want to be contacted by phone, write your active number.</small>
      </section>

      <section class="mb-4">
        <h2 class="font-medium">Deceased details</h2>
        <input v-model="form.deceased_name" placeholder="Full name of deceased" class="input" />
        <input type="date" v-model="form.deceased_dod" class="input" />
        <input v-model="form.deceased_age" placeholder="Age (optional)" class="input" />
      </section>

      <section class="mb-4">
        <h2 class="font-medium">Burial preferences</h2>
        <select v-model="form.service_type" class="input">
          <option>Lawn Lot</option>
          <option>Garden Lot</option>
          <option>Mausoleum</option>
          <option>Ossuary</option>
        </select>

        <textarea v-model="form.remarks" placeholder="Remarks / preferred plot examples (optional)" class="input"></textarea>
        <small class="text-xs text-gray-500">Example: Preferred plot: Lot L-12, Block B2 — near entrance.</small>
      </section>

      <div class="flex gap-2">
        <button type="submit" class="btn-primary" :disabled="form.processing">Submit application</button>
        <button type="button" class="btn-ghost" @click="reset">Reset</button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'
import Swal from 'sweetalert2'

const form = useForm({
  applicant_name:'',
  applicant_email:'',
  applicant_phone:'',
  applicant_address:'',
  facebook_messenger:'',
  next_of_kin:'',
  next_of_kin_contact:'',
  deceased_name:'',
  deceased_dod:'',
  deceased_age:'',
  service_type:'Lawn Lot',
  preferred_plots:[],
  terms:'',
  remarks:''
})

function submit(){
  form.post(route('apply.store'), {
    onSuccess: () => {
      Swal.fire({
        icon: 'success',
        title: 'Application submitted',
        text: 'Your application has been received. We will contact you via email shortly.'
      })
      form.reset()
    }
  })
}

function reset(){ form.reset() }
</script>

<style scoped>
.input { width:100%; padding:0.6rem; border:1px solid #d1d5db; margin-top:0.4rem; border-radius:6px; }
.btn-primary { background:linear-gradient(180deg,#1f7a3a,#0f5f2a); color:white; padding:0.6rem 1rem; border-radius:8px; }
.btn-ghost { background:transparent; border:1px solid #cbd5e1; padding:0.6rem 1rem; border-radius:8px; }
</style>

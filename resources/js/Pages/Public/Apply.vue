<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-green-50 to-white px-4 py-10">
    <div class="w-full max-w-3xl bg-white/80 backdrop-blur-md border border-green-100 rounded-2xl shadow-lg p-10">
      <!-- Header -->
      <div class="text-center mb-10">
        <h1 class="text-4xl font-bold text-green-700 tracking-tight">Burial Service Application</h1>
        <p class="mt-2 text-gray-600 text-sm md:text-base">
          Please fill out the form below. Fields marked with <span class="text-red-500">*</span> are required.
        </p>
      </div>

      <!-- Back to Home -->
      <div class="flex justify-end mb-6">
        <button type="button" class="btn-secondary" @click="goHome">
          <i class="fas fa-home mr-2"></i> Back to Home
        </button>
      </div>

      <!-- Form -->
      <form @submit.prevent="submit" class="space-y-10">
        <!-- Applicant Details -->
        <section>
          <h2 class="form-section-title">Applicant Details</h2>
          <div class="form-grid">
            <input v-model="form.applicant_name" placeholder="* Full name (e.g. Juan dela Cruz)" class="input" />
            <input v-model="form.applicant_email" type="email" placeholder="* Email (Gmail preferred)" class="input" />
            <input v-model="form.applicant_phone" placeholder="Phone (09xx or landline)" class="input" />
            <small class="hint">Please provide an active number for updates and confirmation.</small>
          </div>
        </section>

        <!-- Deceased Details -->
        <section>
          <h2 class="form-section-title">Deceased Details</h2>
          <div class="form-grid md:grid-cols-3">
            <input v-model="form.deceased_name" placeholder="* Full name of deceased" class="input md:col-span-2" />
            <input type="date" v-model="form.deceased_dod" class="input" />
            <input v-model="form.deceased_age" placeholder="Age (optional)" class="input md:col-span-1" />
          </div>
        </section>

        <!-- Burial Preferences -->
        <section>
          <h2 class="form-section-title">Burial Preferences</h2>
          <div class="form-grid space-y-4">
            <select v-model="form.service_type" class="input">
              <option>Lawn Lot</option>
              <option>Garden Lot</option>
              <option>Mausoleum</option>
              <option>Ossuary</option>
            </select>

            <!-- Lawn Lot -->
            <div v-if="form.service_type === 'Lawn Lot'" class="info-box bg-green-50 border-green-200">
              <label class="flex items-start gap-2">
                <input type="checkbox" v-model="form.allow_auto_assign" />
                <span>
                  I authorize Bethany Memorial staff to assign a suitable lawn lot on our behalf (standard practice).
                </span>
              </label>
              <p class="hint mt-2">
                Para sa Lawn Lot, staff ang pumipili ng akmang lote para maayos, mabilis, at magalang ang proseso.
              </p>
            </div>

            <!-- Mausoleum / Garden / Ossuary -->
            <div v-else class="info-box bg-gray-50 border-gray-200 space-y-3">
              <p class="text-sm font-medium">How would you like to choose a location?</p>
              <label class="option-row">
                <input type="radio" value="staff-guided" v-model="form.selection_mode" />
                <span>Have staff guide me on-site (recommended)</span>
              </label>
              <label class="option-row">
                <input type="radio" value="map" v-model="form.selection_mode" />
                <span>Let me choose from the map/list</span>
              </label>
              <label class="option-row">
                <input type="radio" value="near-family" v-model="form.selection_mode" />
                <span>Near a family member / same section</span>
              </label>

              <input
                v-if="form.selection_mode === 'near-family'"
                v-model="form.family_reference"
                class="input"
                placeholder="e.g. Same section as Nanay Pilar, Lot L-12"
              />
              <small class="hint">
                No need to select an exact spot here — our staff will coordinate with you respectfully.
              </small>
            </div>

            <textarea
              v-model="form.remarks"
              placeholder="Remarks (optional). Example: Preferred near entrance or shaded area."
              class="input"
            ></textarea>
          </div>
        </section>

        <!-- Religious Rites -->
        <section>
          <h2 class="form-section-title">Rites & Schedule (Optional)</h2>
          <div class="form-grid md:grid-cols-3">
            <div>
              <label class="label">Religious rites</label>
              <select v-model="form.rites" class="input">
                <option value="">—</option>
                <option>Catholic</option>
                <option>Protestant</option>
                <option>Iglesia</option>
                <option>Islam</option>
                <option>Other</option>
              </select>
            </div>
            <div>
              <label class="label">Wake preference</label>
              <input v-model="form.wake_pref" class="input" placeholder="Chapel / Home" />
            </div>
            <div>
              <label class="label">Interment window</label>
              <input v-model="form.interment_window" class="input" placeholder="e.g. Fri–Sun afternoon" />
            </div>
          </div>

          <textarea
            v-model="form.rites_notes"
            class="input mt-3"
            placeholder="Priest/Pastor contact, blessing notes, or coordination reminders (optional)"
          ></textarea>
        </section>

        <!-- Submit Actions -->
        <div class="flex flex-wrap gap-4 justify-end items-center pt-4 border-t border-gray-100 mt-6">
          <button type="button" class="btn-ghost" @click="reset">Reset</button>
          <button type="submit" class="btn-primary" :disabled="form.processing">Submit Application</button>
        </div>

        <p class="text-xs text-gray-500 mt-2 text-center">
          By submitting, you agree to receive updates via email or phone. Your information is kept confidential.
        </p>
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
  deceased_name: '',
  deceased_dod: '',
  deceased_age: '',
  service_type: 'Lawn Lot',
  remarks: '',
  allow_auto_assign: true,
  selection_mode: 'staff-guided',
  family_reference: '',
  rites: '',
  rites_notes: '',
  wake_pref: '',
  interment_window: '',
})

function goHome() {
  router.visit('/')
}

function submit() {
  form.post(route('apply.store'), {
    onSuccess: () => {
      Swal.fire({
        icon: 'success',
        title: 'Application Submitted',
        text: 'Your application has been received. We will contact you shortly.',
        confirmButtonColor: '#16a34a',
        confirmButtonText: 'OK',
      }).then(() => router.visit('/'))
      form.reset()
    },
  })
}

function reset() {
  form.reset()
}
</script>

<style scoped>
.form-section-title {
  font-size: 1.25rem;
  line-height: 1.75rem;
  font-weight: 600;
  color: #047857;
  margin-bottom: 0.75rem;
  border-left-width: 4px;
  border-left-style: solid;
  border-left-color: #34d399;
  padding-left: 0.75rem;
}
.form-grid {
  display: grid;
  gap: 1rem;
}
.input {
  width: 100%;
  padding: 0.625rem 1rem;
  border: 1px solid #d1d5db;
  border-radius: 0.5rem;
  color: #374151;
  font-size: 0.875rem;
  line-height: 1.25rem;
  transition: box-shadow 0.15s ease, border-color 0.15s ease, transform 0.05s ease;
}
.input:focus {
  outline: none;
  box-shadow: 0 0 0 4px rgba(52,211,153,0.12);
  border-color: #10b981;
}
.hint {
  font-size: 0.75rem;
  color: #6b7280;
  line-height: 1.5;
}
.info-box {
  padding: 1rem;
  border-radius: 0.5rem;
  border: 1px solid rgba(0,0,0,0.05);
  transition: all 0.15s ease;
}
.option-row {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.875rem;
  color: #374151;
}
.label {
  display: block;
  font-size: 0.75rem;
  font-weight: 500;
  color: #4b5563;
  margin-bottom: 0.25rem;
}

/* Buttons */
.btn-primary {
  background-image: linear-gradient(to bottom, #059669, #047857);
  color: #fff;
  padding: 0.625rem 1.5rem;
  border-radius: 0.5rem;
  font-weight: 600;
  box-shadow: 0 6px 18px rgba(2,6,23,0.08);
  transition: filter 0.12s ease, transform 0.06s ease;
  cursor: pointer;
  border: none;
}
.btn-primary:hover { filter: brightness(1.03); }
.btn-primary:active { transform: scale(.98); }
.btn-primary:disabled { opacity: .6; cursor: default; pointer-events: none; }

.btn-secondary {
  background-color: #2563eb;
  color: #fff;
  padding: 0.5rem 1rem;
  border-radius: 0.5rem;
  font-weight: 500;
  border: none;
  cursor: pointer;
  transition: filter .12s ease;
}
.btn-secondary:hover { background-color: #1d4ed8; }

.btn-ghost {
  background-color: transparent;
  border: 1px solid #d1d5db;
  color: #374151;
  padding: 0.625rem 1.25rem;
  border-radius: 0.5rem;
  font-weight: 500;
  cursor: pointer;
}
.btn-ghost:hover { background-color: #f3f4f6; }
</style>

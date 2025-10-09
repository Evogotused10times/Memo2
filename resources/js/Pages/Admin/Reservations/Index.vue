<script setup>
import { router } from '@inertiajs/vue3'
import { computed } from 'vue'

const props = defineProps({
  reservations: { type: Object, required: true }, // paginator
  availablePlots: { type: Array, required: true }
})

const rows = computed(() => props.reservations.data ?? [])

// Create
function createReservation(form) {
  router.post(route('admin.reservations.store'), form, {
    preserveScroll: true
  })
}

// Status update
function setStatus(id, status) {
  router.patch(route('admin.reservations.status', { reservation: id }), { status })
}

// Delete
function remove(id) {
  if (!confirm('Delete this reservation?')) return
  router.delete(route('admin.reservations.destroy', { reservation: id }))
}
</script>

<template>
  <div class="p-6 bg-gradient-to-b from-green-50 to-white min-h-screen">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold text-green-700">Lot Reservations</h1>
      <a
        :href="route('admin.map')"
        class="px-4 py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 transition"
      >Map View</a>
    </div>

    <!-- Create Reservation -->
    <div class="bg-white rounded-xl shadow p-4 mb-6">
      <h2 class="font-semibold text-gray-800 mb-3">Create Reservation</h2>
      <form
        class="grid gap-3 md:grid-cols-3"
        @submit.prevent="createReservation({
          plot_id: $refs.plot_id.value,
          reserved_by_name: $refs.name.value,
          reserved_by_email: $refs.email.value || null,
          reserved_by_phone: $refs.phone.value || null,
          application_id: $refs.application_id.value || null,
          start_date: $refs.start_date.value || null,
          expires_at: $refs.expires_at.value || null,
          notes: $refs.notes.value || null
        })"
      >
        <select ref="plot_id" class="border rounded px-2 py-2">
          <option value="" disabled selected>Select available plot</option>
          <option v-for="p in availablePlots" :key="p.id" :value="p.id">
            Lot {{ p.lot_number }} ({{ p.status }})
          </option>
        </select>
        <input ref="name" class="border rounded px-2 py-2" placeholder="Reserved by (name)" />
        <input ref="email" class="border rounded px-2 py-2" placeholder="Email (optional)" />
        <input ref="phone" class="border rounded px-2 py-2" placeholder="Phone (optional)" />
        <input ref="application_id" class="border rounded px-2 py-2" placeholder="Application ID (optional)" />
        <input ref="start_date" type="date" class="border rounded px-2 py-2" />
        <input ref="expires_at" type="date" class="border rounded px-2 py-2" />
        <input ref="notes" class="border rounded px-2 py-2 md:col-span-3" placeholder="Notes (optional)" />
        <div class="md:col-span-3">
          <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Reserve</button>
        </div>
      </form>
    </div>

    <!-- List -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
      <table class="w-full text-sm">
        <thead class="bg-green-100 text-green-800">
          <tr>
            <th class="text-left px-4 py-2">Plot</th>
            <th class="text-left px-4 py-2">Reserved By</th>
            <th class="text-left px-4 py-2">Status</th>
            <th class="text-left px-4 py-2">Dates</th>
            <th class="text-left px-4 py-2">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="r in rows" :key="r.id" class="border-t hover:bg-gray-50">
            <td class="px-4 py-2">Lot {{ r.plot?.lot_number }}</td>
            <td class="px-4 py-2">
              <div class="font-medium">{{ r.reserved_by_name }}</div>
              <div class="text-gray-500">{{ r.reserved_by_email || '—' }} · {{ r.reserved_by_phone || '—' }}</div>
            </td>
            <td class="px-4 py-2">
              <span
                :class="[
                  'px-2 py-1 rounded-full text-xs font-medium',
                  r.status === 'reserved' && 'bg-yellow-100 text-yellow-800',
                  r.status === 'confirmed' && 'bg-green-100 text-green-800',
                  ['cancelled','expired'].includes(r.status) && 'bg-gray-200 text-gray-700'
                ]"
              >{{ r.status }}</span>
            </td>
            <td class="px-4 py-2">
              <div>Start: {{ r.start_date ?? '—' }}</div>
              <div>Expires: {{ r.expires_at ?? '—' }}</div>
            </td>
            <td class="px-4 py-2 space-x-2">
              <select
                class="border rounded px-2 py-1"
                @change="setStatus(r.id, $event.target.value)"
              >
                <option disabled selected>Set status…</option>
                <option value="reserved">Reserved</option>
                <option value="confirmed">Confirmed</option>
                <option value="cancelled">Cancelled</option>
                <option value="expired">Expired</option>
              </select>
              <button
                class="text-red-600 hover:underline"
                @click="remove(r.id)"
              >Delete</button>
            </td>
          </tr>
          <tr v-if="rows.length === 0">
            <td colspan="5" class="px-4 py-6 text-center text-gray-500">No reservations yet.</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- (Optional) paginator controls could go here -->
  </div>
</template>

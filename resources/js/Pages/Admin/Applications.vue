<script setup>
import { computed, ref } from 'vue'
import { router } from '@inertiajs/vue3'
import Swal from 'sweetalert2'

// Props from controller: paginator + available plots (id, lot_number[, section])
const props = defineProps({
  applications: { type: Object, required: true }, // Laravel paginator
  availablePlots: { type: Array, default: () => [] }
})

// ---------- Local UI state ----------
const q = ref('')                         // search query
const statusFilter = ref('')              // '', 'pending', 'approved', 'denied'
const busyId = ref(null)                  // row-level loading indicator

// ---------- Derived data ----------
const rows = computed(() => props.applications?.data ?? [])
const filtered = computed(() => {
  const query = q.value.trim().toLowerCase()
  const s = statusFilter.value
  return rows.value.filter(r => {
    const matchStatus = !s || r.status === s
    if (!query) return matchStatus
    const hay =
      `${r.applicant_name ?? ''} ${r.applicant_email ?? ''} ${r.service_type ?? ''} ${r.deceased_name ?? ''}`
        .toLowerCase()
    return matchStatus && hay.includes(query)
  })
})

const counts = computed(() => {
  const c = { total: rows.value.length, pending: 0, approved: 0, denied: 0 }
  rows.value.forEach(r => { if (c[r.status] !== undefined) c[r.status]++ })
  return c
})

// ---------- Actions ----------
function refresh() {
  router.reload({ only: ['applications', 'availablePlots'] })
}

function ensureCanUpdate(app) {
  if (!app.newStatus) {
    Swal.fire('Select an action', 'Choose Approve or Deny first.', 'info')
    return false
  }
  if (app.newStatus === 'approved' && !app.assigned_plot_id) {
    Swal.fire('Assign a plot', 'Please pick an available plot before approving.', 'warning')
    return false
  }
  return true
}

function updateStatus(app) {
  if (!ensureCanUpdate(app)) return
  busyId.value = app.id

  const payload = {
    assigned_plot_id: app.assigned_plot_id ?? null,
    admin_notes: app.admin_notes ?? null
  }

  router.post(`/admin/applications/${app.id}/${app.newStatus}`, payload, {
    preserveScroll: true,
    onSuccess: () => {
      Swal.fire({
        icon: 'success',
        title: 'Updated',
        text: `Application #${app.id} marked as ${app.newStatus}.`,
        timer: 1400,
        showConfirmButton: false
      })
    },
    onError: () => Swal.fire('Error', 'Failed to update status.', 'error'),
    onFinish: () => { busyId.value = null }
  })
}

function deleteApplication(id) {
  Swal.fire({
    title: 'Delete application?',
    text: 'This cannot be undone.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Delete',
    cancelButtonText: 'Cancel'
  }).then(res => {
    if (!res.isConfirmed) return
    router.delete(`/admin/applications/${id}`, {
      onSuccess: () => Swal.fire('Deleted', 'The application was removed.', 'success'),
      onError: () => Swal.fire('Error', 'Could not delete application.', 'error')
    })
  })
}

function logout() {
  router.post('/logout', {}, { onSuccess: () => router.visit('/') })
}

function goMap() {
  router.visit(route('admin.map'))
}

function viewApplication(app) {
  if (!app?.id) return
  router.visit(route('admin.applications.show', app.id))
}

// ---------- CSV export (current filtered table) ----------
function exportCsv() {
  const cols = [
    'ID','Applicant','Email','Phone','Deceased','Service Type',
    'Status','Assigned Plot','Created At'
  ]
  const lines = [cols.join(',')]
  filtered.value.forEach(r => {
    const vals = [
      r.id,
      r.applicant_name ?? '',
      r.applicant_email ?? '',
      r.applicant_phone ?? '',
      r.deceased_name ?? '',
      r.service_type ?? '',
      r.status ?? '',
      r.assigned_plot_id ?? '',
      r.created_at ?? ''
    ]
    lines.push(vals.map(v => `"${String(v).replace(/"/g,'""')}"`).join(','))
  })
  const blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' })
  const url = URL.createObjectURL(blob)
  const a = document.createElement('a')
  a.href = url
  a.download = `applications_export_${new Date().toISOString().slice(0,10)}.csv`
  a.click()
  URL.revokeObjectURL(url)
}

// ---------- Pagination (server) ----------
function visitLink(link) {
  if (!link?.url || link.active) return
  router.visit(link.url, { preserveScroll: true })
}
</script>

<template>
  <div class="p-6 bg-gradient-to-b from-green-50 to-white min-h-screen">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-3 mb-6">
      <div>
        <h2 class="text-2xl font-extrabold text-green-700 tracking-tight">Applications</h2>
        <p class="text-sm text-gray-600">
          Review submissions, approve with plot assignment, or deny with notes.
        </p>
      </div>

      <div class="flex flex-wrap gap-2">
        
        <button @click="goMap"
                class="px-3 py-2 rounded-lg bg-blue-600 text-white text-sm hover:bg-blue-700">
          Map View
        </button>
        <button @click="refresh"
                class="px-3 py-2 rounded-lg bg-gray-100 text-gray-800 text-sm hover:bg-gray-200">
          Refresh
        </button>
        <button @click="exportCsv"
                class="px-3 py-2 rounded-lg bg-white text-gray-800 border text-sm hover:bg-gray-50">
          Export CSV
        </button>
        <button @click="logout"
                class="px-3 py-2 rounded-lg bg-red-600 text-white text-sm hover:bg-red-700">
          Logout
        </button>
      </div>
    </div>

    <!-- Filters / Stats -->
    <div class="bg-white border rounded-lg shadow-sm p-4 mb-4">
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div class="flex items-center gap-2">
          <input
            v-model="q"
            type="text"
            placeholder="Search applicant, email, service, deceased…"
            class="w-72 px-3 py-2 border rounded-lg text-sm"
          />
          <select v-model="statusFilter" class="px-3 py-2 border rounded-lg text-sm">
            <option value="">All statuses</option>
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="denied">Denied</option>
          </select>
        </div>

        <div class="flex gap-3 text-sm">
          <div class="px-3 py-1 rounded-full bg-gray-100 text-gray-700">
            Total: <span class="font-medium">{{ counts.total }}</span>
          </div>
          <div class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-800">
            Pending: <span class="font-medium">{{ counts.pending }}</span>
          </div>
          <div class="px-3 py-1 rounded-full bg-green-100 text-green-800">
            Approved: <span class="font-medium">{{ counts.approved }}</span>
          </div>
          <div class="px-3 py-1 rounded-full bg-red-100 text-red-800">
            Denied: <span class="font-medium">{{ counts.denied }}</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Table -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
      <table class="w-full text-sm text-left border-collapse">
        <thead class="bg-green-100 text-green-800 uppercase text-xs font-semibold">
          <tr>
            <th class="px-4 py-3">Applicant</th>
            <th class="px-4 py-3">Email</th>
            <th class="px-4 py-3">Service</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3">Notes</th>
            <th class="px-4 py-3 w-[260px]">Actions</th>
          </tr>
        </thead>

        <tbody>
          <tr
            v-for="app in filtered"
            :key="app.id"
            class="border-t hover:bg-gray-50 transition"
          >
            <td class="px-4 py-3 font-medium text-gray-800">
              <div class="flex flex-col">
                <span>{{ app.applicant_name }}</span>
                <span class="text-xs text-gray-500">#{{ app.id }} • {{ app.created_at?.slice(0,10) }}</span>
              </div>
            </td>

            <td class="px-4 py-3 text-gray-600">
              {{ app.applicant_email }}
            </td>

            <td class="px-4 py-3">
              {{ app.service_type }}
            </td>

            <td class="px-4 py-3">
              <span
                :class="{
                  'px-2 py-1 text-xs rounded-full font-medium': true,
                  'bg-yellow-100 text-yellow-800': app.status === 'pending',
                  'bg-green-100 text-green-800': app.status === 'approved',
                  'bg-red-100 text-red-800': app.status === 'denied'
                }"
              >
                {{ app.status }}
              </span>
              <div v-if="app.assigned_plot_id" class="text-xs text-gray-500 mt-1">
                Plot: {{ app.assigned_plot_id }}
              </div>
            </td>

            <!-- Admin notes (sent with update) -->
            <td class="px-4 py-3">
              <textarea
                v-model="app.admin_notes"
                class="w-full px-2 py-1 border rounded text-sm"
                rows="2"
                placeholder="Optional admin notes…"
              />
            </td>

            <!-- Actions column -->
            <td class="px-4 py-3">
              <div class="flex flex-col gap-2">

                <!-- Select new status -->
                <select v-model="app.newStatus" class="border rounded px-2 py-1 text-sm">
                  <option disabled value="">Select action</option>
                  <option value="approved">Approve</option>
                  <option value="denied">Deny</option>
                </select>

                <!-- Plot selection required when approving -->
                <div v-if="app.newStatus === 'approved'">
                  <label class="text-xs text-gray-600">Assign Plot</label>
                  <select v-model="app.assigned_plot_id" class="border rounded px-2 py-1 text-sm w-full">
                    <option disabled value="">Select a plot</option>
                    <option v-for="p in availablePlots" :key="p.id" :value="p.id">
                      {{ p.lot_number ?? `Plot #${p.id}` }}
                    </option>
                  </select>

                  <div v-if="!availablePlots.length" class="text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded px-2 py-1 mt-1">
                    No available plots yet.
                    <button class="underline ml-1" @click="goMap">Add/mark plots</button>
                  </div>
                </div>

                <!-- Row buttons -->
                <div class="flex flex-wrap gap-2">
                  <button
                    :disabled="busyId === app.id"
                    @click.prevent="updateStatus(app)"
                    class="bg-green-600 text-white px-3 py-1 rounded-lg hover:bg-green-700 transition text-sm disabled:opacity-50"
                  >
                    {{ busyId === app.id ? 'Saving…' : 'Update' }}
                  </button>

                  <button
                    @click="viewApplication(app)"
                    class="bg-white border px-3 py-1 rounded-lg hover:bg-gray-50 text-sm"
                  >
                    View
                  </button>

                  <button
                    @click="deleteApplication(app.id)"
                    class="bg-red-500 text-white px-3 py-1 rounded-lg hover:bg-red-600 transition text-sm"
                  >
                    Delete
                  </button>
                </div>
              </div>
            </td>
          </tr>

          <tr v-if="!filtered.length">
            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
              No applications match your filters.
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <nav v-if="applications?.links?.length" class="mt-4 flex flex-wrap gap-2">
      <button
        v-for="l in applications.links"
        :key="l.label"
        :disabled="!l.url"
        @click="visitLink(l)"
        class="px-3 py-1 rounded border text-sm"
        :class="[
          l.active ? 'bg-green-600 text-white border-green-600' : 'bg-white hover:bg-gray-50',
          !l.url ? 'opacity-50 cursor-not-allowed' : ''
        ]"
        v-html="l.label"
      />
    </nav>
  </div>
</template>

<style scoped>
textarea, select, button, input { outline: none; }
</style>

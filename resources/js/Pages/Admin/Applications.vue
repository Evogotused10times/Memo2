<script setup>
import { router } from '@inertiajs/vue3'

function updateStatus(app) {
  if (!app.newStatus) return
  router.post(`/admin/applications/${app.id}/${app.newStatus}`, {}, {
    onSuccess: () => {
      console.log(`Application ${app.id} updated to ${app.newStatus}`)
    }
  })
}

defineProps({
  applications: {
    type: Object, // paginator object
    required: true
  }
})

// logout
function logout() {
  router.post('/logout', {}, {
    onSuccess: () => {
      router.visit('/') // ✅ redirect to landing page
    }
  })
}

// delete
function deleteApplication(id) {
  if (confirm("Are you sure you want to delete this application?")) {
    router.delete(`/admin/applications/${id}`, {
      onSuccess: () => {
        alert("Application deleted successfully.")
      }
    })
  }
}
</script>

<template>
  <div class="p-6 bg-gradient-to-b from-green-50 to-white min-h-screen">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-2xl font-bold text-green-700">Applications Dashboard</h2>
      <div class="flex space-x-3">
        <button
          @click="router.visit(route('admin.map'))"
          class="px-4 py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 transition"
        >
          Map View
        </button>
        <button
          @click="logout"
          class="px-4 py-2 rounded-lg bg-red-600 text-white font-medium hover:bg-red-700 transition"
        >
          Logout
        </button>
      </div>
    </div>

    <!-- Applications Table -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
      <table class="w-full text-sm text-left border-collapse">
        <thead class="bg-green-100 text-green-800 uppercase text-xs font-semibold">
          <tr>
            <th class="px-4 py-3">Applicant</th>
            <th class="px-4 py-3">Email</th>
            <th class="px-4 py-3">Service Type</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3 text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="app in applications.data"
            :key="app.id"
            class="border-t hover:bg-gray-50 transition"
          >
            <td class="px-4 py-3 font-medium text-gray-800">{{ app.applicant_name }}</td>
            <td class="px-4 py-3 text-gray-600">{{ app.applicant_email }}</td>
            <td class="px-4 py-3">{{ app.service_type }}</td>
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
            </td>
            <td class="px-4 py-3 flex items-center justify-center gap-2">
              <select v-model="app.newStatus" class="border rounded px-2 py-1 text-sm">
                <option disabled value="">Select</option>
                <option value="approved">Approve</option>
                <option value="denied">Deny</option>
              </select>
              <button
                @click.prevent="updateStatus(app)"
                class="bg-green-600 text-white px-3 py-1 rounded-lg hover:bg-green-700 transition text-sm"
              >
                Update
              </button>
              <button
                @click="deleteApplication(app.id)"
                class="bg-red-500 text-white px-3 py-1 rounded-lg hover:bg-red-600 transition text-sm"
              >
                Delete
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

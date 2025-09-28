<script setup>
defineProps({ applications: Array });
</script>

<template>
  <div class="p-6">
    <h2 class="text-xl font-bold mb-4">Applications</h2>
    <table class="w-full border">
      <thead>
        <tr class="bg-green-100">
          <th>Name</th><th>Email</th><th>Lot Type</th><th>Status</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="app in applications" :key="app.id">
          <td>{{ app.name }}</td>
          <td>{{ app.email }}</td>
          <td>{{ app.lot_type }}</td>
          <td>{{ app.status }}</td>
          <td>
            <form :action="`/applications/${app.id}/status`" method="post">
              <select name="status" class="border rounded">
                <option value="approved">Approve</option>
                <option value="denied">Deny</option>
              </select>
              <button class="bg-green-600 text-white px-2 ml-1 rounded">Update</button>
            </form>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

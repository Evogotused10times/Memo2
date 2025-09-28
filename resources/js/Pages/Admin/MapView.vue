<template>
  <div class="flex">
    <div id="map" class="w-full h-[70vh] rounded"></div>
    <div class="w-80 p-4">
      <h3 class="font-semibold mb-2">Legend</h3>
      <ul>
        <li><span class="inline-block w-4 h-4 mr-2" :style="{background:'#28a745'}"></span> Vacant</li>
        <li><span class="inline-block w-4 h-4 mr-2" :style="{background:'#ffc107'}"></span> Reserved</li>
        <li><span class="inline-block w-4 h-4 mr-2" :style="{background:'#dc3545'}"></span> Occupied</li>
      </ul>
      <div class="mt-4">
        <input v-model="search" placeholder="Search lot number or occupant" class="input" @keyup.enter="searchPlot" />
        <button class="btn-primary mt-2" @click="searchPlot">Search</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'
import axios from 'axios'
import { Inertia } from '@inertiajs/inertia'

const search = ref('')

let map, geoLayer

onMounted(async () => {
  map = L.map('map').setView([9.744, 124.060], 17) // Tubigon approx - adjust later
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(map)

  // load plots
  const { data } = await axios.get('/api/plots') // create an API route returning plots as GeoJSON FeatureCollection
  geoLayer = L.geoJSON(data, {
    style: feature => {
      const s = feature.properties.status
      if(s==='vacant') return { color:'#28a745', fillColor:'#28a745', fillOpacity:0.5 }
      if(s==='reserved') return { color:'#ffc107', fillColor:'#ffc107', fillOpacity:0.5 }
      return { color:'#dc3545', fillColor:'#dc3545', fillOpacity:0.5 }
    },
    onEachFeature: (feature, layer) => {
      const p = feature.properties
      let html = `<strong>Lot:</strong> ${p.lot_number}<br/><strong>Status:</strong> ${p.status}`
      if(p.occupant_name) html += `<br/><strong>Occupant:</strong> ${p.occupant_name}`
      html += `<br/><button onclick="window.openPlot(${p.id})">Open</button>`
      layer.bindPopup(html)
    }
  }).addTo(map)

  // expose helper for popup button
  window.openPlot = (id) => {
    // open admin plot modal route
    Inertia.visit(route('admin.plots.index') + `?plot_id=${id}`)
  }
})

function searchPlot(){
  const q = search.value.trim().toLowerCase()
  if(!q) return
  geoLayer.eachLayer(layer=>{
    const props = layer.feature.properties
    if(props.lot_number && props.lot_number.toLowerCase().includes(q)){
      layer.openPopup()
      map.fitBounds(layer.getBounds(), { maxZoom: 19 })
    }
    if(props.occupant_name && props.occupant_name.toLowerCase().includes(q)){
      layer.openPopup()
      map.fitBounds(layer.getBounds(), { maxZoom: 19 })
    }
  })
}
</script>

<style scoped>
#map { height: 70vh; }
.input { width:100%; padding:.5rem; border:1px solid #e5e7eb; border-radius:6px; }
.btn-primary { background:linear-gradient(180deg,#1f7a3a,#0f5f2a); color:white; padding:0.5rem 0.8rem; border-radius:6px; }
</style>

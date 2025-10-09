<script setup>
import { ref, onMounted, watch } from 'vue'
import maplibregl from 'maplibre-gl'
import 'maplibre-gl/dist/maplibre-gl.css'
import axios from 'axios'
import { router } from '@inertiajs/vue3'

/** Bethany Memorial Park, Tubigon (approx) */
const CENTER = { lng: 123.95248, lat: 9.94468, zoom: 18.5 }

const map = ref(null)
const plotsSourceId = 'plots-src'
const fillLayerId  = 'plots-fill'
const lineLayerId  = 'plots-line'
const labelLayerId = 'plots-label'

const loading = ref(false)
const error = ref('')
const search = ref('')
const filterStatus = ref('')     // '', 'vacant', 'reserved', 'occupied'
const filterSection = ref('')    // '', 'A', 'B', 'C', 'D'
const totals = ref({ total: 0, vacant: 0, reserved: 0, occupied: 0 })
const selected = ref(null)

/** Color utilities */
function statusColor(s) {
  if (s === 'vacant') return '#22c55e'
  if (s === 'reserved') return '#eab308'
  if (s === 'occupied') return '#ef4444'
  return '#9ca3af'
}
function colorExpression() {
  return ['match', ['get', 'status'],
    'vacant',   statusColor('vacant'),
    'reserved', statusColor('reserved'),
    'occupied', statusColor('occupied'),
    '#9ca3af'
  ]
}

/** Filters */
function buildFilter() {
  const f = ['all']
  if (filterStatus.value)  f.push(['==', ['get', 'status'],  filterStatus.value])
  if (filterSection.value) f.push(['==', ['get', 'section'], filterSection.value])
  return f
}

/** Init Map */
function initMap() {
  map.value = new maplibregl.Map({
    container: 'mapgl',
    style: 'https://demotiles.maplibre.org/style.json',
    center: [CENTER.lng, CENTER.lat],
    zoom: CENTER.zoom,
    attributionControl: true,
  })
  map.value.addControl(new maplibregl.NavigationControl(), 'top-right')

  map.value.on('load', () => {
    loadPlots()
    registerClickHandler()
  })
}

/** Load plots data */
async function loadPlots() {
  loading.value = true
  error.value = ''
  selected.value = null

  try {
    const { data } = await axios.get(`/api/plots?t=${Date.now()}`)

    // Add or update GeoJSON source
    if (!map.value.getSource(plotsSourceId)) {
      map.value.addSource(plotsSourceId, { type: 'geojson', data })

      map.value.addLayer({
        id: fillLayerId,
        type: 'fill',
        source: plotsSourceId,
        paint: { 'fill-color': colorExpression(), 'fill-opacity': 0.55 }
      })
      map.value.addLayer({
        id: lineLayerId,
        type: 'line',
        source: plotsSourceId,
        paint: { 'line-color': '#374151', 'line-width': 0.8 }
      })
      map.value.addLayer({
        id: labelLayerId,
        type: 'symbol',
        source: plotsSourceId,
        layout: {
          'text-field': ['coalesce', ['get', 'lot_number'], ''],
          'text-size': 11,
          'text-offset': [0, 0.2],
          'text-allow-overlap': false,
          'text-optional': true,
        },
        paint: { 'text-color': '#111827', 'text-halo-width': 0.6, 'text-halo-color': '#ffffff' },
        minzoom: 18.2
      })
    } else {
      map.value.getSource(plotsSourceId).setData(data)
    }

    applyFilters()
    computeTotals(data)
    fitToData(data)
  } catch (e) {
    console.error(e)
    error.value = 'Failed to load plots.'
  } finally {
    loading.value = false
  }
}

/** Totals */
function computeTotals(fc) {
  const c = { total: 0, vacant: 0, reserved: 0, occupied: 0 }
  for (const f of fc.features) {
    c.total++
    const s = f.properties?.status
    if (s && c[s] !== undefined) c[s]++
  }
  totals.value = c
}

/** Fit bounds */
function fitToData(fc) {
  if (!fc.features.length) return
  const bounds = new maplibregl.LngLatBounds()
  fc.features.forEach(f => {
    const g = f.geometry
    if (g.type === 'Point') bounds.extend(g.coordinates)
    else if (g.type === 'Polygon') g.coordinates[0].forEach(coord => bounds.extend(coord))
    else if (g.type === 'MultiPolygon') g.coordinates.forEach(poly => poly[0].forEach(coord => bounds.extend(coord)))
  })
  if (!bounds.isEmpty()) map.value.fitBounds(bounds, { padding: 40 })
}

/** Filters + Search */
function applyFilters() {
  const filter = buildFilter()
  ;[fillLayerId, lineLayerId, labelLayerId].forEach(id => {
    if (map.value.getLayer(id)) map.value.setFilter(id, filter)
  })
}
function searchPlot() {
  const q = search.value.trim().toLowerCase()
  if (!q) return
  const src = map.value.getSource(plotsSourceId)
  if (!src) return
  const data = src._data
  if (!data) return

  const f = data.features.find(f => {
    const p = f.properties || {}
    return (p.lot_number && p.lot_number.toLowerCase().includes(q)) ||
           (p.occupant_name && p.occupant_name.toLowerCase().includes(q))
  })
  if (!f) return

  const b = new maplibregl.LngLatBounds()
  const g = f.geometry
  if (g.type === 'Point') b.extend(g.coordinates)
  else if (g.type === 'Polygon') g.coordinates[0].forEach(c => b.extend(c))
  else if (g.type === 'MultiPolygon') g.coordinates.forEach(poly => poly[0].forEach(c => b.extend(c)))
  if (!b.isEmpty()) map.value.fitBounds(b, { padding: 44, maxZoom: 20 })
}

/** Map recenter & refresh */
function recenter() {
  map.value.flyTo({ center: [CENTER.lng, CENTER.lat], zoom: CENTER.zoom })
}
function refresh() { loadPlots() }

/** Popup click handlers */
function registerClickHandler() {
  map.value.on('click', (e) => {
    const features = map.value.queryRenderedFeatures(e.point, { layers: [fillLayerId, lineLayerId] })
    if (!features.length) return
    const f = features[0]
    selected.value = f.properties

    const html = `
      <div style="font-size:12px;min-width:200px">
        <div><strong>Lot:</strong> ${f.properties.lot_number ?? '—'} 
          <span style="background:${statusColor(f.properties.status)}22;border:1px solid ${statusColor(f.properties.status)};border-radius:9999px;padding:1px 6px;margin-left:4px;font-size:10px;">
            ${f.properties.status}
          </span>
        </div>
        ${f.properties.section ? `<div><strong>Section:</strong> ${f.properties.section}</div>` : ''}
        ${f.properties.occupant_name ? `<div><strong>Occupant:</strong> ${f.properties.occupant_name}</div>` : ''}
        ${f.properties.price ? `<div><strong>Price:</strong> ₱${Number(f.properties.price).toLocaleString()}</div>` : ''}
        <div style="margin-top:8px;display:flex;gap:8px;flex-wrap:wrap">
          <button id="openPlotBtn" style="background:#16a34a;color:#fff;border:none;border-radius:6px;padding:5px 8px;cursor:pointer;">Open</button>
          <button id="deletePlotBtn" style="background:#dc2626;color:#fff;border:none;border-radius:6px;padding:5px 8px;cursor:pointer;">Delete</button>
        </div>
      </div>
    `
    new maplibregl.Popup()
      .setLngLat(e.lngLat)
      .setHTML(html)
      .addTo(map.value)

    setTimeout(() => {
      const openBtn = document.getElementById('openPlotBtn')
      const delBtn = document.getElementById('deletePlotBtn')
      if (openBtn) openBtn.onclick = () => router.visit(route('admin.plots.index', { plot_id: f.properties.id }))
      if (delBtn) delBtn.onclick = () => handleDelete(f.properties.id)
    }, 0)
  })
}

/** Delete plot */
async function handleDelete(id) {
  if (!id) return
  if (!confirm('Delete this plot? This cannot be undone.')) return
  try {
    await axios.delete(`/api/plots/${id}`)
    await loadPlots()
    alert('Plot deleted.')
  } catch (e) {
    console.error(e)
    alert('Failed to delete plot.')
  }
}

onMounted(() => { initMap() })
watch([filterStatus, filterSection], applyFilters)
</script>


<template>
  <div class="min-h-[80vh] bg-gradient-to-b from-green-50 to-white p-5 rounded-2xl border border-green-100">
    <!-- Toolbar -->
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between mb-4">
      <div>
        <h2 class="text-2xl font-extrabold text-green-700 tracking-tight">Cemetery Map (GL)</h2>
        <p class="text-sm text-gray-600">Search, filter, and manage plots by status, section, and location.</p>
      </div>

      <div class="flex flex-wrap items-center gap-2">
        <div class="flex rounded-lg overflow-hidden border border-gray-300">
          <button
            @click="router.visit(route('admin.applications.index'))"
            class="px-3 py-2 text-sm bg-white hover:bg-gray-50"
            title="Back to Dashboard"
          >← Dashboard</button>
          <button
            @click="recenter"
            class="px-3 py-2 text-sm bg-white hover:bg-gray-50 border-l border-gray-300"
            title="Recenter"
          >Recenter</button>
          <button
            @click="refresh"
            class="px-3 py-2 text-sm bg-white hover:bg-gray-50 border-l border-gray-300"
            title="Refresh"
          >Refresh</button>
        </div>

        <select v-model="filterSection" class="px-3 py-2 border rounded-lg text-sm">
          <option value="">All sections</option>
          <option value="A">Section A</option>
          <option value="B">Section B</option>
          <option value="C">Section C</option>
          <option value="D">Section D</option>
        </select>

        <select v-model="filterStatus" class="px-3 py-2 border rounded-lg text-sm">
          <option value="">All statuses</option>
          <option value="vacant">Vacant</option>
          <option value="reserved">Reserved</option>
          <option value="occupied">Occupied</option>
        </select>

        <div class="relative">
          <input
            v-model="search"
            @keyup.enter="searchPlot"
            placeholder="Search lot # or occupant…"
            class="pl-9 pr-3 py-2 border rounded-lg text-sm w-64"
          />
          <span class="absolute left-2 top-2.5 text-gray-400">🔎</span>
        </div>

        <button
          @click="searchPlot"
          class="px-3 py-2 rounded-lg bg-green-600 text-white text-sm hover:bg-green-700"
        >Search</button>

        <button
          @click="router.visit(route('admin.plots.create'))"
          class="px-3 py-2 rounded-lg bg-green-700 text-white text-sm hover:bg-green-800"
        >+ Add Plot</button>
      </div>
    </div>

    <!-- Map + Sidebar -->
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_320px] gap-4">
      <div class="relative">
        <div v-if="loading" class="absolute inset-0 z-10 bg-white/70 backdrop-blur-sm flex items-center justify-center rounded-xl">
          <div class="animate-spin rounded-full h-8 w-8 border-t-2 border-green-600"></div>
          <span class="ml-3 text-gray-700">Loading plots…</span>
        </div>
        <div v-if="error" class="absolute top-3 left-3 z-10 bg-red-50 text-red-700 border border-red-200 px-3 py-2 rounded">
          {{ error }}
        </div>
        <div id="mapgl" class="h-[70vh] rounded-xl border border-green-100 shadow-sm"></div>
      </div>

      <aside class="bg-white rounded-xl border border-green-100 shadow-sm p-4">
        <h3 class="font-semibold text-gray-800 mb-2">Legend</h3>
        <ul class="space-y-2 text-sm text-gray-700">
          <li class="flex items-center"><span class="inline-block w-4 h-4 mr-2 rounded-sm" style="background:#22c55e"></span> Vacant</li>
          <li class="flex items-center"><span class="inline-block w-4 h-4 mr-2 rounded-sm" style="background:#eab308"></span> Reserved</li>
          <li class="flex items-center"><span class="inline-block w-4 h-4 mr-2 rounded-sm" style="background:#ef4444"></span> Occupied</li>
        </ul>

        <div class="mt-6 space-y-2 text-sm">
          <div class="flex items-center justify-between"><span class="text-gray-600">Total Plots:</span><span class="font-medium">{{ totals.total }}</span></div>
          <div class="flex items-center justify-between"><span class="text-gray-600">Vacant:</span><span class="font-medium text-green-700">{{ totals.vacant }}</span></div>
          <div class="flex items-center justify-between"><span class="text-gray-600">Reserved:</span><span class="font-medium text-yellow-700">{{ totals.reserved }}</span></div>
          <div class="flex items-center justify-between"><span class="text-gray-600">Occupied:</span><span class="font-medium text-red-700">{{ totals.occupied }}</span></div>
        </div>

        <div v-if="selected" class="mt-6 border-t pt-4">
          <h4 class="font-semibold text-gray-800 mb-2">Selected Plot</h4>
          <div class="text-sm text-gray-700 space-y-1">
            <div class="flex items-center gap-2">
              <span class="text-gray-500">Lot:</span>
              <span class="font-medium">{{ selected.lot_number || '—' }}</span>
              <span
                class="px-2 py-0.5 rounded-full text-xs border"
                :style="{ borderColor: statusColor(selected.status), background: statusColor(selected.status)+'22' }"
              >
                {{ selected.status }}
              </span>
            </div>
            <div v-if="selected.section"><span class="text-gray-500">Section:</span> <span class="font-medium">{{ selected.section }}</span></div>
            <div v-if="selected.occupant_name"><span class="text-gray-500">Occupant:</span> <span class="font-medium">{{ selected.occupant_name }}</span></div>
          </div>

          <div class="mt-3 flex gap-2">
            <button
              class="flex-1 px-3 py-2 rounded-lg bg-gray-100 text-gray-800 text-sm hover:bg-gray-200"
              @click="router.visit(route('admin.plots.index', { plot_id: selected.id }))"
            >Open Details</button>

            <button
              class="px-3 py-2 rounded-lg bg-red-600 text-white text-sm hover:bg-red-700"
              @click="handleDelete(selected.id)"
            >Delete</button>
          </div>
        </div>
      </aside>
    </div>
  </div>
</template>

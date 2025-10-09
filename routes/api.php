<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Plot;
use App\Models\Section;

/**
 * Return plots as a GeoJSON FeatureCollection for the map
 */
Route::get('/plots', function () {
    $features = Plot::all()
        ->map(function ($plot) {
            // decode the correct column:
            $geom = $plot->geojson ? json_decode($plot->geojson, true) : null;

            // if there is no valid geometry, skip this plot
            if (!$geom || !isset($geom['type'])) {
                return null; // <- will be filtered out below
            }

            return [
                'type' => 'Feature',
                'geometry' => $geom, // valid GeoJSON: Point/Polygon/MultiPolygon
                'properties' => [
                    'id'            => $plot->id,
                    'lot_number'    => $plot->lot_number,
                    'status'        => $plot->status,
                    'section'       => $plot->section_code ?? null, // or section_id if that’s what you expose
                    'occupant_name' => $plot->occupant_name,
                    'price'         => $plot->price,
                ],
            ];
        })
        ->filter() // remove nulls
        ->values();

    return response()->json([
        'type' => 'FeatureCollection',
        'features' => $features,
    ]);
});
/**
 * Create a single plot (from AddPlot form)
 * Accepts either:
 *  - geometry: { type, coordinates }
 *  - OR coordinates: [[[lng,lat],...]] with optional type (defaults to "Polygon")
 */
Route::post('/plots', function (Request $request) {
    // Accept either section_id OR section_code
    $data = $request->validate([
        'section_id'   => 'nullable|exists:sections,id',
        'section_code' => 'nullable|string|exists:sections,code',
        'lot_number'   => 'required|string|max:50',
        'status'       => 'required|in:vacant,reserved,occupied',
        'block_level'  => 'nullable|string|max:50',
        'description'  => 'nullable|string',
        'price'        => 'nullable|numeric',
        'occupant_name'    => 'nullable|string|max:255',
        'occupant_contact' => 'nullable|string|max:255',
        // geometry can be a PHP array OR a JSON string
        'geometry'         => 'nullable',
    ]);

    // Resolve section id
    $sectionId = $data['section_id'] ?? null;
    if (!$sectionId && isset($data['section_code'])) {
        $sectionId = Section::where('code', $data['section_code'])->value('id');
        if (!$sectionId) {
            return response()->json([
                'errors' => ['section_code' => ['Section code not found.']]
            ], 422);
        }
    }

    // Normalize geometry: allow string or array
    $geometry = $data['geometry'] ?? null;
    if (is_string($geometry) && $geometry !== '') {
        $decoded = json_decode($geometry, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json([
                'errors' => ['geometry' => ['Invalid JSON.']]
            ], 422);
        }
        $geometry = $decoded;
    }

    // Validate minimal GeoJSON shape if provided
    if ($geometry !== null) {
        if (!is_array($geometry) || !isset($geometry['type'], $geometry['coordinates'])) {
            return response()->json([
                'errors' => ['geometry' => ['GeoJSON must contain "type" and "coordinates".']]
            ], 422);
        }
    }

    $plot = Plot::create([
        'section_id'      => $sectionId,
        'lot_number'      => $data['lot_number'],
        'status'          => $data['status'],
        'block_level'     => $data['block_level'] ?? null,
        'description'     => $data['description'] ?? null,
        'price'           => $data['price'] ?? null,
        'occupant_name'   => $data['occupant_name'] ?? null,
        'occupant_contact'=> $data['occupant_contact'] ?? null,
        'geojson'         => $geometry ? json_encode($geometry) : null,
    ]);

    return response()->json(['ok' => true, 'plot' => $plot], 201);
});

/**
 * Update only the geometry of a plot
 * Accepts "geometry" OR "coordinates"+"type" (type defaults to Polygon)
 */
Route::post('/plots/{plot}/assign-coordinates', function (Request $request, Plot $plot) {
    $payload = $request->validate([
        'geometry'    => 'nullable|array',
        'coordinates' => 'nullable|array',
        'type'        => 'nullable|string|in:Polygon,MultiPolygon,Point,LineString,MultiLineString,MultiPoint',
    ]);

    $geometry = null;
    if (!empty($payload['geometry'])) {
        $geometry = $payload['geometry'];
    } elseif (!empty($payload['coordinates'])) {
        $geometry = [
            'type'        => $payload['type'] ?? 'Polygon',
            'coordinates' => $payload['coordinates'],
        ];
    }

    if (!$geometry || !isset($geometry['type'], $geometry['coordinates'])) {
        return response()->json(['message' => 'Invalid geometry payload'], 422);
    }

    $plot->update(['geojson' => json_encode($geometry)]);

    return response()->json(['ok' => true]);
});

/**
 * Quick search for admin sidebar/autocomplete
 */
Route::get('/plots/search', function (Request $request) {
    $q = trim((string) $request->query('q', ''));
    $query = Plot::query();

    if ($q !== '') {
        $query->where(function ($w) use ($q) {
            $w->where('lot_number', 'like', "%{$q}%")
              ->orWhere('occupant_name', 'like', "%{$q}%")
              ->orWhere('section_id', 'like', "%{$q}%");
        });
    }

    return $query->orderBy('section_id')
        ->orderBy('lot_number')
        ->limit(50)
        ->get(['id','section_id','lot_number','status','occupant_name']);
});

Route::delete('/plots/{plot}', function (Plot $plot) {
    // Optional: protect against deleting OCCUPIED plots
    // if ($plot->status === 'occupied') {
    //     return response()->json(['ok'=>false,'message'=>'Cannot delete occupied plot.'], 422);
    // }
    $plot->delete();
    return response()->json(['ok' => true]);
});
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plot;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PlotAdminController extends Controller
{
    public function index()
    {
        $sections = Section::withCount('plots')->get();
        $plots = Plot::with('section')->paginate(50);
        return inertia('Admin/Plots/Index', [
            'sections' => $sections,
            'plots' => $plots,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'section_id' => 'required|exists:sections,id',
            'lot_number' => 'required|string|unique:plots,lot_number',
            'block_level' => 'nullable|string',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric',
            'geojson' => 'nullable|string',
            'status' => 'nullable|in:vacant,reserved,occupied',
        ]);

        $plot = Plot::create($data);
        return back()->with('success', 'Plot created.');
    }

    public function update(Request $request, Plot $plot)
    {
        $data = $request->validate([
            'section_id' => 'required|exists:sections,id',
            'lot_number' => 'required|string|unique:plots,lot_number,' . $plot->id,
            'block_level' => 'nullable|string',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric',
            'geojson' => 'nullable|string',
            'status' => 'nullable|in:vacant,reserved,occupied',
            'occupant_name' => 'nullable|string',
            'occupant_contact' => 'nullable|string',
        ]);

        $plot->update($data);
        return back()->with('success', 'Plot updated.');
    }

    public function destroy(Plot $plot)
    {
        $plot->delete();
        return back()->with('success', 'Plot deleted.');
    }

    public function import(Request $request)
    {
        $v = Validator::make($request->all(), [
            'geojson' => 'required|file|mimes:json,geojson,txt'
        ]);

        if ($v->fails()) {
            return back()->withErrors($v)->withInput();
        }

        $content = file_get_contents($request->file('geojson')->getRealPath());
        $geo = json_decode($content, true);
        if (!$geo || !isset($geo['features'])) {
            return back()->with('error', 'Invalid GeoJSON file.');
        }

        $created = 0;
        foreach ($geo['features'] as $feature) {
            if (!isset($feature['geometry'])) continue;
            $props = $feature['properties'] ?? [];

            // basic required fields fallback
            $lotNumber = $props['lot_number'] ?? uniqid('L-');
            $sectionId = $props['section_id'] ?? Section::first()->id ?? 1;

            // avoid duplicate lot_number per section
            $exists = Plot::where('section_id', $sectionId)->where('lot_number', $lotNumber)->first();
            if ($exists) continue;

            Plot::create([
                'section_id' => $sectionId,
                'lot_number' => $lotNumber,
                'block_level' => $props['block_level'] ?? null,
                'description' => $props['description'] ?? null,
                'price' => $props['price'] ?? null,
                'status' => $props['status'] ?? 'vacant',
                'geojson' => json_encode($feature['geometry']),
            ]);
            $created++;
        }

        return back()->with('success', "Imported {$created} plots.");
    }
}

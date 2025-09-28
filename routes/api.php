<?php

use App\Models\Plot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/plots', function(){
    $plots = Plot::all();
    $features = $plots->map(function($p){
        return [
          'type'=>'Feature',
          'geometry'=>json_decode($p->geojson),
          'properties'=>[
            'id'=>$p->id,
            'lot_number'=>$p->lot_number,
            'status'=>$p->status,
            'occupant_name'=>$p->occupant_name,
            'price'=>$p->price
          ]
        ];
    });
    return response()->json(['type'=>'FeatureCollection','features'=>$features]);
});

<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Plot extends Model {
    protected $fillable = [
        'section_id','lot_number','block_level','description','price',
        'status','occupant_name','occupant_contact','geojson'
    ];

    public function section() {
        return $this->belongsTo(Section::class);
    }
}


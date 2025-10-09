<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Plot extends Model
{
    use HasFactory;

    protected $fillable = [
        'section_id', 'lot_number', 'block_level',
        'description', 'price', 'status',
        'occupant_name', 'occupant_contact', 'geometry',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function section()
    {
        return $this->belongsTo(Section::class);
    }
}

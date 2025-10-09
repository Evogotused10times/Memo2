<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'plot_id',
        'reserved_by_name',
        'reserved_by_email',
        'reserved_by_phone',
        'application_id',
        'status',
        'start_date',
        'expires_at',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'expires_at' => 'date',
    ];

    public function plot() {
        return $this->belongsTo(Plot::class);
    }

    public function application() {
        return $this->belongsTo(Application::class);
    }

    /** Is this reservation active (reserved/confirmed)? */
    public function getIsActiveAttribute(): bool {
        return in_array($this->status, ['reserved','confirmed']);
    }
}

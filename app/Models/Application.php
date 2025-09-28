<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Application extends Model {
    protected $fillable = [
        'applicant_name','applicant_email','applicant_phone','applicant_address','facebook_messenger',
        'next_of_kin','next_of_kin_contact','deceased_name','deceased_dod','deceased_age',
        'service_type','preferred_plots','terms','remarks','status','admin_notes','assigned_plot_id'
    ];

    protected $casts = [
        'preferred_plots' => 'array'
    ];

    public function assignedPlot() {
        return $this->belongsTo(Plot::class,'assigned_plot_id');
    }
}


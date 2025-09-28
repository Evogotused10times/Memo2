<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Section extends Model {
    protected $fillable = ['name','description','color'];
    public function plots() { return $this->hasMany(Plot::class); }
}


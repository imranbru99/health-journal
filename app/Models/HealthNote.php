<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthNote extends Model
{
    protected $table = 'health_notes';

    protected $fillable = ['for_date', 'symptom', 'felt', 'private'];

    protected $casts = ['for_date' => 'date', 'private' => 'boolean'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Measurement extends Model
{
    use HasFactory;

    protected $fillable = [
        'serial_no',
        'name',
        'phone',
        'cloth_length',
        'sleeve',
        'chest',
        'waist',
        'hip',
        'shoulder',
        'bottom_width',
        'trouser',
        // 'collar',
        'cuff',
        'front',
        'side',
        'collar_band',
        'cuffs',
        'shalwar_extra',
        'plate',
        'notes',
    ];
}

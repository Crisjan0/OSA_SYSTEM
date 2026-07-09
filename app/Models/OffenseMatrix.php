<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OffenseMatrix extends Model
{
    protected $fillable = [
        'category',
        'type',
        'offense_number',
        'sanction',
    ];
}

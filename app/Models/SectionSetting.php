<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SectionSetting extends Model
{
    protected $fillable = [
        'name',
        'partial',
        'order',
        'is_active',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SandhyaBell extends Model
{
    protected $table = 'sandhya_bells';

    protected $fillable = ['prayer_name', 'kept_on', 'place_name', 'lamp_lit', 'watch', 'minutes', 'note'];

    protected $casts = ['kept_on' => 'date', 'lamp_lit' => 'boolean'];
}

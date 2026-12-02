<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuickTask extends Model
{
    protected $table = 'quick_tasks';

    protected $fillable = ['phrase', 'minutes_guess', 'kept', 'dropped_reason'];

    protected $casts = ['kept' => 'boolean'];
}

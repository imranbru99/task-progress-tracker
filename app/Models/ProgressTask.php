<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgressTask extends Model
{
    protected $table = 'progress_tasks';

    protected $fillable = ['task', 'percent', 'updated_on', 'moved'];

    protected $casts = ['updated_on' => 'date'];
}

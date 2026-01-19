<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subtask extends Model
{
    protected $fillable = ['todo_id', 'title', 'completed'];

    protected $casts = [
        'completed' => 'boolean',
    ];

    public function todo()
    {
        return $this->belongsTo(todo::class);
    }
}

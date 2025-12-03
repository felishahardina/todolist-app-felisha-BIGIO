<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    protected $fillable = ['task', 'is_completed', 'user_id', 'description'];

    // Relasi: Todo milik User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

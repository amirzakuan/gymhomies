<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkoutSession extends Model
{
    protected $fillable = ['user_id', 'exercise_name', 'sets', 'reps', 'weight', 'notes'];

    public function user() {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyLog extends Model
{
    protected $fillable = [
        'user_id', 
        'date', 
        'activity', 
        'status', 
        'verified_at',
    ];

    // Relation user 1:M logs
    public function user() {
        return $this->belongsTo(User::class);
    }
}

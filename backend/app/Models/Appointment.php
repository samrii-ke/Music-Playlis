<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = [
        'complaint_id','official_id','scheduled_at','location','status','notes'
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function complaint(): BelongsTo { return $this->belongsTo(Complaint::class); }
    public function official(): BelongsTo { return $this->belongsTo(User::class, 'official_id'); }
}

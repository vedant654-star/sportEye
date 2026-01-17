<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expert extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'expert_name',
        'sport_id',
        'experience',
        'ratings',
        'avatar',
        'about',
        'address',
        'available_time',
    ];

    protected $casts = [
        'available_time' => 'array', // automatically cast JSON to array
    ];

    public function sport()
    {
        return $this->belongsTo(Sport::class);
    }
}

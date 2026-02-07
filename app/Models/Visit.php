<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $fillable = [
        'member_id',
        'visit_date'
    ];

    public function user()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }
    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }
}

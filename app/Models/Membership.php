<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    protected $fillable = [
        'member_id',
        'package_id',
        'start_date',
        'end_date',
        'is_active'
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
    public function package()
    {
         return $this->belongsTo(MembershipPackage::class, 'package_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'transaction_code',
        'member_id',
        'type',
        'package_id',
        'source',
        'total_amount',
        'payment_method',
        'status',
        'proof_image'
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
    public function activeMembership()
    {
        return $this->hasOne(Membership::class)
            ->where('is_active', 1);
    }

    // Relasi dinamis ke paket
    public function getPackageAttribute()
    {
        if ($this->type === 'membership') {
            return \App\Models\MembershipPackage::find($this->package_id);
        }
        if ($this->type === 'pt') {
            return \App\Models\PtPackage::find($this->package_id);
        }
        return null;
    }
}

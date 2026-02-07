<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'member_code',
        'name',
        'phone',
        'email',
        'status'
    ];

    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function visits()
    {
        return $this->hasMany(Visit::class);
    }

    public function ptPackages()
    {
        return $this->hasMany(MemberPt::class);
    }
    public function activeMembership()
{
    return $this->hasOne(Membership::class)
        ->where('is_active', 1);
}

public function pt()
{
    return $this->hasOne(MemberPt::class);
}


}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemberPt extends Model
{
    protected $table = 'member_pt';

    protected $fillable = [
        'member_id',
        'pt_package_id',
        'remaining_sessions'
    ];

    protected $casts = [
        'remaining_sessions' => 'integer',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    } // belongsTo()

    public function ptPackage()
    {
        return $this->belongsTo(PtPackage::class, 'pt_package_id');
    }
}

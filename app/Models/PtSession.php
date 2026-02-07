<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PtSession extends Model
{
    use HasFactory;
    protected $fillable = [
        'member_pt_id',
        'instructor_id',
        'session_date',
        'notes',
    ];

    public function instructor()
    {
        return $this->belongsTo(Instructors::class, 'instructor_id');
    }
    public function memberPt()
    {
        return $this->belongsTo(MemberPt::class, 'member_pt_id');
    }

}

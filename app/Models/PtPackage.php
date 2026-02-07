<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PtPackage extends Model
{
    protected $fillable = [
        'name',
        'total_sessions',
        'price',
        'is_active'
    ];
}

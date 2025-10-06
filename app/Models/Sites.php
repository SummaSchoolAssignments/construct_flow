<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sites extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_code',
        'name',
        'city',
        'country',
    ];

    protected $hidden = [
        'id',
    ];

    // Use site_code as the route key instead of id
    public function getRouteKeyName()
    {
        return 'site_code';
    }
}

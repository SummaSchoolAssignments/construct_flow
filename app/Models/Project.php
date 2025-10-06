<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    // Fields that can be mass-assigned
    protected $fillable = [
        'project_code',
        'name',
        'status',
        'start_date',
    ];

    // Hide id so it never leaks in JSON
    protected $hidden = [
        'id',
    ];

    // Use project_code as the route key instead of id
    public function getRouteKeyName()
    {
        return 'project_code';
    }
}

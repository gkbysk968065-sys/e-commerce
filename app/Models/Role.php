<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'status',
        'description'
    ];

    protected $casts = [
        'status' => 'string',
    ];

    // Relationship with users (if needed later)
    public function users()
    {
        return $this->hasMany(User::class);
    }
}

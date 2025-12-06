<?php

namespace App\Domain\Auth\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = ['name', 'display_name', 'description', 'is_system'];

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }
}

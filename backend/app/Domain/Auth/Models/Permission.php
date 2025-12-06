<?php

namespace App\Domain\Auth\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = ['name', 'group_name', 'description'];
}

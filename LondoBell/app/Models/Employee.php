<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'name',
        'age',
        'address',
        'phone_number',
        'created_at',
        'updated_at',
    ];
}

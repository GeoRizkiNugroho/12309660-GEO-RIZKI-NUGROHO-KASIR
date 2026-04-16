<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'points',
    ];
    protected $table = 'customers';
    protected $guarded = ['id'];
}
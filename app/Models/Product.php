<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // This allows you to save data to these specific columns
    protected $fillable = ['name', 'price'];
}

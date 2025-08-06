<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MProduct extends Model
{
    use HasFactory;

    protected $table = 'm_product';

    protected $fillable = ['name', 'description'];

    public $timestamps = false;
}

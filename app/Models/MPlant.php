<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MPlant extends Model
{
    use HasFactory;

    protected $table = 'm_plant';

    protected $fillable = ['kode', 'name'];

    public $timestamps = false;

    public function products()
    {
        return $this->hasMany(MPlantProduct::class, 'id_plant')->with('product');
    }
}

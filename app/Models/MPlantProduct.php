<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MPlantProduct extends Model
{
    use HasFactory;

    protected $table = 'm_plant_product';

    protected $fillable = ['id_plant', 'id_product', 'file_url'];

    public $timestamps = false;

    public function plant()
    {
        return $this->belongsTo(MPlant::class, 'id_plant');
    }

    public function product()
    {
        return $this->belongsTo(MProduct::class, 'id_product');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    protected $table = 'products';
    protected $fillable = [
        'name',
        'images',
        'stock',
        'unit',
        'price',
        'discount',
        'description',
        'supplier_id',
    ];
    public function suppliers()
    {
        return $this->belongsTo(suppliers::class, 'supplier_id', 'id');
    }
}

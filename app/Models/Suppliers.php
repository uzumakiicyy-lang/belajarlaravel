<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suppliers extends Model
{
    protected $table = 'suppliers';
    protected $fillable = [
        'name',
        'address',
        'province',
        'city',
        'postcode',
        'phone',
        'fax',
        'supplier_id',
    ];
    public function products()
    {
        return $this->belongsTo(products::class, 'supplier_id', 'id');
    }
}

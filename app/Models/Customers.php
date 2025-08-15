<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customers extends Model
{
    protected $table = 'suppliers';
    protected $fillable = [
        'name',
        'address',
        'province',
        'city',
        'phone',
        'email',
        'customer_id'
    ];
    public function customers()
    {
        return $this->belongsTo(customers::class, 'customer_id', 'id');
    }
}

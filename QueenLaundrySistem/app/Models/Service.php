<?php

namespace App\Models;
use App\Models\Transaction;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    protected $fillable = [
        'service_name',
        'price',
        'unit'
    ];

}
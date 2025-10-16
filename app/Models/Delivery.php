<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    use HasFactory;

    protected $fillable = ['customer_id', 'address', 'satus', 'delivery_date'];

    public function customer() {
        return $this->belongsTo(Customer::class);
    }

    public function stocks() {
        return $this->hasMany(Stock::class);
    }
}

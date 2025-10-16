<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $fillable = ['delivery_id', 'item_name', 'quantity', 'unit'];
    public function delivery() {
        return $this->belongsTo(Delivery::class);
    }
}

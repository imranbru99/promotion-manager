<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionManagerSupply extends Model
{
    protected $table = 'b0017_supply';

    protected $fillable = ['supplier_name', 'item_name', 'next_delivery', 'preferred', 'contact_name', 'tax_number'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}

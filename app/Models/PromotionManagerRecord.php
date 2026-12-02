<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionManagerRecord extends Model
{
    protected $table = 'b0017_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'on_hand', 'condition_note', 'sequence_no'];

    protected $casts = [];
}

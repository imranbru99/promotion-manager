<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionManagerParty extends Model
{
    protected $table = 'b0017_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'lifetime_spend', 'channel_name', 'source_name'];

    protected $casts = ['lifetime_spend' => 'decimal:2'];
}

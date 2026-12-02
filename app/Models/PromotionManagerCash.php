<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionManagerCash extends Model
{
    protected $table = 'b0017_cash';

    protected $fillable = ['money_title', 'payer_name', 'net_amount', 'tax_amount', 'reference_code', 'approved_flag'];

    protected $casts = ['net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}

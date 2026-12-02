<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionManagerDiary extends Model
{
    protected $table = 'b0017_diary';

    protected $fillable = ['entry_title', 'happened_on', 'entry_body', 'cost_impact', 'public_flag', 'next_step'];

    protected $casts = ['happened_on' => 'date', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}

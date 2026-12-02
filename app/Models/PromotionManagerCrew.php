<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionManagerCrew extends Model
{
    protected $table = 'b0017_crew';

    protected $fillable = ['crew_name', 'role_title', 'phone_no', 'overtime_ok', 'crew_note', 'language_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}

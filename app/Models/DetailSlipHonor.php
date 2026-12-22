<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailSlipHonor extends Model
{
    use HasFactory;

    protected $table = 'detail_slip_honor';
    protected $guarded = ['id'];

    public function slipHonor()
    {
        return $this->belongsTo(SlipHonor::class, 'id_slip_honor');
    }
}
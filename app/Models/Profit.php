<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Investment;

class Profit extends Model
{
    use HasFactory;

    protected $guarded = '';
    protected $table = 'profits';

    public function investment()
    {
        return $this->belongsTo(Investment::class,'id','investment_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Investment;

class Property extends Model
{
    use HasFactory;


    protected $guarded = '';
    protected $table = 'properties';

    public function investment()
    {
        return $this->hasMany(Investment::class,'property_id','id');
    }
}

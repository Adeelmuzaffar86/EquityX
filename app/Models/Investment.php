<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Profit;
use App\Models\Property;

class Investment extends Model
{
    use HasFactory;
    protected $guarded = '';
    protected $table = 'investments';

    public function user()
    {
        return $this->belongsTo(User::class,'user_id','id');
    }
    public function property()
    {
        return $this->belongsTo(Property::class,'property_id','id');
    }
    public function profit()
    {
        return $this->hasMany(Profit::class,'investment_id','id');
    }
}

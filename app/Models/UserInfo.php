<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserInfo extends Model
{
    use HasFactory;
    protected $guarded = '';
    protected $table = 'user_infos';

    public function user()
    {
        return $this->belongsTo(User::class,'id','user_info_id');
    }
}

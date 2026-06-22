<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\UserInfo;
use App\Models\User;
use App\Models\Payment;
use App\Models\AccountInfo;
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    // protected $fillable = [
    //     'name',
    //     'email',
    //     'password',
    // ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    // protected $hidden = [
    //     'password',
    //     'remember_token',
    // ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    // protected $casts = [
    //     'email_verified_at' => 'datetime',
    //     'password' => 'hashed',
    // ];

    protected $guarded = '';

    public function user_info()
    {
        return $this->belongsTo(UserInfo::class,'user_info_id','id');
    }
    public function investments()
    {
        return $this->hasMany(Investment::class,'user_id','id');
    }
    public function account_info()
    {
        return $this->belongsTo(AccountInfo::class,'id','user_id');
    }
    public function payments_pending()
    {
        return $this->hasMany(Payment::class,'user_id','id');
    }
}

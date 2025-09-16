<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\CustomResetPassword;
// use Laravel\Fortify\TwoFactorAuthenticatable;
use App\Models\Booking;
use App\Models\Payment;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'middle_name',
        'email',
        'password',
        'contact_no',
        // 'status',
        // 'sex',
        // 'two_factor_enabled',
        // 'two_factor_secret',
        // 'two_factor_recovery_codes',
        // 'two_factor_confirmed_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'first_day_service' => 'date',
        'final_day_service' => 'date',
    ];

    public function hotels()
    {
        return $this->hasMany(Hotel::class);
    }

    // public function role()
    // {
    //     return $this->hasOne(Role::class);
    // }

    public function role()
    {
        return $this->hasOne(\App\Models\Role::class, 'user_id');
    }


    // public function logs()
    // {
    //     return $this->belongsTo(Log::class, 'logs_id');
    // }


    public function profilePicture()
    {
        return $this->hasOne(ProfilePicture::class);
    }

    public function loginLogs()
    {
        return $this->hasMany(UserLoginLog::class);
    }

    // public function hasVerifiedTwoFactorAuthentication()
    // {
    //     return $this->two_factor_secret !== null;
    // }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new CustomResetPassword($token));
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function replies()
    {
        return $this->hasMany(Reply::class);
    }

    public function isGuestRole()
    {
        return $this->role?->role_name === 'guest';
    }

    public function isStaff()
    {
        return $this->role?->role_name === 'staff';
    }

    public function payments()
    {
        return $this->hasManyThrough(Payment::class, Booking::class, 'user_id', 'booking_id');
    }
}

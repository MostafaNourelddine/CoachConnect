<?php
namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\ClientRegistration;
use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
    public function registrations()
    {
        return $this->hasMany(ClientRegistration::class, 'user_id');
    }
    public function registration()
    {
        return $this->hasOne(ClientRegistration::class, 'user_id', 'id');
    }
}

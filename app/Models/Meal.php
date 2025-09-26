<?php
namespace App\Models;

use App\Models\MealOption;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meal extends Model
{
    protected $fillable = [
        'registration_id',
        'meal_order',

    ];
    use HasFactory;
    public function registration()
    {
        return $this->belongsTo(ClientRegistration::class);
    }

    public function options()
    {
        return $this->hasMany(MealOption::class, 'meal_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'registration_id');
    }

}

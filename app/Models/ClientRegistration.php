<?php
namespace App\Models;

use App\Models\Meal;
use App\Models\MealOption;
use App\Models\Program;
use App\Models\Users;
use App\Models\Workout;
use App\Models\WorkoutDay;
use App\Models\WorkoutMove;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientRegistration extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'program_id',
        'weight_kg',
        'height_cm',
        'sex',
        'age',
        'is_verified',
        'rejection_reason',
        'payment_proof_url',
        'user_image_url',
    ];
    public function user()
    {
        return $this->belongsTo(Users::class);
    }
    public function program()
    {
        return $this->belongsTo(Program::class, 'id');
    }
    public function meals()
    {
        return $this->hasMany(Meal::class, 'registration_id');
    }
    public function workout()
    {
        return $this->hasOne(Workout::class, 'registration_id', 'id'); // 'registration_id' in workouts links to 'id' in client_registrations
    }
    public function options()
    {
        return $this->hasMany(MealOption::class, 'meal_id');
    }
    public function moves()
    {
        return $this->hasMany(WorkoutMove::class, 'day_id');
    }
    public function days()
    {
        return $this->hasMany(WorkoutDay::class, 'workout_id');
    }
    public function workoutDays()
    {
        return $this->hasManyThrough(
            WorkoutDay::class,
            Workout::class,
            'registration_id', // Foreign key on workouts table...
            'workout_id',      // Foreign key on workout_days table...
            'id',              // Local key on registrations table...
            'id'               // Local key on workouts table...
        );
    }

}

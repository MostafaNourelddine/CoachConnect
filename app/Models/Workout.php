<?php
namespace App\Models;

use App\Models\ClientRegistration;
use App\Models\WorkoutDay;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Workout extends Model
{
    use HasFactory;
    protected $fillable = [
        'registration_id',
        'days_per_week',
    ];
    public function registration()
    {
        return $this->belongsTo(ClientRegistration::class, 'id');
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

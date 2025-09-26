<?php
namespace App\Models;

use App\Models\Workout;
use App\Models\WorkoutMove;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkoutDay extends Model
{
    use HasFactory;
    protected $fillable = [
        'workout_id',
        'day_name',
    ];
    public function workout()
    {
        return $this->belongsTo(Workout::class, 'id');
    }

    public function moves()
    {
        return $this->hasMany(WorkoutMove::class, 'day_id');
    }
}

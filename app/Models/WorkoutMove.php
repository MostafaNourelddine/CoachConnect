<?php
namespace App\Models;

use App\Models\WorkoutDay;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkoutMove extends Model
{
    use HasFactory;
    protected $fillable = [
        'day_id',
        'name',
        'sets',
        'reps',
        'video_url',
    ];
    public function day()
    {
        return $this->belongsTo(WorkoutDay::class, 'id');
    }

}

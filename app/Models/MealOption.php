<?php
namespace App\Models;

use App\Models\Meal;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MealOption extends Model
{
    use HasFactory;
    protected $fillable = [
        'meal_id',
        'option_number',
        'proteins',
        'calories',
        'gram',
        'description',
    ];

    public function meal()
    {
        return $this->belongsTo(Meal::class);
    }
}

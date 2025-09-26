<?php
namespace App\Models;

use App\Models\ClientRegistration;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;
    protected $fillable = [
        'program_id',
        'title',
        'description',
        'duration_weeks',
        'price',
    ];
    public function registrations()
    {
        return $this->hasMany(ClientRegistration::class, 'program_id');
    }

}

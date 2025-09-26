<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinishedClientRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'program_id',
        'registration_data',
        'after_image_url',
    ];
}

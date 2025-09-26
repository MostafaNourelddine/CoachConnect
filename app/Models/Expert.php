<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expert extends Model
{
    protected $fillable = [
        'name',
        'sex',
        'age',
        'expert_image_url',
        'phone_number',
        'facebook_link',
        'instagram_link',
        'whatsapp_link',
        'tiktok_link',
    ];
    use HasFactory;
}

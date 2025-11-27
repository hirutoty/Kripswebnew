<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'position',
        'description',
        'profile_picture',
        'profile_picture_2',
        'whatsapp_link',
        'instagram_link',
        'tiktok_link',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portofolio extends Model
{
    use HasFactory;
    protected $fillable = [
        'image',
        'background_images',
        'name',
        'title',
        'username',
        'email',
        'phone_number'
    ];
    protected $casts = [
        'background_images' => 'array',
    ];
}

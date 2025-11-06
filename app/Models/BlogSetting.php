<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogSetting extends Model
{
    use HasFactory;

    protected $fillable = ['categories', 'trending', 'authors'];

    protected $casts = [
        'categories' => 'array',
        'trending' => 'array',
        'authors' => 'array',
    ];
}
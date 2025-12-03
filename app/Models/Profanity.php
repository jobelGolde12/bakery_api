<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profanity extends Model
{
    use HasFactory;

    protected $fillable = ['word'];

    protected $hidden = ['created_at', 'updated_at'];
}

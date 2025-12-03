<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MessageRecommendation extends Model
{
    use HasFactory;
    protected $table = 'message_recommendations';

    protected $fillable = [
    'text'
    ];
}

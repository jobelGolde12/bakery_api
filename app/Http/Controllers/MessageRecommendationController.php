<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MessageRecommendation;
use Illuminate\Http\Request;

class MessageRecommendationController extends Controller
{
    public function index(){
    return MessageRecommendation::all();
}
}

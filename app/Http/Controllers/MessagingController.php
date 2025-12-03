<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessagingController extends Controller
{
    public function index(){
    return Message::all();
    }


    public function store(Request $request){
    $validated = $request->validate([
    'sender' => 'required|string',
    'content' => 'required|string'
    ]);


    return Message::create($validated);
    }
}

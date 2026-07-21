<?php
// app/Http/Controllers/Faculty/ChatPanelController.php
namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;

class ChatPanelController extends Controller
{
    public function index()
    {
        return view('facultydash-partials.chat');
    }
}
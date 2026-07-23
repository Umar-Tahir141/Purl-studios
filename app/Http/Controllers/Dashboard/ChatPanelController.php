<?php
// app/Http/Controllers/Dashboard/ChatPanelController.php
namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;

class ChatPanelController extends Controller
{
    public function index()
    {
        return view('userdash-partials.chat');
    }
}
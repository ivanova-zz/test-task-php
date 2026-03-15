<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Message;
use App\Events\MessageSent;

class MessageController extends Controller
{
    public function index()
    {
        return view('chat');
    }

    public function users()
    {
        return User::where('id','!=',auth()->id())->get();
    }

    public function send(Request $request)
    {
        $message = Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'text' => $request->text
        ]);

        broadcast(new MessageSent($message))->toOthers();

        return response()->json($message);
    }

    public function missed()
    {
        return Message::where('receiver_id', auth()->id())
            ->latest()
            ->get();
    }
}

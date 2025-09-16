<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reply;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class ReplyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, $messageId)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        if (!in_array($user?->role?->role_name, ['guest', 'staff', 'admin'])) {
            abort(403, 'You do not have permission to reply.');
        }

        $message = Message::findOrFail($messageId);

        $request->validate([
            'reply' => 'required|max:1000',
        ]);

        Reply::create([
            'message_id' => $message->id,
            'user_id' => $user->id,
            'reply' => $request->reply,
        ]);

        return redirect()->back()->with('success', 'Reply sent successfully!');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactAdminMail;

class MessageController extends Controller
{
    public function contactAdmin(Request $request)
    {
        $request->validate([
            'message' => 'required|string'
        ]);

        $user = auth()->user();

        Mail::to('maazniazi2001@gmail.com')->send(
            new ContactAdminMail($user, $request->message)
        );

        return back()->with('success', 'Message sent to admin via Email successfully.');
    }
    public function send(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string'
        ]);

        Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Message sent successfully.');
    }

    public function conversation($userId)
    {
        $messages = Message::where(function ($q) use ($userId) {
            $q->where('sender_id', auth()->id())
                ->where('receiver_id', $userId);
        })->orWhere(function ($q) use ($userId) {
            $q->where('sender_id', $userId)
                ->where('receiver_id', auth()->id());
        })->orderBy('created_at', 'asc')->get();

        return view('messages.chat', compact('messages', 'userId'));
    }

    public function adminInbox()
    {
        // get all users who sent or received messages
        $userIds = Message::where('sender_id', auth()->id())
            ->pluck('receiver_id')
            ->merge(
                Message::where('receiver_id', auth()->id())->pluck('sender_id')
            )
            ->unique();

        $users = User::whereIn('id', $userIds)->get();

        return view('admin.inbox', compact('users'));
    }

    // ajax
    public function fetch($userId)
    {
        $messages = Message::where(function ($q) use ($userId) {
            $q->where('sender_id', auth()->id())
                ->where('receiver_id', $userId);
        })->orWhere(function ($q) use ($userId) {
            $q->where('sender_id', $userId)
                ->where('receiver_id', auth()->id());
        })->orderBy('created_at', 'asc')->get();

        return response()->json($messages);
    }
}

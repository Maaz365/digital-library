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

        Mail::to('samiaziziazizi6367@gmail.com')->send(
            new ContactAdminMail($user, $request->message)
        );

        return back()->with('success', 'Message sent to admin via Email successfully.');
    }
}

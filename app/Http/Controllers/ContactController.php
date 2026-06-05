<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\ContactSetting;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // SHOW CONTACT PAGE DATA
    public function index()
    {
        $contact = ContactSetting::first();

        return view('contact', compact('contact'));
    }

    // USER SEND MESSAGE
    public function send(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required'
        ]);

        Contact::create($request->all());

        return back()->with('success', 'Message sent successfully!');
    }
}

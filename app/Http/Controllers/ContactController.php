<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Rules\ReCaptcha;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string',
            'message' => 'required|string',
            'g-recaptcha-response' => ['required', new ReCaptcha],
        ]);

        // Logic to send email would go here
        // Mail::to(config('mail.from.address'))->send(new \App\Mail\ContactMessage($request->all()));

        return response()->json(['success' => true, 'message' => 'Your message has been sent successfully!']);
    }
}

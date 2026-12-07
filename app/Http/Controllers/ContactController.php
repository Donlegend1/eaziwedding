<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use App\Rules\ReCaptcha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ];

        if (config('services.recaptcha.secret')) {
            $rules['g-recaptcha-response'] = ['required', new ReCaptcha];
        }

        $validated = $request->validate($rules);

        Mail::to(config('mail.from.address'))->send(new ContactMessage($validated));

        return response()->json([
            'success' => true,
            'message' => 'Your message has been sent successfully!',
        ]);
    }
}

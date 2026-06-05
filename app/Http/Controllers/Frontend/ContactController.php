<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class ContactController extends Controller
{
    public function contact()
    {
        return view('frontend.contact');
    }

    // Store form data in database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'phone' =>  'required|regex:/^\+[1-9]\d{6,14}$/',
            'email' => 'required|email',
            'service' => 'required|string',
            'message' => 'required|string',
        ]);

      $contact =  Contact::create([
            'name' => $request->name,
            'company' => $request->company,
            'phone' => $request->phone,
            'email' => $request->email,
            'service' => $request->service,
            'message' => $request->message,
            'status' => 'new', // default status
        ]);

        // SEND EMAIL          

        Mail::to('sales@zensoltech.com')->queue(new ContactMail($contact));
        
        return back()->with('success', 'Your message has been sent successfully!');
    }
}

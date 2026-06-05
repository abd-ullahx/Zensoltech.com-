<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;

class ContactApiController extends Controller
{
    public function store(Request $request) : JsonResponse
    {
        try {

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'company' => 'nullable|string|max:255',
                'phone' => 'required|regex:/^\+[1-9]\d{6,14}$/',
                'email' => 'required|email',
                'service' => 'required|string',
                'message' => 'required|string',
            ], [

                'phone.regex' => 'Phone must be in international format (e.g. +923001234567)',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $contact = Contact::create([
                'name' => $request->name,
                'company' => $request->company,
                'phone' => $request->phone,
                'email' => $request->email,
                'service' => $request->service,
                'message' => $request->message,
                'status' => 'new',
            ]);

              // SEND EMAIL
            Mail::to('sales@zensoltech.com')->send(new ContactMail($contact));

            return response()->json([
                'status' => 'success',
                'message' => 'Contact submitted successfully',
                'data' => $contact
            ], 201);

        } catch (\Exception $e) {

            Log::error('Contact API Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong'
            ], 500);
        }
    }
}
<?php

namespace App\Http\Controllers;

use App\Mail\ContactUsMail;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
   public function store(Request $request): JsonResponse
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255'],
        'mobile' => ['required', 'string', 'max:50'],
        'country' => ['required', 'string', Rule::in([
            'Germany', 'France', 'Italy', 'Netherlands', 'Other'
        ])],
        'intake' => ['required', 'string', Rule::in([
            'Jan - March', 'April - June', 'Jul - Sep', 'Oct - Dec'
        ])],
        'preferred_course' => ['required', 'string', 'max:255'],
        'message' => ['required', 'string', 'max:5000'],
    ]);

    $adminEmail = config('settings.contact_us_mail')
        ?: config('settings.contact_mail');

    abort_unless(
        filter_var($adminEmail, FILTER_VALIDATE_EMAIL),
        500,
        'The admin contact email is not configured.'
    );

    try {

        $contactMessage = ContactMessage::create($validated);

        Mail::to($adminEmail)->send(
            new ContactUsMail($contactMessage->toArray())
        );

        return response()->json([
            'success' => true,
            'message' => 'Your enquiry has been sent successfully.',
        ]);

    } catch (\Throwable $e) {

        \Log::error('Contact email error', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Something went wrong while sending your enquiry.',
        ], 500);
    }
}
}

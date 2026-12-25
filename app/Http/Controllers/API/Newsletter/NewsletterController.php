<?php

namespace App\Http\Controllers\API\Newsletter;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use App\Models\NewsletterSubscriber;
use App\Http\Controllers\Controller;

class NewsletterController extends Controller
{
    use ApiResponse;
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
            'name'  => 'nullable|string|max:150',
        ]);
        try{

            $subscriber = NewsletterSubscriber::where('email', $validated['email'])->first();

            if ($subscriber) {
                if ($subscriber->unsubscribed_at) {
                    $subscriber->update([
                        'name' => $validated['name'] ?? $subscriber->name,
                        'unsubscribed_at' => null,
                        'subscribed_at' => now(),
                        // 'is_verified' => false,
                        // 'verification_token' => Str::random(40),
                    ]);
                } else {
                    return $this->success($validated, 'Already subscribed');
                }
            } else {
                $subscriber = NewsletterSubscriber::create([
                    'email' => $validated['email'],
                    'name' => $validated['name'] ?? null,
                    'subscribed_at' => now(),
                    // 'is_verified' => true,
                    // 'verification_token' => Str::random(40),
                ]);
            }

            // Send confirmation email (double opt-in)
            // Mail::to($subscriber->email)->send(new \App\Mail\NewsletterVerifyMail($subscriber));

            return $this->success($validated,'Subscription successful', 201);

        }catch(\Exception $e){
            logger($e->getMessage());
            return $this->error($e->getMessage());
        }
    }

    public function verify(Request $request)
    {
        $token = $request->input('token');
        $subscriber = NewsletterSubscriber::where('verification_token', $token)->first();

        if (! $subscriber) {
            return $this->notFound('Invalid or expired verification token');
        }

        if ($subscriber->is_verified) {
            $this->success([],  'Subscription already verified.');
        }

        $subscriber->update([
            'is_verified' => true,
            'verification_token' => null, // Invalidate token
        ]);

        // return response()->json([
        //     'message' => 'Subscription verified successfully.'
        // ], 200);
        return redirect()->to(env('FRONTEND_URL') . '/newsletter/verified');
    }
}

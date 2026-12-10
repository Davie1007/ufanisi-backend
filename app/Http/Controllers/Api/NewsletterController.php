<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeSubscriber;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class NewsletterController extends Controller
{
    public function subscribe(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
            'name' => 'nullable|string|max:255',
        ]);

        // Check if already subscribed and active
        $existing = NewsletterSubscriber::where('email', $validated['email'])->first();

        if ($existing && $existing->isActive()) {
            return response()->json([
                'message' => 'You are already subscribed to our newsletter. Thank you!',
                'already_subscribed' => true,
            ], 200);
        }

        // Create or update
        $token = Str::random(64);
        $subscriber = NewsletterSubscriber::updateOrCreate(
            ['email' => $validated['email']],
            [
                'name' => $validated['name'] ?? null,
                'token' => $token,
                'verified_at' => null,
                'unsubscribed_at' => null,
                'ip_address' => $request->ip(),
            ]
        );

        // Send the welcome email with verification link
        try {
            Mail::to($subscriber->email)->send(new WelcomeSubscriber($subscriber));
        } catch (\Exception $e) {
            \Log::error('Newsletter welcome email failed: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Please check your email to confirm your subscription.',
        ], 201);
    }

    public function verify(string $token)
    {
        $subscriber = NewsletterSubscriber::where('token', $token)->first();

        if (!$subscriber) {
            return redirect(config('app.frontend_url') . '/?newsletter=invalid');
        }

        $subscriber->update(['verified_at' => now()]);

        return redirect(config('app.frontend_url') . '/?newsletter=verified');
    }

    public function unsubscribe(string $token)
    {
        $subscriber = NewsletterSubscriber::where('token', $token)->first();

        if (!$subscriber) {
            return redirect(config('app.frontend_url') . '/?newsletter=invalid');
        }

        $subscriber->update(['unsubscribed_at' => now()]);

        return redirect(config('app.frontend_url') . '/?newsletter=unsubscribed');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\EmailVerification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class EmailVerificationController extends Controller
{
    /**
     * Send OTP to user's email
     */
    public function sendOTP(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email address',
                'errors' => $validator->errors()
            ], 422);
        }

        $email = $request->email;
        $user = User::where('email', $email)->first();

        // Check if email is already verified
        if ($user->isEmailVerified()) {
            return response()->json([
                'success' => false,
                'message' => 'Email is already verified'
            ], 400);
        }

        try {
            // Create new OTP
            $emailVerification = EmailVerification::createForEmail($email);

            // Send email with OTP
            $this->sendOTPEmail($email, $emailVerification->otp_code);

            return response()->json([
                'success' => true,
                'message' => 'OTP sent successfully to your email'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send OTP. Please try again.'
            ], 500);
        }
    }

    /**
     * Verify OTP code
     */
    public function verifyOTP(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'otp_code' => 'required|string|size:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid input',
                'errors' => $validator->errors()
            ], 422);
        }

        $email = $request->email;
        $otpCode = $request->otp_code;

        // Find the email verification record
        $emailVerification = EmailVerification::where('email', $email)
            ->where('otp_code', $otpCode)
            ->where('is_used', false)
            ->first();

        if (!$emailVerification) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid OTP code'
            ], 400);
        }

        if ($emailVerification->isExpired()) {
            return response()->json([
                'success' => false,
                'message' => 'OTP code has expired'
            ], 400);
        }

        // Mark OTP as used
        $emailVerification->markAsUsed();

        // Mark user's email as verified
        $user = User::where('email', $email)->first();
        $user->markEmailAsVerified();

        return response()->json([
            'success' => true,
            'message' => 'Email verified successfully'
        ]);
    }

    /**
     * Resend OTP code
     */
    public function resendOTP(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email address',
                'errors' => $validator->errors()
            ], 422);
        }

        $email = $request->email;
        $user = User::where('email', $email)->first();

        if ($user->isEmailVerified()) {
            return response()->json([
                'success' => false,
                'message' => 'Email is already verified'
            ], 400);
        }

        try {
            // Create new OTP
            $emailVerification = EmailVerification::createForEmail($email);

            // Send email with OTP
            $this->sendOTPEmail($email, $emailVerification->otp_code);

            return response()->json([
                'success' => true,
                'message' => 'New OTP sent successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send OTP. Please try again.'
            ], 500);
        }
    }

    /**
     * Check if email is verified
     */
    public function checkVerification(string $email)
    {
        $user = User::where('email', $email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'verified' => $user->isEmailVerified(),
            'email' => $email
        ]);
    }

    /**
     * Send OTP email
     */
    private function sendOTPEmail(string $email, string $otpCode): void
    {
        $subject = 'Email Verification OTP - AyanKyite Restaurant';
        $message = "Hello!\n\nYour email verification OTP code is: {$otpCode}\n\nThis code will expire in 10 minutes.\n\nBest regards,\nAyanKyite Restaurant Team";

        Mail::raw($message, function($msg) use ($email, $subject) {
            $msg->from('waizinbobo438@gmail.com', 'AyanKyite Restaurant')
                ->to($email)
                ->subject($subject);
        });
    }
}

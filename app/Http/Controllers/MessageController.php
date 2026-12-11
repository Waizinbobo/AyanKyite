<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::orderBy('created_at', 'desc')->get();
        return response()->json([
            'success' => true,
            'messages' => $messages
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string'
        ]);

        $message = Message::create([
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => false
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Your message has been sent successfully!',
            'data' => $message
        ], 201);
    }

    public function show(Message $message)
    {
        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    public function markAsRead(Message $message)
    {
        $message->update(['status' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Message marked as read'
        ]);
    }

    public function markAsTestimonial(Message $message)
    {
        $message->update(['is_testimonial' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Message marked as testimonial'
        ]);
    }

    public function destroy(Message $message)
    {
        $message->delete();

        return response()->json([
            'success' => true,
            'message' => 'Message deleted successfully'
        ]);
    }

    /**
     * Get testimonials for public display
     */
    public function getTestimonials()
    {
        try {
            // Get recent messages that can be used as testimonials
            $testimonials = Message::where('status', true) // Only approved messages
                ->where('is_testimonial', true) // Only marked as testimonials
                ->orderBy('created_at', 'desc')
                ->limit(10) // Limit to 10 testimonials
                ->get(['id', 'name', 'email', 'subject', 'message', 'created_at']);

            return response()->json([
                'success' => true,
                'data' => $testimonials,
                'message' => 'Testimonials retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve testimonials'
            ], 500);
        }
    }
}

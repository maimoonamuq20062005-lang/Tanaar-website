<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class ContactController extends Controller
{
    public function show()
    {
        return view('contact.show');
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        try {
            $this->sendContactEmail($validated);
            return back()->with('success', 'Thank you for contacting us! We will get back to you soon.');
        } catch (\Swift_TransportException $e) {
            \Log::error('Contact form email transport failed: ' . $e->getMessage());
            return back()->with('error', 'Sorry, there was an error connecting to the email server. Please try again later.');
        } catch (\Exception $e) {
            \Log::error('Contact form email failed: ' . $e->getMessage());
            \Log::error('Contact form email stack trace: ' . $e->getTraceAsString());
            return back()->with('error', 'Sorry, there was an error sending your message. Please try again later.');
        }
    }

    /**
     * Send contact email to admin
     */
    private function sendContactEmail($data)
    {
        $adminEmail = env('MAIL_FROM_ADDRESS', 'maimoonamuq20062005@gmail.com');
        Mail::to($adminEmail)->send(new ContactMail($data));
    }
}

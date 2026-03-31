<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreInquiryRequest;
use Illuminate\Support\Facades\Mail;
use App\Models\Inquiry;
use App\Models\Client;
use App\Mail\InquiryThankYou;
use App\Mail\AdminInquiryNotification;

class InquiryController extends Controller
{
    public function store(StoreInquiryRequest $request)
    {
        $validated = $request->validated();

        $inquiry = Inquiry::create([
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'phone'      => $validated['phone'],
            'event_date' => $validated['event_date'],
            'event_type' => $validated['event_type'],
            'message'    => $validated['message'],
            'status'     => 'new',
        ]);

        // Auto-create client record if not already exists
        Client::firstOrCreate(
            ['email' => $request->email],
            ['name' => $request->name, 'phone' => $request->phone]
        );

        // Send thank-you email to user
        try {
            Mail::to($inquiry->email)->send(new InquiryThankYou($inquiry));
        } catch (\Exception $e) {
            // Log but don't break the submission
        }

        // Send notification to admin
        try {
            Mail::to(config('mail.admin_email', 'admin@decideus.com'))
                ->send(new AdminInquiryNotification($inquiry));
        } catch (\Exception $e) {
            // Log but don't break the submission
        }

        return redirect()->back()->with('success', 'Inquiry submitted successfully! We will get back to you within 24 hours.');
    }
}

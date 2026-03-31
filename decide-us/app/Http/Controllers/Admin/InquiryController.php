<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Mail\AdminInquiryReply;
use App\Mail\QuotationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class InquiryController extends Controller
{
    public function index(Request $request)
    {
        $status   = $request->get('status');
        $search   = $request->get('search');

        $inquiries = Inquiry::when($status, fn($q) => $q->where('status', $status))
            ->when($search, fn($q) => $q->where('name', 'like', "%$search%")
                ->orWhere('email', 'like', "%$search%")
                ->orWhere('event_type', 'like', "%$search%"))
            ->latest()
            ->paginate(15);

        return view('admin.inquiries.index', compact('inquiries', 'status', 'search'));
    }

    public function show($id)
    {
        $inquiry = Inquiry::findOrFail($id);
        return view('admin.inquiries.show', compact('inquiry'));
    }

    public function sendReply(Request $request, $id)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $inquiry = Inquiry::findOrFail($id);

        Mail::to($inquiry->email)->send(new AdminInquiryReply($inquiry, $request->subject, $request->message));

        // Update status to contacted if still new
        if ($inquiry->status === 'new') {
            $inquiry->update(['status' => 'contacted']);
        }

        return back()->with('success', 'Reply sent to ' . $inquiry->email . ' successfully.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:new,contacted,quotation_sent,booked,closed',
        ]);

        $inquiry = Inquiry::findOrFail($id);
        $inquiry->update(['status' => $request->status]);

        return back()->with('success', 'Status updated to "' . ucfirst(str_replace('_', ' ', $request->status)) . '".');
    }

    public function convertToQuotation($id)
    {
        $inquiry = Inquiry::findOrFail($id);

        // Check if already converted
        if ($inquiry->quotation) {
            return redirect()->route('admin.quotations.show', $inquiry->quotation->id)
                ->with('info', 'This inquiry already has a quotation.');
        }

        return redirect()->route('admin.quotations.create', ['inquiry_id' => $id]);
    }
}

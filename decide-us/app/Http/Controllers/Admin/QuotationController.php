<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\Inquiry;
use App\Mail\QuotationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;

class QuotationController extends Controller
{
    public function index()
    {
        $quotations = Quotation::with('items')->latest()->paginate(15);
        return view('admin.quotations.index', compact('quotations'));
    }

    public function create(Request $request)
    {
        $inquiry = $request->inquiry_id ? Inquiry::find($request->inquiry_id) : null;
        return view('admin.quotations.create', compact('inquiry'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_name'  => 'required|string|max:255',
            'client_email' => 'required|email',
            'event_type'   => 'required|string',
            'event_date'   => 'required|date',
            'services'     => 'required|array|min:1',
            'services.*.service_name' => 'required|string',
            'services.*.price'        => 'required|numeric|min:0',
            'services.*.quantity'     => 'required|integer|min:1',
            'advance_payment'         => 'nullable|numeric|min:0',
        ]);

        $total = 0;
        foreach ($request->services as $item) {
            $total += ($item['price'] * $item['quantity']);
        }

        $quotation = Quotation::create([
            'inquiry_id'   => $request->inquiry_id ?: null,
            'client_name'  => $request->client_name,
            'client_email' => $request->client_email,
            'event_type'   => $request->event_type,
            'event_date'   => $request->event_date,
            'total_amount' => $total,
            'advance_payment' => $request->advance_payment ?? 0,
            'notes'        => $request->notes,
            'status'       => 'draft',
        ]);

        foreach ($request->services as $item) {
            $quotation->items()->create([
                'service_name' => $item['service_name'],
                'price'        => $item['price'],
                'quantity'     => $item['quantity'],
                'subtotal'     => $item['price'] * $item['quantity'],
            ]);
        }

        // Update inquiry status if linked
        if ($request->inquiry_id) {
            Inquiry::where('id', $request->inquiry_id)->update(['status' => 'quotation_sent']);
        }

        return redirect()->route('admin.quotations.show', $quotation->id)
            ->with('success', 'Quotation created successfully!');
    }

    public function show($id)
    {
        $quotation = Quotation::with('items', 'inquiry')->findOrFail($id);
        return view('admin.quotations.show', compact('quotation'));
    }

    public function downloadPdf($id)
    {
        $quotation = Quotation::with('items')->findOrFail($id);
        $pdf = Pdf::loadView('admin.pdf.quotation', compact('quotation'));
        $pdf->setPaper('A4', 'portrait');
        return $pdf->download('Quotation-' . $quotation->id . '-' . $quotation->client_name . '.pdf');
    }

    public function sendEmail($id)
    {
        $quotation = Quotation::with('items')->findOrFail($id);
        $pdf = Pdf::loadView('admin.pdf.quotation', compact('quotation'));
        $pdfContent = $pdf->output();

        Mail::to($quotation->client_email)->send(new QuotationMail($quotation, $pdfContent));

        $quotation->update(['status' => 'sent']);

        return back()->with('success', 'Quotation sent to ' . $quotation->client_email . ' successfully!');
    }
}

@extends('admin.layouts.admin')

@section('title', 'Quotation #' . $quotation->id)
@section('page-title', 'Quotation Details')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap');

    .quotation-wrapper {
        padding: 2rem 0;
    }

    .quotation-document {
        font-family: 'Inter', sans-serif;
        color: #1a1a1a;
        /* Slightly transparent to let brand watermark show if it exists behind the layout */
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(8px);
        max-width: 900px;
        margin: 0 auto;
        padding: 4.5rem;
        border: 1px solid rgba(0,0,0,0.06);
        box-shadow: 0 20px 50px rgba(0,0,0,0.04);
        border-top: 5px solid #C5A059; /* Elegant Gold Accent */
        border-radius: 4px;
    }

    /* Elegant Serif for Headings */
    .quotation-document h1, 
    .quotation-document h2, 
    .quotation-document h3, 
    .quotation-document h4, 
    .quotation-document h5, 
    .quotation-document h6,
    .font-serif {
        font-family: 'Playfair Display', serif;
    }

    /* Custom Variables & Colors */
    .text-gold {
        color: #C5A059 !important;
    }
    .text-dark {
        color: #111111 !important;
    }
    .text-muted {
        color: #666666 !important;
    }

    /* Typographic System Helpers */
    .text-titlecase { text-transform: capitalize !important; }
    
    /* Layout & Hierarchy */
    .brand-name {
        font-size: 1.8rem;
        font-weight: 700;
        letter-spacing: 3px;
        color: #000;
        margin-bottom: 0.25rem;
    }
    
    .section-title {
        font-size: 1.15rem;
        font-weight: 600;
        letter-spacing: 2.5px;
        color: #000;
        border-bottom: 1px solid #eaeaea;
        padding-bottom: 0.75rem;
        margin-bottom: 1.8rem;
    }

    .label-title {
        font-family: 'Inter', sans-serif;
        font-size: 0.75rem;
        font-weight: 600;
        color: #888;
        letter-spacing: 0.5px;
        margin-bottom: 0.4rem;
    }

    /* Grid Table styling for minimal/clean look */
    .quotation-table th {
        font-family: 'Playfair Display', serif;
        font-size: 0.85rem;
        font-weight: 600;
        color: #000;
        letter-spacing: 1px;
        border-bottom: 2px solid #111 !important;
        padding: 1rem 0;
        background: transparent !important;
    }

    .quotation-table td {
        padding: 1.25rem 0;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
        background: transparent !important;
    }

    /* Total Amounts Table */
    .table-totals td {
        padding: 0.85rem 0;
        border: none;
        background: transparent !important;
    }

    /* Utilities */
    .fw-medium { font-weight: 500 !important; }
    .fw-semibold { font-weight: 600 !important; }
    
    @media print {
        .admin-sidebar, .admin-navbar, .page-header, .print-hide { display: none !important; }
        .quotation-document { 
            box-shadow: none; border: none; padding: 0; width: 100%; max-width: 100%; border-top: 5px solid #C5A059;
            background: transparent !important;
        }
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4 print-hide">
    <a href="{{ route('admin.quotations.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
        <i class="fas fa-arrow-left me-1"></i> Back to Quotations
    </a>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.quotations.pdf', $quotation->id) }}" target="_blank" class="btn btn-outline-dark rounded-pill px-3">
            <i class="fas fa-file-pdf me-1"></i> Download PDF
        </a>
        <form action="{{ route('admin.quotations.send', $quotation->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-dark rounded-pill px-3"
                onclick="return confirm('Send quotation PDF to {{ $quotation->client_email }}?')">
                <i class="fas fa-paper-plane me-1"></i> Send to Client
            </button>
        </form>
    </div>
</div>

<div class="quotation-wrapper">
    <div class="quotation-document position-relative">
        
        <!-- HEADER (Brand Identity) -->
        <div class="row align-items-end mb-5 pb-4" style="border-bottom: 1px solid #eaeaea;">
            <div class="col-sm-6 text-sm-start text-center mb-4 mb-sm-0">
                <h1 class="brand-name font-serif">DECIDE-US STUDIO</h1>
                <div class="text-muted" style="font-size: 0.82rem; letter-spacing: 1.5px;">PHOTOGRAPHY & CINEMATOGRAPHY</div>
            </div>
            <div class="col-sm-6 text-sm-end text-center">
                <h2 class="font-serif text-gold mb-1" style="font-size: 2.2rem; letter-spacing: 2px;">QUOTATION</h2>
                <div class="text-muted" style="font-size: 0.9rem; letter-spacing: 1px;">QT-{{ str_pad($quotation->id, 4, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>

        <!-- CLIENT & EVENT DETAILS SECTION -->
        <div class="row mb-5">
            <div class="col-md-6 mb-4 mb-md-0">
                <div class="label-title">Prepared For</div>
                <div class="fw-semibold text-titlecase fs-5 text-dark font-serif" style="letter-spacing: 0.3px;">{{ $quotation->client_name }}</div>
                <div class="text-muted" style="font-size: 0.92rem;">{{ $quotation->client_email }}</div>
            </div>
            <div class="col-md-3 mb-4 mb-md-0">
                <div class="label-title">Event Date</div>
                <div class="fw-medium text-dark text-titlecase" style="font-size: 0.95rem;">{{ $quotation->event_date->format('F d, Y') }}</div>
            </div>
            <div class="col-md-3 text-md-end">
                <div class="label-title">Date Issued</div>
                <div class="fw-medium text-dark text-titlecase" style="font-size: 0.95rem;">{{ $quotation->created_at->format('F d, Y') }}</div>
            </div>
        </div>

        <!-- PACKAGE DETAILS & PRICING TABLE -->
        <div class="mb-5">
            <h3 class="section-title font-serif">INVESTMENT OVERVIEW</h3>
            
            <div class="mb-4 d-flex align-items-center">
                <span class="label-title mb-0">Event / Package: </span>
                <span class="fw-semibold text-titlecase text-dark font-serif" style="margin-left: 12px; font-size: 1.15rem; letter-spacing: 0.5px;">{{ $quotation->event_type }}</span>
            </div>

            <div class="table-responsive">
                <table class="table quotation-table mb-0">
                    <thead>
                        <tr>
                            <th class="text-start" style="width: 8%;">#</th>
                            <th class="text-start" style="width: 47%;">SERVICE DETAILS</th>
                            <th class="text-end" style="width: 15%;">QTY</th>
                            <th class="text-end" style="width: 15%;">RATE</th>
                            <th class="text-end" style="width: 15%;">AMOUNT</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($quotation->items as $i => $item)
                        <tr>
                            <td class="text-muted" style="font-size: 0.9rem;">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="fw-medium text-titlecase text-dark" style="font-size: 0.95rem;">{{ $item->service_name }}</div>
                            </td>
                            <td class="text-end text-muted" style="font-size: 0.95rem;">{{ $item->quantity }}</td>
                            <td class="text-end text-muted" style="font-size: 0.95rem;">₹{{ number_format($item->price, 2) }}</td>
                            <td class="text-end fw-semibold text-dark" style="font-size: 1.05rem;">₹{{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TOTALS & BALANCE -->
        <div class="row mb-5">
            <div class="col-md-7"></div>
            <div class="col-md-5">
                <table class="table table-totals mb-0">
                    <tr>
                        <td class="text-muted" style="font-size: 0.95rem;">Subtotal Amount</td>
                        <td class="text-end fw-medium text-dark" style="font-size: 1.05rem;">₹{{ number_format($quotation->total_amount, 2) }}</td>
                    </tr>
                    @if($quotation->advance_payment > 0)
                    <tr>
                        <td class="text-muted" style="font-size: 0.95rem;">Advance Received</td>
                        <td class="text-end text-muted pb-3" style="font-size: 1.05rem;">- ₹{{ number_format($quotation->advance_payment, 2) }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td class="font-serif align-middle" style="border-top: 2px solid #111; padding-top: 1.25rem; font-weight: 700; font-size: 0.95rem; letter-spacing: 1.5px;">BALANCE DUE</td>
                        <td class="text-end font-serif text-gold align-middle" style="border-top: 2px solid #111; padding-top: 1.25rem; font-size: 1.6rem; font-weight: 700;">₹{{ number_format($quotation->balance_amount, 2) }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- TERMS & CONDITIONS / NOTES -->
        <div class="mb-5 pt-4" style="border-top: 1px solid #eaeaea;">
            <h3 class="section-title font-serif" style="border: none; padding-bottom: 0; margin-bottom: 1.2rem;">TERMS & CONDITIONS</h3>
            
            <div class="text-muted" style="font-size: 0.85rem; line-height: 1.8;">
                @if($quotation->notes)
                    {!! nl2br(e($quotation->notes)) !!}
                @else
                    Deposit requirement: A 50% non-refundable retainer is required to secure the date. 
                    Remaining balance is due 7 days prior to the event date. Travel fees may apply for locations 
                    outside our standard radius. Final images will be delivered within 4-6 weeks after the event. 
                    All raw materials remain the copyright of Decide-Us Studio.
                @endif
            </div>
        </div>

        <!-- FOOTER -->
        <div class="mt-5 text-center text-muted" style="font-size: 0.8rem; padding-top: 2rem; border-top: 1px solid #eaeaea;">
            <div class="mb-2 font-serif text-dark" style="letter-spacing: 2px; font-weight: 600;">LOOKING FORWARD TO WORKING WITH YOU</div>
            <p class="mb-0">Please contact us if you have any questions concerning this quotation.</p>
        </div>

    </div>
</div>
@endsection
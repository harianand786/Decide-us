<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Quotation #{{ $quotation->id }}</title>
    <!-- Use Google Fonts (DomPDF uses default sans-serif if not pre-installed but this sets the cascade) -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            color: #1a1a1a;
            background: #fff;
            margin: 0;
            padding: 20px;
            line-height: 1.6;
        }

        .heading-font {
            font-family: 'Playfair Display', serif;
        }

        .text-gold {
            color: #C5A059 !important;
        }

        .text-dark {
            color: #111111 !important;
        }

        .text-muted {
            color: #666666 !important;
        }

        .text-uppercase { text-transform: uppercase !important; }
        .text-titlecase { text-transform: capitalize !important; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        /* Header */
        .header {
            width: 100%;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eaeaea;
        }

        .header td {
            vertical-align: bottom;
        }

        .header-brand {
            width: 60%;
        }

        .header-brand h1 {
            font-size: 28px;
            font-weight: 700;
            margin: 0 0 5px 0;
            letter-spacing: 3px;
            color: #000;
        }

        .header-brand .tagline {
            font-size: 11px;
            font-weight: 400;
            letter-spacing: 1.5px;
            color: #666;
            text-transform: uppercase;
        }

        .header-meta {
            width: 40%;
            text-align: right;
        }

        .header-meta h2 {
            font-size: 28px;
            color: #C5A059;
            margin: 0 0 5px 0;
            letter-spacing: 2px;
        }

        .meta-table {
            width: 100%;
        }

        .meta-table td {
            font-size: 12px;
            padding: 2px 0;
            text-align: right;
        }

        .meta-label {
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            font-size: 10px;
            color: #888;
            width: 60%;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Client Section */
        .client-section {
            margin-bottom: 40px;
        }

        .client-section td {
            vertical-align: top;
        }

        .label-title {
            font-weight: 600;
            font-size: 11px;
            color: #888;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }

        .info-block p {
            margin: 0 0 4px 0;
            font-size: 13px;
        }

        .info-block .client-name {
            font-weight: 600;
            color: #111;
            font-size: 16px;
            letter-spacing: 0.5px;
        }

        /* Section Titles */
        .section-title {
            font-size: 14px;
            font-weight: 600;
            color: #000;
            letter-spacing: 2.5px;
            margin-bottom: 15px;
            border-bottom: 1px solid #eaeaea;
            padding-bottom: 8px;
        }

        /* Services Table */
        .services-table th {
            text-align: left;
            padding: 12px 15px;
            color: #000;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            border-bottom: 2px solid #111;
            background: transparent;
        }

        .services-table td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
            font-size: 14px;
            color: #111;
        }

        /* Summary Area */
        .summary-container {
            width: 100%;
            margin-top: 10px;
            margin-bottom: 50px;
        }

        .summary-wrapper {
            float: right;
            width: 45%;
        }

        .summary-table td {
            padding: 10px 15px;
            text-align: right;
            font-size: 14px;
        }

        .summary-label {
            color: #666;
        }

        .summary-table .grand-total td {
            font-size: 20px;
            font-weight: 700;
            color: #111;
            border-top: 2px solid #111;
            padding-top: 15px;
        }

        .clearfix {
            clear: both;
        }

        /* Notes & Terms */
        .bottom-sections {
            margin-top: 40px;
            border-top: 1px solid #eaeaea;
            padding-top: 20px;
        }

        .bottom-sections td {
            vertical-align: top;
            padding-right: 30px;
            width: 100%;
        }

        .terms-text {
            color: #666;
            font-size: 12px;
            line-height: 1.8;
        }

        /* Signature */
        .signature-section {
            margin-top: 60px;
            width: 100%;
            page-break-inside: avoid;
        }

        .sign-line {
            border-top: 1px solid #333;
            width: 200px;
            padding-top: 8px;
            font-size: 11px;
            letter-spacing: 1px;
            color: #333;
        }

        /* Footer */
        .footer {
            position: fixed;
            bottom: -30px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 11px;
            color: #888;
            border-top: 1px solid #eaeaea;
            padding-top: 15px;
        }

        /* Watermark Background */
        .watermark {
            position: fixed;
            top: 25%;
            left: 15%;
            width: 70%;
            opacity: 0.04;
            z-index: -1000;
            text-align: center;
        }

        .watermark img {
            width: 100%;
            max-width: 500px;
        }
    </style>
</head>

<body>

    <!-- Watermark Logo -->
    <div class="watermark">
        <img src="{{ public_path('assets/images/logo.png') }}" alt="Decide-Us Studio Logo Background">
    </div>

    <!-- Header -->
    <table class="header">
        <tr>
            <td class="header-brand">
                <h1 class="heading-font text-uppercase">DECIDE-US STUDIO</h1>
                <div class="tagline">Photography & Cinematography</div>
            </td>
            <td class="header-meta">
                <h2 class="heading-font text-gold text-uppercase">QUOTATION</h2>
                <table class="meta-table">
                    <tr>
                        <td class="meta-label">Prepared For:</td>
                        <td class="text-dark heading-font text-titlecase" style="font-size:14px; font-weight:600;">{{ $quotation->client_name }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">Quote No:</td>
                        <td class="text-dark">QT-{{ str_pad($quotation->id, 4, '0', STR_PAD_LEFT) }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">Date Issued:</td>
                        <td class="text-dark">{{ $quotation->created_at->format('M d, Y') }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Client & Event Info -->
    <table class="client-section">
        <tr>
            <td style="width: 50%; padding-right: 20px;">
                <div class="label-title text-uppercase">Event / Package</div>
                <div class="info-block">
                    <p class="client-name heading-font text-titlecase">{{ $quotation->event_type }}</p>
                </div>
            </td>
            <td style="width: 50%; text-align: right;">
                <div class="label-title text-uppercase">Event Date</div>
                <div class="info-block" style="text-align: right;">
                    <p><span class="text-titlecase font-medium text-dark">{{ $quotation->event_date->format('l, F j, Y') }}</span></p>
                </div>
            </td>
        </tr>
    </table>

    <!-- Services Table (No Prices) -->
    <h3 class="section-title heading-font text-uppercase">INVESTMENT OVERVIEW</h3>
    <table class="services-table">
        <thead>
            <tr>
                <th style="width: 8%;" class="text-uppercase">#</th>
                <th style="width: 92%;" class="text-uppercase">SERVICE DETAILS</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quotation->items as $i => $item)
            <tr>
                <td class="text-muted">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
                <td>
                    <strong class="text-titlecase" style="font-weight: 500;">{{ $item->service_name }}</strong>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Amount Summary -->
    <div class="summary-container">
        <div class="summary-wrapper">
            <table class="summary-table">
                <tr>
                    <td class="summary-label text-titlecase">Subtotal Amount</td>
                    <td class="text-dark">₹{{ number_format($quotation->total_amount, 2) }}</td>
                </tr>
                @if($quotation->advance_payment > 0)
                <tr>
                    <td class="summary-label text-titlecase">Advance Received</td>
                    <td class="text-muted">- ₹{{ number_format($quotation->advance_payment, 2) }}</td>
                </tr>
                <tr class="grand-total">
                    <td class="text-uppercase heading-font" style="font-size: 14px; letter-spacing: 1px;">BALANCE DUE</td>
                    <td class="text-gold heading-font">₹{{ number_format($quotation->balance_amount, 2) }}</td>
                </tr>
                @else
                <tr class="grand-total">
                    <td class="text-uppercase heading-font" style="font-size: 14px; letter-spacing: 1px;">TOTAL AMOUNT</td>
                    <td class="text-gold heading-font">₹{{ number_format($quotation->total_amount, 2) }}</td>
                </tr>
                @endif
            </table>
        </div>
        <div class="clearfix"></div>
    </div>

    <!-- Notes & Terms -->
    <table class="bottom-sections">
        <tr>
            <td style="width: 100%; padding-right: 0;">
                <div class="section-title heading-font text-uppercase" style="border:none; margin-bottom: 5px;">TERMS & CONDITIONS</div>
                <div class="terms-text">
                    @if($quotation->notes)
                        {!! nl2br(e($quotation->notes)) !!}
                    @else
                        Deposit requirement: A 50% non-refundable retainer is required to secure the date. 
                        Remaining balance is due 7 days prior to the event date. Travel fees may apply for locations 
                        outside our standard radius. Final images will be delivered within 4-6 weeks after the event. 
                        All raw materials remain the copyright of Decide-Us Studio.
                    @endif
                </div>
            </td>
        </tr>
    </table>

    <!-- Signature -->
    <table class="signature-section">
        <tr>
            <td style="width: 50%; vertical-align: bottom;">
                <div class="sign-line text-uppercase" style="text-transform: uppercase !important;">
                    Client Signature
                </div>
            </td>
            <td style="width: 50%; vertical-align: bottom; text-align: right;">
                <div style="margin-bottom: 10px;">
                    <span class="heading-font text-gold" style="font-size: 26px; font-style: italic;">Decide-Us</span>
                </div>
                <div class="sign-line text-uppercase" style="display: inline-block; text-align: left; text-transform: uppercase !important;">
                    Authorized Signature
                </div>
            </td>
        </tr>
    </table>

    <div class="footer text-titlecase" style="text-transform: none !important;">
        <span class="heading-font text-dark text-uppercase" style="letter-spacing: 1.5px; font-size: 12px; display: block; margin-bottom: 4px; font-weight:600;">LOOKING FORWARD TO WORKING WITH YOU</span>
        Please contact us if you have any questions concerning this quotation.
    </div>

</body>

</html>
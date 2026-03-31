@extends('admin.layouts.admin')

@section('title', 'Create Quotation')
@section('page-title', 'Create New Quotation')

@section('content')

<div class="mb-4">
    <a href="{{ route('admin.quotations.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<form action="{{ route('admin.quotations.store') }}" method="POST" id="quotation-form">
    @csrf
    @if($inquiry)
    <input type="hidden" name="inquiry_id" value="{{ $inquiry->id }}">
    @endif

    <div class="row g-4">
        {{-- Client Details --}}
        <div class="col-lg-5">
            <div class="card border-0 rounded-3 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 pb-2 px-4">
                    <h6 class="fw-bold mb-0"><i class="fas fa-user me-2 text-primary"></i>Client Details</h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="mb-3">
                        <label class="form-label fw-500" style="font-size:.85rem;">Client Name <span class="text-danger">*</span></label>
                        <input type="text" name="client_name" class="form-control" required
                            value="{{ old('client_name', $inquiry->name ?? '') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-500" style="font-size:.85rem;">Client Email <span class="text-danger">*</span></label>
                        <input type="email" name="client_email" class="form-control" required
                            value="{{ old('client_email', $inquiry->email ?? '') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-500" style="font-size:.85rem;">Event Type <span class="text-danger">*</span></label>
                        <input type="text" name="event_type" class="form-control" required
                            value="{{ old('event_type', $inquiry->event_type ?? '') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-500" style="font-size:.85rem;">Event Date <span class="text-danger">*</span></label>
                        <input type="date" name="event_date" class="form-control" required
                            value="{{ old('event_date', $inquiry?->event_date ? $inquiry->event_date->format('Y-m-d') : '') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-500" style="font-size:.85rem;">Additional Notes</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Any special notes...">{{ old('notes') }}</textarea>
                    </div>
                </div>

                {{-- Summary --}}
                <div class="card border-0 rounded-3 shadow-sm" style="background:linear-gradient(135deg,#7c3aed15,#c026d315);">
                    <div class="card-body px-4 py-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-dark fs-6">Total Amount</span>
                            <span class="fw-bold text-dark fs-5" id="total-amount-display">₹0.00</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom border-secondary border-opacity-25">
                            <span class="fw-500 text-dark fs-6" style="padding-top: 5px;">Advance Payment</span>
                            <div style="width: 150px;">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white">₹</span>
                                    <input type="number" name="advance_payment" id="advance-payment-input" class="form-control text-end fw-bold" placeholder="0.00" min="0" step="0.01" value="0">
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark fs-5">Balance Due</span>
                            <span class="fw-bold text-primary fs-4" id="grand-total-display">₹0.00</span>
                        </div>
                        <input type="hidden" name="total_amount" id="grand-total-input" value="0">
                    </div>
                </div>
            </div>

            {{-- Service Rows --}}
            <div class="col-lg-7">
                <div class="card border-0 rounded-3 shadow-sm">
                    <div class="card-header bg-white border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0"><i class="fas fa-list me-2 text-success"></i>Services</h6>
                        <button type="button" class="btn btn-sm btn-outline-success" id="add-row">
                            <i class="fas fa-plus me-1"></i> Add Service
                        </button>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <div id="service-rows">
                            <!-- Row template generated via JS -->
                        </div>
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <button type="submit" class="btn btn-primary px-5 py-2">
                        <i class="fas fa-save me-2"></i>Save Quotation
                    </button>
                </div>
            </div>
        </div>
</form>

@endsection

@push('scripts')
<script>
    let rowIndex = 0;

    function addServiceRow(data = {}) {
        const row = document.createElement('div');
        row.className = 'service-row border rounded-3 p-3 mb-3 bg-light';
        row.innerHTML = `
        <div class="row g-2 align-items-end">
            <div class="col-12">
                <label class="form-label mb-1" style="font-size:.78rem;font-weight:600;color:#555;">Service Name</label>
                <input type="text" name="services[${rowIndex}][service_name]" class="form-control form-control-sm"
                    placeholder="e.g. Full Day Photography" value="${data.service_name || ''}" required>
            </div>
            <div class="col-4">
                <label class="form-label mb-1" style="font-size:.78rem;font-weight:600;color:#555;">Price (₹)</label>
                <input type="number" name="services[${rowIndex}][price]" class="form-control form-control-sm price-input"
                    placeholder="0.00" min="0" step="0.01" value="${data.price || ''}" required>
            </div>
            <div class="col-3">
                <label class="form-label mb-1" style="font-size:.78rem;font-weight:600;color:#555;">Qty</label>
                <input type="number" name="services[${rowIndex}][quantity]" class="form-control form-control-sm qty-input"
                    placeholder="1" min="1" value="${data.quantity || 1}" required>
            </div>
            <div class="col-4">
                <label class="form-label mb-1" style="font-size:.78rem;font-weight:600;color:#555;">Subtotal</label>
                <input type="text" class="form-control form-control-sm subtotal-display" value="₹0.00" readonly
                    style="background:#fff;font-weight:600;color:#7c3aed;">
            </div>
            <div class="col-1 d-flex align-items-end">
                <button type="button" class="btn btn-sm btn-danger remove-row" title="Remove">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>`;
        document.getElementById('service-rows').appendChild(row);
        rowIndex++;
        attachListeners(row);
    }

    function attachListeners(row) {
        const price = row.querySelector('.price-input');
        const qty = row.querySelector('.qty-input');
        const subtotal = row.querySelector('.subtotal-display');
        const removeBtn = row.querySelector('.remove-row');

        function calc() {
            const p = parseFloat(price.value) || 0;
            const q = parseInt(qty.value) || 0;
            subtotal.value = '₹' + (p * q).toFixed(2);
            updateTotal();
        }

        price.addEventListener('input', calc);
        qty.addEventListener('input', calc);
        removeBtn.addEventListener('click', () => {
            row.remove();
            updateTotal();
        });
        calc();
    }

    function updateTotal() {
        let total = 0;
        document.querySelectorAll('.service-row').forEach(row => {
            const p = parseFloat(row.querySelector('.price-input').value) || 0;
            const q = parseInt(row.querySelector('.qty-input').value) || 0;
            total += p * q;
        });

        const advanceInput = document.getElementById('advance-payment-input');
        const advance = parseFloat(advanceInput.value) || 0;
        const balance = Math.max(0, total - advance);

        document.getElementById('total-amount-display').textContent = '₹' + total.toFixed(2);
        document.getElementById('grand-total-display').textContent = '₹' + balance.toFixed(2);
        document.getElementById('grand-total-input').value = total.toFixed(2);
    }

    document.getElementById('add-row').addEventListener('click', () => addServiceRow());
    document.getElementById('advance-payment-input').addEventListener('input', updateTotal);

    // Add one default row on load
    addServiceRow();
</script>
@endpush
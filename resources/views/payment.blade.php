@extends('layouts.app')
@section('title', 'Payment - Ayngaran Crackers')

@section('content')
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
          <div class="bg-success text-white text-center py-4">
            <i class="fas fa-check-circle fs-1 mb-2"></i>
            <h4 class="mb-0">Order Placed Successfully!</h4>
            <p class="mb-0 text-white-50">Order #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</p>
          </div>

          <div class="card-body p-4 text-center">
            <h5 class="fw-bold mb-3">Total Amount to Pay: <span
                class="text-success fs-3 d-block mt-2">₹{{ number_format($order->total_amount, 2) }}</span></h5>

            <div class="alert alert-info border-0 rounded-3 mb-4">
              <i class="fas fa-info-circle me-2"></i> Please scan the QR code to complete your payment using GPay or any
              UPI app.
            </div>

            <!-- QR Code -->
            <div class="d-inline-block bg-light p-3 rounded-4 border mb-3 shadow-sm">
              <img src="{{ asset('images/QR Code.jpg') }}" alt="GPay QR Code" class="img-fluid rounded"
                style="width: 250px;">
            </div>

            <div class="text-success fw-bold mb-3 fs-5">
              <i class="fas fa-mobile-alt me-2"></i> GPay & Paytm No: <br /> 9994332720
            </div>

            <div class="card border mb-4 text-start bg-light shadow-sm">
              <div class="card-header bg-dark text-white fw-bold text-center">Bank Transfer Details</div>
              <div class="card-body p-3" style="font-size:14px; line-height: 1.8;">
                <div class="d-flex justify-content-between border-bottom pb-1 mb-1">
                  <span class="text-muted">Account Name</span>
                  <strong class="text-dark">M/S. Aarthi Traders</strong>
                </div>
                <div class="d-flex justify-content-between border-bottom pb-1 mb-1">
                  <span class="text-muted">Account No</span>
                  <strong class="text-dark">5881771064</strong>
                </div>
                <div class="d-flex justify-content-between border-bottom pb-1 mb-1">
                  <span class="text-muted">IFSC Code</span>
                  <strong class="text-dark">CBIN0280925</strong>
                </div>
                <div class="d-flex justify-content-between border-bottom pb-1 mb-1">
                  <span class="text-muted">Bank Name</span>
                  <strong class="text-dark">Central Bank of India</strong>
                </div>
                <div class="d-flex justify-content-between">
                  <span class="text-muted">Branch</span>
                  <strong class="text-dark">Kovilpatti</strong>
                </div>
              </div>
            </div>

            <form action="{{ route('payment.confirm', $order->id) }}" method="POST">
              @csrf

              <div class="mb-4 text-start">
                <label class="form-label fw-bold">UTR ID / Transaction ID <small
                    class="text-muted">(Optional)</small></label>
                <input type="text" name="utr_number" class="form-control form-control-lg bg-light"
                  placeholder="e.g. 312345678901">
                <div class="form-text">Enter the 12-digit transaction ID if available.</div>
              </div>

              <button type="submit" class="btn btn-success btn-lg w-100 fw-bold rounded-pill shadow-sm">
                <i class="fas fa-check-circle me-2"></i> I have paid, Confirm Order
              </button>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
@extends('layouts.app')
@section('title', 'Cart - Ayngaran Crackers')

@section('content')
<div class="container py-5">
  <h2 class="section-title">🛒 Your Cart</h2>
  <div class="section-underline"></div>

  @if(empty($cart))
    <p class="text-center text-muted mt-4">Cart காலியா இருக்கு! <a href="{{ route('home') }}">Products பாருங்க</a></p>
  @else
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-sm">
        <div class="card-body">
          @foreach($cart as $item)
          <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
            <div>
              <span class="fs-4 me-2">{{ $item['emoji'] }}</span>
              <strong>{{ $item['name'] }}</strong>
              <div class="text-muted small">₹{{ $item['price'] }} × {{ $item['qty'] }}</div>
            </div>
            <div class="d-flex align-items-center gap-3">
              <strong>₹{{ $item['price'] * $item['qty'] }}</strong>
              <form method="POST" action="{{ route('cart.remove', $item['id']) }}">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">✕</button>
              </form>
            </div>
          </div>
          @endforeach

          <hr>
          <form method="POST" action="{{ route('cart.checkout') }}">
            @csrf
            
            <h5 class="mb-3">Delivery Details</h5>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Name <span class="text-danger">*</span></label>
                <input type="text" name="customer_name" class="form-control" required placeholder="Enter your name">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Phone <span class="text-danger">*</span></label>
                <input type="text" name="customer_phone" class="form-control" required placeholder="Enter WhatsApp number">
              </div>
              <div class="col-12 mb-3">
                <label class="form-label">Email ID <span class="text-danger">*</span></label>
                <input type="email" name="customer_email" class="form-control" required placeholder="Enter your email address">
              </div>
              <div class="col-12 mb-3">
                <label class="form-label">Full Address <span class="text-muted">(Optional)</span></label>
                <textarea name="customer_address" class="form-control" rows="2" placeholder="Enter delivery address"></textarea>
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3 border-top pt-3">
              <h4 class="mb-0">Total: <strong class="text-success">₹{{ number_format($total) }}</strong></h4>
              <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success px-4 py-2 fw-bold">Proceed to Payment ➞</button>
              </div>
            </div>
          </form>

          <form id="clearCartForm" method="POST" action="{{ route('cart.clear') }}" class="text-end mt-2">
            @csrf
            <button type="submit" class="btn btn-sm btn-link text-danger text-decoration-none">Clear Cart</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  @endif
</div>
@endsection
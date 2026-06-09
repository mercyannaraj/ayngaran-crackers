@extends('layouts.app')
@section('title', 'Quick Enquiry - Ayngaran Crackers')

@push('styles')
  <style>
    .enquiry-header {
      background: var(--secondary);
      color: white;
      padding: clamp(30px, 5vw, 40px) 15px;
      text-align: center;
      margin-bottom: clamp(30px, 5vw, 40px);
      min-height: 200px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .enquiry-header h1 {
      font-weight: 700;
      margin: 0;
      text-shadow: 2px 2px 4px gray;
      font-size: clamp(1.8rem, 5vw, 2.5rem);
    }

    .category-title {
      color: #e81c62;
      padding: clamp(20px, 4vw, 30px) 0 10px 0;
      font-weight: 800;
      font-size: clamp(1rem, 2vw, 1.2rem);
      margin-left: clamp(0, 5vw, 70px);
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .table-responsive {
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(232, 28, 98, 0.08);
      margin-bottom: clamp(30px, 5vw, 40px);
      margin-left: clamp(0, 5vw, 70px);
      margin-right: clamp(0, -5vw, -60px);
      background: white;
      border: 1px solid rgba(232, 28, 98, 0.1);
      overflow-x: auto;
    }

    @media (max-width: 768px) {
      .table-responsive {
        margin-left: 0;
        margin-right: 0;
      }
    }

    .table { 
      margin-bottom: 0; 
      border-collapse: separate;
      border-spacing: 0;
      width: 100%;
      font-size: clamp(0.8rem, 1.5vw, 0.95rem);
      min-width: 600px;
    }

    .table thead th {
      background: linear-gradient(135deg, #e81c62 0%, #ff6fab 100%) !important;
      color: white !important;
      font-weight: 700;
      border: none !important;
      vertical-align: middle;
      padding: clamp(12px, 2vw, 16px) clamp(10px, 1.5vw, 14px);
      font-size: clamp(0.75rem, 1.3vw, 0.9rem);
      letter-spacing: 0.5px;
      text-transform: uppercase;
    }

    .table tbody tr {
      transition: all 0.2s ease-in-out;
    }

    .table tbody tr:hover {
      background-color: #fff0f5 !important;
    }

    .table td {
      vertical-align: middle;
      padding: clamp(10px, 2vw, 14px) clamp(8px, 1.5vw, 12px);
      border-bottom: 1px solid #f2f2f2;
      color: #444;
      font-size: clamp(0.8rem, 1.5vw, 0.95rem);
    }

    .table tbody tr:last-child td {
      border-bottom: none;
    }

    .qty-input {
      width: clamp(60px, 10vw, 75px);
      text-align: center;
      border: 2px solid #fce4ee;
      border-radius: 8px;
      padding: clamp(6px, 1.5vw, 8px) 5px;
      font-weight: 600;
      color: #e81c62;
      background: #fffafa;
      transition: all 0.3s;
      outline: none;
      font-size: clamp(0.8rem, 1.2vw, 0.95rem);
    }

    .qty-input:focus {
      border-color: #e81c62;
      box-shadow: 0 0 0 3px rgba(232, 28, 98, 0.15);
      background: white;
    }

    .price-col {
      font-weight: 800;
      color: #e81c62;
      font-size: clamp(0.9rem, 2vw, 1.15rem);
    }

    .old-price {
      text-decoration: line-through;
      color: #adb5bd;
      font-size: clamp(0.75rem, 1.2vw, 0.9rem);
      font-weight: 500;
    }

    .discount-col {
      font-weight: 700;
      color: #198754;
      background: #e6f6ec;
      padding: 4px 10px;
      border-radius: 8px;
      display: inline-block;
      font-size: clamp(0.75rem, 1.2vw, 0.85rem);
      white-space: nowrap;
    }

    .sticky-sidebar { 
      position: fixed; 
      right: 15px; 
      top: 120px; 
      width: clamp(280px, 80vw, 300px);
      z-index: 1040;
      max-height: calc(100vh - 150px);
      overflow-y: auto;
    }

    @media (max-width: 768px) {
      .sticky-sidebar {
        position: static;
        width: 100%;
        margin-top: 20px;
        margin-bottom: 20px;
        top: auto;
        right: auto;
      }
    }

    /* ── Summary Box ── */
    .summary-box {
      background: #ffffff;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 8px 32px rgba(232, 28, 98, 0.13);
      border: 1.5px solid #f9c0d4;
    }

    .summary-box-header {
      background: linear-gradient(135deg, #e81c62 0%, #ff6fab 100%);
      padding: clamp(12px, 2vw, 16px) clamp(15px, 3vw, 20px);
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .summary-box-header h4 {
      color: white;
      font-weight: 800;
      font-size: clamp(0.95rem, 1.8vw, 1.05rem);
      margin: 0;
      letter-spacing: 0.3px;
    }
    .summary-box-header .header-icon {
      background: rgba(255, 255, 255, 0.22);
      border-radius: 8px;
      padding: 5px 8px;
      font-size: 1rem;
      line-height: 1;
    }

    .summary-box-body { padding: 18px 20px 8px; }

    .summary-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 0;
      border-bottom: 1px dashed #fce4ee;
    }
    .summary-item:last-child { border-bottom: none; }
    .summary-item .s-label {
      font-size: 0.88rem;
      font-weight: 600;
      color: #a0607a;
      text-transform: uppercase;
      letter-spacing: 0.4px;
    }
    .summary-item .s-value {
      font-size: 1rem;
      font-weight: 800;
      color: #b5154e;
    }

    .offer-pill {
      display: inline-block;
      background: linear-gradient(90deg, #e81c62, #ff6fab);
      color: white;
      font-size: 0.78rem;
      font-weight: 700;
      padding: 3px 12px;
      border-radius: 20px;
      letter-spacing: 0.4px;
    }

    .summary-total-row {
      background: #fff0f5;
      border-radius: 10px;
      padding: 12px 16px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin: 10px 20px 16px;
      border: 1.5px solid #f9c0d4;
    }
    .summary-total-row .t-label {
      font-size: 0.92rem;
      font-weight: 700;
      color: #a0607a;
    }
    .summary-total-row .t-value {
      font-size: 1.35rem;
      font-weight: 900;
      color: #e81c62;
    }

    .summary-actions {
      display: flex;
      gap: 10px;
      padding: 0 20px 20px;
    }

    /* Clear button */
    .btn-clear-custom {
      flex: 1;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      padding: 10px 14px;
      border-radius: 9px;
      border: 2px solid #e81c62;
      background: transparent;
      color: #e81c62;
      font-size: 0.88rem;
      font-weight: 700;
      cursor: pointer;
      transition: background 0.2s, color 0.2s;
    }
    .btn-clear-custom:hover { background: #e81c62; color: white; }

    /* Checkout split button */
    .btn-checkout-split {
      flex: 2;
      display: inline-flex;
      align-items: center;
      border-radius: 9px;
      overflow: hidden;
      border: none;
      font-size: 0.88rem;
      font-weight: 700;
      cursor: pointer;
    }
    .btn-checkout-split .c-main {
      flex: 1;
      padding: 10px 14px;
      background: #e81c62;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      transition: background 0.25s;
    }
    .btn-checkout-split .c-arrow {
      padding: 10px 13px;
      background: #b5154e;
      color: white;
      display: flex;
      align-items: center;
      transition: background 0.25s;
    }
    .btn-checkout-split .c-arrow i {
      font-size: 0.95rem;
      transition: transform 0.25s;
    }
    .btn-checkout-split:hover .c-main  { background: #c4154e; }
    .btn-checkout-split:hover .c-arrow { background: #e81c62; }
    .btn-checkout-split:hover .c-arrow i { transform: translateX(4px); }

    .summary-note {
      font-size: 0.75rem;
      color: #b07090;
      text-align: center;
      padding: 0 20px 16px;
      line-height: 1.5;
    }
  </style>
@endpush

@section('content')

  <div class="enquiry-header" style="background-image: url('{{ asset('images/back-ground.jpg') }}'); height: 350px; background-repeat: no-repeat; background-size: cover;">
    <div class="container">
      <h1>Quick Enquiry</h1>
      <p class="mt-2 mb-0">Select your favorite crackers and place order easily!</p>
    </div>
  </div>

  <div class="container mb-5" style="max-width: 1600px;">
    <form method="POST" action="{{ route('cart.update-multiple') }}" id="enquiry-form">
      @csrf
      <div class="row">
        <div class="col-lg-9">

          @foreach($categories as $catKey => $catLabel)
            @if(isset($productsByCategory[$catKey]) && count($productsByCategory[$catKey]) > 0)
              <h4 class="category-title">{{ $catLabel ?: 'Other Products' }}</h4>
              <div class="table-responsive">
                <table class="table table-hover table-bordered">
                  <thead>
                    <tr>
                      <th class="text-center" style="width: 70px;">Code</th>
                      <th class="text-start">Product Name</th>
                      <th class="text-center" style="width: 120px;">Actual Price (₹)</th>
                      <th class="text-center" style="width: 110px;">Discount (₹)</th>
                      <th class="text-center" style="width: 120px;">Final Price (₹)</th>
                      <th class="text-center" style="width: 80px;">Unit</th>
                      <th class="text-center" style="width: 80px;">Qty</th>
                      <th class="text-end"    style="width: 100px;">Total (₹)</th>
                      <th class="text-center" style="width: 80px;">Preview</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($productsByCategory[$catKey] as $product)
                      <tr>
                        <td class="text-center fw-bold text-muted">{{ $product->code }}</td>
                        <td class="fw-bold text-start">{{ $product->name }}</td>
                        <td class="text-center">
                          <span class="old-price">₹{{ $product->old_price ?: $product->price }}</span>
                        </td>
                        <td class="text-center">
                          <span class="discount-col">{{ $product->discount ?? 0 }}% OFF</span>
                        </td>
                        <td class="text-center price-col">₹{{ $product->price }}</td>
                        <td class="text-center text-muted">{{ $product->per }}</td>
                        <td class="text-center">
                          <input type="number" name="qty[{{ $product->id }}]" class="qty-input" value="0" min="0"
                            data-price="{{ $product->price }}" onchange="updateRowTotal(this, {{ $product->id }})">
                        </td>
                        <td class="text-end fw-bold" id="total-{{ $product->id }}" style="color: var(--primary);">₹0</td>
                        <td class="text-center">
                          @if($product->image)
                            <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->name }}"
                              onclick="showPreview('{{ asset('images/products/' . $product->image) }}', '{{ $product->name }}')"
                              style="width:55px; height:55px; object-fit:cover; border-radius:6px; cursor:pointer; border:2px solid #eee;"
                              title="Click to see bigger image">
                          @else
                            <span style="font-size:1.5rem;">{{ $product->emoji }}</span>
                          @endif
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            @endif
          @endforeach

        </div>

        {{-- Order Summary Sidebar --}}
        <div class="col-lg-3" style="margin-right:-100px;">
          <div class="sticky-sidebar">
            <div class="summary-box">

              {{-- Header --}}
              <div class="summary-box-header">
                <span class="header-icon">🛒</span>
                <h4>Order Summary</h4>
              </div>

              {{-- Info Rows --}}
              <div class="summary-box-body">
                <div class="summary-item">
                  <span class="s-label">Products</span>
                  <span class="s-value" id="grand-qty">0</span>
                </div>
                <div class="summary-item">
                  <span class="s-label">Special Offer</span>
                  <span class="offer-pill">80% Off</span>
                </div>
              </div>

              {{-- Grand Total --}}
              <div class="summary-total-row">
                <span class="t-label">Total Amount</span>
                <span class="t-value" id="grand-total">₹0.00</span>
              </div>

              {{-- Buttons --}}
              <div class="summary-actions">
                <button type="button" class="btn-clear-custom"
                  onclick="document.getElementById('enquiry-form').reset(); updateGrandTotal();">
                  <i class="fas fa-times"></i> Clear
                </button>
                <button type="submit" class="btn-checkout-split">
                  <span class="c-main">
                    <i class="fas fa-shopping-cart"></i> Checkout
                  </span>
                  <span class="c-arrow">
                    <i class="fas fa-arrow-right"></i>
                  </span>
                </button>
              </div>

              {{-- Note --}}
              <p class="summary-note">
                Clicking Checkout will update your cart and you can proceed to order via WhatsApp.
              </p>

            </div>
          </div>
        </div>

      </div>
    </form>
  </div>

  {{-- Image Preview Modal --}}
  <div class="modal fade" id="imgModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="imgModalTitle">Image Preview</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body text-center">
          <img id="imgModalSrc" src="" alt="Preview" class="img-fluid" style="border-radius: 8px; max-height: 80vh;">
        </div>
      </div>
    </div>
  </div>

@endsection

@push('scripts')
  <script>
    function updateRowTotal(input, productId) {
      const qty   = parseInt(input.value) || 0;
      const price = parseFloat(input.getAttribute('data-price'));
      const total = qty * price;
      document.getElementById('total-' + productId).innerText = '₹' + total;
      updateGrandTotal();
    }

    function updateGrandTotal() {
      let grandQty = 0;
      let grandTotal = 0;
      document.querySelectorAll('.qty-input').forEach(input => {
        const qty   = parseInt(input.value) || 0;
        const price = parseFloat(input.getAttribute('data-price'));
        grandQty   += qty;
        grandTotal += qty * price;
      });
      document.getElementById('grand-qty').innerText   = grandQty;
      document.getElementById('grand-total').innerText = '₹' + grandTotal.toFixed(2);
    }

    function showPreview(src, name) {
      document.getElementById('imgModalSrc').src         = src;
      document.getElementById('imgModalTitle').innerText = name;
      new bootstrap.Modal(document.getElementById('imgModal')).show();
    }
  </script>
@endpush
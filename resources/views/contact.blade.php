@extends('home')

@section('title', 'Contact Us')

@push('styles')
<style>
  .enquiry-header {
      background: var(--secondary);
      color: white;
      padding: clamp(30px, 5vw, 40px) 15px;
      text-align: center;
      margin-bottom: 30px;
    }

    .enquiry-header h1 {
      font-weight: 700;
      margin: 0;
      margin-top: clamp(40px, 8vw, 90px);
      text-shadow: 2px 2px 4px gray;
      font-size: clamp(1.8rem, 5vw, 2.5rem);
    }

    .enquiry-header p {
      font-size: clamp(0.9rem, 2vw, 1rem);
      margin-top: 10px !important;
    }

  .contact-wrapper { max-width: 1200px; margin: 0 auto; padding: clamp(30px, 5vw, 60px) clamp(15px, 3vw, 40px) clamp(50px, 8vw, 80px); }
  .contact-header { text-align: center; margin-bottom: clamp(30px, 5vw, 50px); }
  .contact-eyebrow { font-size: clamp(9px, 1.5vw, 10px); letter-spacing: 4px; color: #1e3a5f; font-weight: 500; margin-bottom: 6px; }
  .contact-header h1 { font-size: clamp(28px, 5vw, 56px); font-weight: 700; color: #0f172a; margin-bottom: 8px; }
  .contact-header h1 span { color: #1d4ed8; }
  .contact-divider { width: 50px; height: 2px; background: linear-gradient(90deg, #1e3a5f, #3b82f6); border-radius: 2px; margin: 0 auto; }
  .contact-grid { display: grid; grid-template-columns: 1fr 1.2fr; gap: clamp(15px, 3vw, 20px); }
  
  @media (max-width: 860px) { 
    .contact-grid { grid-template-columns: 1fr; } 
    .contact-wrapper { padding: clamp(20px, 4vw, 40px) clamp(15px, 3vw, 20px) clamp(40px, 6vw, 60px); } 
  }

  /* LEFT - Deep Navy */
  .info-card { background: linear-gradient(160deg, #0f172a, #1e3a5f); border-radius: 20px; padding: clamp(1.5rem, 3vw, 2rem); display: flex; flex-direction: column; }
  .info-card h3 { color: #fff; font-size: clamp(16px, 3vw, 20px); font-weight: 700; margin-bottom: 4px; }
  .info-card .sub { color: rgba(255,255,255,0.55); font-size: clamp(12px, 1.5vw, 13px); margin-bottom: 1.5rem; }
  .c-contact-item { display: flex; align-items: flex-start; gap: 14px; padding: 14px 0; border-bottom: 0.5px solid rgba(255,255,255,0.08); }
  .c-contact-item:last-of-type { border-bottom: none; }
  .c-icon { width: 42px; height: 42px; border-radius: 10px; background: rgba(59,130,246,0.2); display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: clamp(16px, 2vw, 18px); color: #93c5fd; }
  .c-lbl { font-size: clamp(9px, 1.5vw, 10px); color: rgba(255,255,255,0.45); letter-spacing: 1px; margin-bottom: 3px; }
  .c-val { font-size: clamp(12px, 1.5vw, 13px); color: rgba(255,255,255,0.88); line-height: 1.7; }
  .c-val a { color: rgba(255,255,255,0.88); text-decoration: none; display: block; }
  .c-val a:hover { color: #93c5fd; }
  .badge-row { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 1.2rem; }
  .c-badge { font-size: clamp(8px, 1.2vw, 10px); padding: 5px 12px; border-radius: 20px; font-weight: 500; background: rgba(59,130,246,0.15); color: #93c5fd; border: 0.5px solid rgba(59,130,246,0.25); }
  .c-map-wrap { margin-top: 1.2rem; border-radius: 12px; overflow: hidden; border: 0.5px solid rgba(255,255,255,0.1); height: clamp(150px, 30vw, 180px); }
  .c-map-wrap iframe { width: 100%; height: 100%; border: none; display: block; }
  .c-map-link { display: inline-block; margin-top: 10px; font-size: clamp(11px, 1.5vw, 12px); color: #93c5fd; text-decoration: none; font-weight: 500; }
  .c-map-link:hover { color: #bfdbfe; }

  /* RIGHT - Light Blue */
  .form-card { background: #EFF6FF; border-radius: 20px; padding: clamp(1.5rem, 3vw, 2rem); border: 0.5px solid #bfdbfe; }
  .form-card h3 { color: #0f172a; font-size: clamp(16px, 3vw, 20px); font-weight: 700; margin-bottom: 4px; }
  .form-card .sub { color: #64748b; font-size: clamp(12px, 1.5vw, 13px); margin-bottom: 1.2rem; }
  .c-form-row { display: grid; grid-template-columns: 1fr 1fr; gap: clamp(10px, 2vw, 14px); }
  
  @media (max-width: 500px) { 
    .c-form-row { grid-template-columns: 1fr; } 
  }
  
  .c-field { display: flex; flex-direction: column; gap: 6px; margin-bottom: clamp(10px, 2vw, 14px); }
  .c-field label { font-size: clamp(9px, 1.2vw, 10px); font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: #1d4ed8; }
  .c-field input, .c-field select, .c-field textarea { 
    width: 100%; 
    padding: clamp(9px, 2vw, 11px) clamp(12px, 2vw, 14px); 
    border-radius: 10px; 
    border: 1.5px solid #bfdbfe; 
    background: #fff; 
    color: #0f172a; 
    font-size: clamp(12px, 1.5vw, 13px); 
    outline: none; 
    transition: border-color 0.2s, box-shadow 0.2s; 
  }
  .c-field input::placeholder, .c-field textarea::placeholder { color: #94a3b8; }
  .c-field input:focus, .c-field select:focus, .c-field textarea:focus { border-color: #1d4ed8; box-shadow: 0 0 0 3px rgba(29,78,216,0.08); }
  .c-field select option { background: #fff; color: #0f172a; }
  .c-field textarea { resize: vertical; min-height: clamp(90px, 20vw, 110px); }
  .c-field input.is-invalid, .c-field select.is-invalid, .c-field textarea.is-invalid { border-color: #ef4444; }
  .c-error { color: #ef4444; font-size: clamp(11px, 1.5vw, 12px); margin-top: 2px; }
  .c-submit-btn { 
    width: 100%; 
    padding: clamp(12px, 2vw, 14px); 
    border: none; 
    border-radius: 12px; 
    background: linear-gradient(135deg, #1e3a5f, #1d4ed8); 
    color: #fff; 
    font-size: clamp(12px, 1.5vw, 14px); 
    font-weight: 700; 
    letter-spacing: 1.5px; 
    text-transform: uppercase; 
    cursor: pointer; 
    transition: opacity 0.2s, transform 0.15s; 
    box-shadow: 0 6px 20px rgba(29,78,216,0.2); 
    margin-top: 6px; 
  }
  .c-submit-btn:hover { opacity: 0.92; transform: translateY(-1px); }
  .c-alert-success { background: rgba(29,78,216,0.08); border: 1px solid rgba(29,78,216,0.2); border-radius: 12px; padding: clamp(12px, 2vw, 16px) clamp(15px, 3vw, 20px); text-align: center; color: #1d4ed8; font-size: clamp(12px, 1.5vw, 14px); margin-bottom: 16px; }

  @media (max-width: 768px) {
    .enquiry-header {
      height: auto !important;
      min-height: 200px;
      background-size: cover;
      background-attachment: scroll;
    }

    .contact-wrapper {
      padding: 25px 15px 40px;
    }
  }

  @media (max-width: 480px) {
    .enquiry-header {
      min-height: 150px;
      padding: 20px 10px;
      margin-bottom: 20px;
    }

    .enquiry-header h1 {
      margin-top: 20px;
    }

    .contact-wrapper {
      padding: 20px 10px 30px;
    }

    .contact-header {
      margin-bottom: 25px;
    }

    .info-card {
      padding: 1rem;
    }

    .form-card {
      padding: 1rem;
    }

    .c-contact-item {
      gap: 10px;
      padding: 10px 0;
    }

    .badge-row {
      gap: 6px;
    }

    .c-badge {
      padding: 4px 10px;
      font-size: 8px;
    }
  }
</style>
@endpush

@section('content')

<div class="enquiry-header" style="background-image: url('{{ asset('images/contact-background.jpg') }}'); height: 350px; background-repeat: no-repeat; background-size: cover;">
    <div class="container">
      <h1>Contact Us</h1>
      <p class="mt-2 mb-0">Get in touch with us for orders, enquiries, and support!</p>
    </div>
</div>

<div class="contact-wrapper">

  <div class="contact-header">
    <p class="contact-eyebrow">MERCY CRACKERS</p>
    <h1>Get In <span>Touch</span></h1>
    <div class="contact-divider"></div>
  </div>

  <div class="contact-grid">

    {{-- LEFT - Info --}}
    <div class="info-card">
      <h3>We're Here to Help</h3>
      <p class="sub">Reach out to us anytime</p>

      <div class="c-contact-item">
        <div class="c-icon"><i class="fas fa-phone"></i></div>
        <div>
          <p class="c-lbl">PHONE</p>
          <div class="c-val">
            <a href="tel:+917358194494">+91 96004 65085</a>
            <a href="tel:+919994332720">+91 93676 41972</a>
          </div>
        </div>
      </div>

      <div class="c-contact-item">
        <div class="c-icon"><i class="fas fa-envelope"></i></div>
        <div>
          <p class="c-lbl">EMAIL</p>
          <div class="c-val">
            <a href="mailto:aarthitrader09@gmail.com">mercycrackers@gmail.com</a>
          </div>
        </div>
      </div>

      <div class="c-contact-item">
        <div class="c-icon"><i class="fas fa-map-marker-alt"></i></div>
        <div>
          <p class="c-lbl">ADDRESS</p>
          <p class="c-val">2/192, Kovilpatti to Pasuvandhanai Main Road,<br>Sivandhipatti,<br>Tamil Nadu, India</p>
        </div>
      </div>

      <div class="badge-row">
        <span class="c-badge">🎆 Diwali Offers</span>
        <span class="c-badge">✅ 100% Safe</span>
        <span class="c-badge">🚀 Fast Delivery</span>
      </div>

      <div class="c-map-wrap">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15806.24!2d77.894!3d9.358!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b06ce00000000%3A0x0!2sMettamalai%2C%20Tamil%20Nadu%20626203!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin"
          allowfullscreen loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          title="Aarthi Traders Location">
        </iframe>
      </div>
      <a class="c-map-link" href="https://www.google.com/maps/search/Sattur+Sivakasi+Main+Road+Mettamalai+626203" target="_blank">
        🗺 Open in Google Maps →
      </a>
    </div>

    {{-- RIGHT - Form --}}
    <div class="form-card">
      <h3>Send an Enquiry</h3>
      <p class="sub">Fill in the form and we'll get back to you shortly.</p>

      @if(session('success'))
        <div class="c-alert-success">✅ {{ session('success') }}</div>
      @endif

      <form action="{{ route('enquiry.store') }}" method="POST" novalidate>
        @csrf
        <div class="c-form-row">
          <div class="c-field">
            <label for="first_name">First Name</label>
            <input type="text" id="first_name" name="first_name" placeholder="Ravi" value="{{ old('first_name') }}" class="{{ $errors->has('first_name') ? 'is-invalid' : '' }}" required>
            @error('first_name')<span class="c-error">{{ $message }}</span>@enderror
          </div>
          <div class="c-field">
            <label for="last_name">Last Name</label>
            <input type="text" id="last_name" name="last_name" placeholder="Kumar" value="{{ old('last_name') }}">
          </div>
        </div>

        <div class="c-field">
          <label for="phone">Phone Number</label>
          <input type="tel" id="phone" name="phone" placeholder="+91 98765 43210" value="{{ old('phone') }}" class="{{ $errors->has('phone') ? 'is-invalid' : '' }}" required>
          @error('phone')<span class="c-error">{{ $message }}</span>@enderror
        </div>

        <div class="c-field">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" placeholder="you@example.com" value="{{ old('email') }}" class="{{ $errors->has('email') ? 'is-invalid' : '' }}" required>
          @error('email')<span class="c-error">{{ $message }}</span>@enderror
        </div>

        <div class="c-field">
          <label for="subject">Subject / Enquiry Type</label>
          <select id="subject" name="subject" class="{{ $errors->has('subject') ? 'is-invalid' : '' }}" required>
            <option value="" disabled {{ old('subject') ? '' : 'selected' }}>Select a subject…</option>
            <option value="Product Enquiry"     {{ old('subject') == 'Product Enquiry'     ? 'selected' : '' }}>Product Enquiry</option>
            <option value="Pricing & Quotation" {{ old('subject') == 'Pricing & Quotation' ? 'selected' : '' }}>Pricing &amp; Quotation</option>
            <option value="Order Status"        {{ old('subject') == 'Order Status'        ? 'selected' : '' }}>Order Status</option>
            <option value="Bulk Purchase"       {{ old('subject') == 'Bulk Purchase'       ? 'selected' : '' }}>Bulk Purchase</option>
            <option value="Complaint / Feedback"{{ old('subject') == 'Complaint / Feedback'? 'selected' : '' }}>Complaint / Feedback</option>
            <option value="Other"               {{ old('subject') == 'Other'               ? 'selected' : '' }}>Other</option>
          </select>
          @error('subject')<span class="c-error">{{ $message }}</span>@enderror
        </div>

        <div class="c-field">
          <label for="message">Your Message</label>
          <textarea id="message" name="message" placeholder="Describe your enquiry in detail…" class="{{ $errors->has('message') ? 'is-invalid' : '' }}" required>{{ old('message') }}</textarea>
          @error('message')<span class="c-error">{{ $message }}</span>@enderror
        </div>

        <button type="submit" class="c-submit-btn">Send Message 🌊</button>
      </form>
    </div>

  </div>
</div>
@endsection
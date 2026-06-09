@extends('layouts.app')
@section('title', 'Enquiry - Ayngaran Crackers')

@push('styles')
<style>
  .contact-info-card { 
    background: white; 
    border-radius: 10px; 
    box-shadow: 0 5px 15px rgba(0,0,0,0.05); 
    overflow: hidden; 
    height: 100%; 
  }

  .contact-info-header { 
    background: var(--primary); 
    color: white; 
    padding: clamp(15px, 2vw, 20px); 
    font-weight: 600; 
    font-size: clamp(1rem, 1.8vw, 1.2rem); 
  }

  .contact-info-body { 
    padding: clamp(20px, 4vw, 30px); 
  }

  .contact-item { 
    display: flex; 
    align-items: flex-start; 
    margin-bottom: clamp(18px, 4vw, 25px); 
    flex-wrap: wrap;
    gap: 10px;
  }

  .contact-icon { 
    width: 45px; 
    height: 45px; 
    border-radius: 50%; 
    background: #f8f9fa; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    font-size: clamp(1rem, 1.5vw, 1.2rem); 
    color: var(--secondary); 
    margin-right: 15px; 
    flex-shrink: 0; 
    border: 1px solid #eee; 
  }

  .contact-text h5 { 
    font-size: clamp(0.95rem, 1.8vw, 1.05rem); 
    font-weight: 700; 
    color: var(--dark); 
    margin-bottom: 5px; 
  }

  .contact-text p, 
  .contact-text a { 
    margin: 0; 
    color: #666; 
    text-decoration: none; 
    font-size: clamp(0.85rem, 1.5vw, 0.95rem); 
    line-height: 1.5; 
  }

  .contact-text a:hover { 
    color: var(--primary); 
  }

  .map-container { 
    width: 100%; 
    height: clamp(200px, 40vw, 250px); 
    border-radius: 8px; 
    overflow: hidden; 
    border: 1px solid #eee; 
  }

  @media (max-width: 768px) {
    .contact-info-body {
      padding: 20px;
    }

    .contact-item {
      margin-bottom: 20px;
    }
  }

  @media (max-width: 480px) {
    .contact-info-header {
      padding: 15px;
    }

    .contact-info-body {
      padding: 15px;
    }

    .contact-item {
      margin-bottom: 15px;
    }

    .contact-icon {
      width: 40px;
      height: 40px;
      margin-right: 12px;
    }

    .map-container {
      height: 200px;
    }
  }
</style>
@endpush

@section('content')
<div class="container py-5">
  <div class="row g-4">
    
    <!-- Contact Details & Map -->
    <div class="col-lg-5">
      <div class="contact-info-card">
        <div class="contact-info-header">
          <i class="fas fa-info-circle me-2"></i> Get In Touch
        </div>
        <div class="contact-info-body">
          
          <div class="contact-item">
            <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div class="contact-text">
              <h5>Address</h5>
              <p>Sattur-Sivakasi Main Road,<br>Mettamalai - 626203.</p>
            </div>
          </div>
          
          <div class="contact-item">
            <div class="contact-icon"><i class="fas fa-phone-alt"></i></div>
            <div class="contact-text">
              <h5>Phone Number</h5>
              <p>
                <a href="tel:+917358194494">+91 73581 94494</a><br>
                <a href="tel:+919994332720">+91 99943 32720</a>
              </p>
            </div>
          </div>
          
          <div class="contact-item">
            <div class="contact-icon"><i class="fas fa-envelope"></i></div>
            <div class="contact-text">
              <h5>Email Address</h5>
              <p><a href="mailto:aarthitrader09@gmail.com">aarthitrader09@gmail.com</a></p>
            </div>
          </div>

          <div class="mt-4">
            <h5 class="fw-bold mb-3 text-dark">Our Location</h5>
            <div class="map-container">
              <iframe src="https://maps.google.com/maps?q=Sattur-Sivakasi%20Main%20Road,%20Mettamalai%20-%20626203&t=&z=13&ie=UTF8&iwloc=&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- Enquiry Form -->
    <div class="col-lg-7">
      <div class="contact-info-card">
        <div class="contact-info-header" style="background: var(--dark);">
          <i class="fas fa-envelope-open-text me-2"></i> Send an Enquiry
        </div>
        <div class="contact-info-body">
          <form method="POST" action="{{ route('enquiry.store') }}">
            @csrf
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Name *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" placeholder="Enter your name">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Phone *</label>
                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                       value="{{ old('phone') }}" placeholder="Enter phone number">
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>
            
            <div class="mb-3">
              <label class="form-label fw-bold">Email</label>
              <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Enter email address (optional)">
            </div>
            
            <div class="mb-4">
              <label class="form-label fw-bold">Message</label>
              <textarea name="message" class="form-control" rows="5"
                        placeholder="Type your message here...">{{ old('message') }}</textarea>
            </div>
            
            <button type="submit" class="btn btn-primary-custom w-100 py-3" style="font-size: 1.1rem; border-radius: 8px;">
              Submit Enquiry <i class="fas fa-paper-plane ms-2"></i>
            </button>
          </form>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
@extends('layouts.app')
@section('title', 'Ayngaran Crackers - Online Shop')

@push('styles')
  <style>
    /* ABOUT SECTION */
    .about-section {
      padding: 80px 0;
      background-color: #fff;
    }

    .about-title {
      font-size: 2rem;
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 20px;
    }

    .about-text {
      color: #666;
      font-size: 1rem;
      line-height: 1.8;
      margin-bottom: 30px;
    }

    .about-list {
      list-style: none;
      padding-left: 0;
    }

    .about-list li {
      margin-bottom: 15px;
      font-weight: 500;
      display: flex;
      align-items: center;
      color: #444;
    }

    .about-list li i {
      color: var(--primary);
      font-size: 1.2rem;
      margin-right: 10px;
    }

    .about-img-wrapper {
      position: relative;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .about-img-wrapper::before {
      content: '';
      position: absolute;
      width: 120%;
      height: 120%;
      background: radial-gradient(circle, rgba(232, 62, 140, 0.1) 0%, rgba(255, 255, 255, 0) 70%);
      z-index: 0;
    }

    .about-img {
      width: 100%;
      max-width: 450px;
      border-radius: 50%;
      border: 15px solid white;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
      z-index: 1;
    }

    /* CATEGORIES SECTION */
    .categories-section {
      background-color: #d2effcff;
      padding: 60px 0;
      width: 90%;
      margin: 0 auto;
      border-radius: 20px;
    }

    .categories-section::after {
      content: '';
      position: absolute;
      right: -50px;
      bottom: 50px;
      width: 200px;
      height: 200px;
      border: 20px solid rgba(0, 123, 255, 0.1);
      border-radius: 50%;
    }

    .cat-box {
      background: white;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
      text-align: center;
      padding-bottom: 30px;
      transition: all 0.3s;
      height: 100%;
      border-bottom: 3px solid transparent;
    }

    .cat-box:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      border-bottom: 3px solid var(--secondary);
    }

    .cat-tag {
      background: var(--secondary);
      color: white;
      display: inline-block;
      padding: 8px 25px;
      border-radius: 0 0 20px 20px;
      font-weight: 600;
      font-size: 0.9rem;
      margin-bottom: 30px;
    }

    .cat-img-box {
      width: 160px;
      height: 160px;
      margin: 0 auto;
      border-radius: 50%;
      padding: 10px;
      background: linear-gradient(135deg, #ffffffff 0%, #46b4c7ff 100%);
    }

    .cat-img-box img {
      width: 100%;
      height: 100%;
      border-radius: 50%;
      object-fit: cover;
    }


    /* Hero-section Button */
    .btn-split-enquiry {
      display: inline-flex;
      align-items: center;
      text-decoration: none;
      border-radius: 10px;
      overflow: hidden;
      font-size: 14px;
      font-weight: 500;
      border: none;
    }

    .btn-split-enquiry .split-main {
      padding: 11px 22px;
      background: #ffffff;
      color: #993556;
      transition: background 0.25s, color 0.25s;
    }

    .btn-split-enquiry .split-icon {
      padding: 9.5px 13px;
      background: #FBEAF0;
      color: #D4537E;
      display: flex;
      align-items: center;
      font-size: 16px;
      transition: background 0.25s, color 0.25s;
    }

    .btn-split-enquiry:hover .split-main {
      background: #FBEAF0;
      color: #993556;
    }

    .btn-split-enquiry:hover .split-icon {
      background: #ffffff;
      color: #993556;
      padding-left: 18px;
    }
  </style>
@endpush

@section('content')

  {{-- HERO --}}
  <section class="hero-section"
    style="background: url('{{ asset('images/blue-back-ground.webp') }}') center center / cover no-repeat;">
    <img src="{{ asset('images/logo-removed-back.png') }}" alt="Ayngaran Crackers"
      style="max-width: 200px; margin-bottom: 20px;">
    <p class="section-subtitle" style="color: #fff; letter-spacing: 4px; text-shadow: 2px 2px 3px gray">Let us Celebrate
      your Diwali with</p>
    <h1>Ayngaran Crackers</h1>
    <p class="mt-3" style="font-weight: 300; text-shadow: 2px 2px 3px gray">🛒 200+ CRACKERS VARIETIES</p>
    <a href="{{ url('quick-enquiry') }}" class="btn-split-enquiry mt-2">
      <span class="split-main">Quick Enquiry</span>
      <span class="split-icon">&#8594;</span>
    </a>
  </section>

  {{-- COUNTDOWN --}}
  <div class="countdown-bar">
    <div class="countdown-item">
      <span id="days">00</span>
      <span class="countdown-label">Days</span>
    </div>
    <div class="countdown-colon">:</div>
    <div class="countdown-item">
      <span id="hours">00</span>
      <span class="countdown-label">Hours</span>
    </div>
    <div class="countdown-colon">:</div>
    <div class="countdown-item">
      <span id="minutes">00</span>
      <span class="countdown-label">Minutes</span>
    </div>
    <div class="countdown-colon">:</div>
    <div class="countdown-item">
      <span id="seconds">00</span>
      <span class="countdown-label">Second</span>
    </div>
  </div>

  {{-- ABOUT US --}}
  <section class="about-section" id="about">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0">
          <p class="section-subtitle" style="text-align: left;">ABOUT US</p>
          <h2 class="about-title">Welcome to Ayngaran Crackers</h2>
          <p class="about-text">
            Ayngaran Crackers is one of the leading crackers shop in Sivakasi, Tamil Nadu. We provide the best crackers
            online in India at unbelievable prices.<br><br>
            Crackers are synonymous with celebrations. Establishing Ayngaran Crackers as a platform for fireworks gives
            customers an unprecedented access to pick and choose the products of their choice, review the end products
            received and rate the supplier directly.
          </p>
          <h4 class="mb-4" style="font-weight: 600;">Benefits of Ayngaran Crackers</h4>
          <ul class="about-list">
            <li><i class="far fa-check-circle"></i> Higher brand visibility</li>
            <li><i class="far fa-check-circle"></i> Cross country logistics</li>
            <li><i class="far fa-check-circle"></i> Own store with own dashboard</li>
            <li><i class="far fa-check-circle"></i> 100% Customer Satisfaction</li>
          </ul>
          <a href="{{ url('quick-enquiry') }}" class="btn btn-secondary mt-3"
            style="background: var(--secondary); border: none; padding: 10px 30px; border-radius: 5px;">Quick Enquiry</a>
        </div>
        <div class="col-lg-6">
          <div class="about-img-wrapper">
            {{-- Placeholder for the circular fireworks image --}}
            <img src="{{ asset('images/logo.jpeg') }}" alt="About Ayngaran Crackers" class="about-img">
          </div>
          <div class="text-center mt-4">
            <h5 style="font-weight: 700; color: #444; line-height: 1.4;">
              Licenced by <br>
              <span style="color: #e81c62; font-size: 1.3rem;">Aarthi Traders</span>
            </h5>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- EXCLUSIVE CATEGORIES --}}
  <section class="categories-section" id="categories">
    <div class="container">
      <p class="section-subtitle">PRODUCTS</p>
      <h2 class="section-title">Our Exclusive Categories</h2>

      <div class="row g-4 justify-content-center mt-4">
        @php
          $catIcons = [
            'all' => asset('images/categories/all.png'),
            'One Sound Crackers' => asset('images/categories/one-sound-crackers.webp'),
            'Flower Pots' => asset('images/categories/flower-pots.jpg'),
            'Ground Chakkars' => asset('images/categories/ground-chakker.jpg'),
            'Bijili Crackers' => asset('images/categories/Bijili Crackers.png'),
            'Rockets' => asset('images/categories/rockets.jpg'),
            'Bombs' => asset('images/categories/bombs.webp'),
            'Peacock Series' => asset('images/categories/Peacock Series.jpg'),
            'Festival Special Series' => asset('images/categories/Festival Special Series.jpg'),
            'Fancy Fountain and Multicolor Shower' => asset('images/categories/Fancy Fountain and Multicolor Shower.avif'),
            'Kids Special Fancy Series' => asset('images/categories/kids-special.jpg'),
            'Fancy Sky Shots' => asset('images/categories/Fancy Sky Shots.jpg'),
            'Sparklers Varieties' => asset('images/categories/Sparklers Varieties.avif'),
          ];

          $displayCategories = ['One Sound Crackers', 'Flower Pots', 'Ground Chakkars', 'Bijili Crackers', 'Rockets', 'Bombs', 'Peacock Series', 'Festival Special Series', 'Fancy Fountain and Multicolor Shower', 'Kids Special Fancy Series', 'Fancy Sky Shots', 'Sparklers Varieties'];
        @endphp

        @foreach($displayCategories as $catName)
          <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="{{ url('quick-enquiry') }}" class="text-decoration-none">
              <div class="cat-box">
                <div class="cat-tag">{{ $catName }}</div>
                <div class="cat-img-box">
                  <img src="{{ $catIcons[$catName] ?? asset('images/categories/default.jpg') }}" alt="{{ $catName }}">
                </div>
              </div>
            </a>
          </div>
        @endforeach
      </div>

    </div>
  </section>

@endsection

@push('scripts')
  <script>
    // Simple Countdown Timer Script (Targeting Next Diwali approx Oct/Nov)
    const countDownDate = new Date("Oct 31, 2026 00:00:00").getTime();

    const x = setInterval(function () {
      const now = new Date().getTime();
      const distance = countDownDate - now;

      if (distance < 0) {
        clearInterval(x);
        return;
      }

      document.getElementById("days").innerHTML = Math.floor(distance / (1000 * 60 * 60 * 24)).toString().padStart(2, '0');
      document.getElementById("hours").innerHTML = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)).toString().padStart(2, '0');
      document.getElementById("minutes").innerHTML = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60)).toString().padStart(2, '0');
      document.getElementById("seconds").innerHTML = Math.floor((distance % (1000 * 60)) / 1000).toString().padStart(2, '0');
    }, 1000);
  </script>
@endpush
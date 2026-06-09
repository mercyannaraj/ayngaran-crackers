<!DOCTYPE html>
<html lang="ta">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mercy Crackers')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #e83e8c;
            /* Pink/Red from reference */
            --secondary: #007bff;
            /* Blue from reference */
            --dark: #212529;
            --light: #f8f9fa;
        }

        html, body {
            overflow-x: hidden;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff;
            color: #555;
        }

        /* TOP MARQUEE */
        .top-marquee {
            background: var(--secondary);
            color: white;
            padding: 5px 0;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .top-marquee marquee {
            display: flex;
            align-items: center;
        }

        /* NAVBAR */
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 12px 0;
            transition: all 0.3s;
        }

        .navbar-brand {
            color: var(--dark) !important;
            font-size: clamp(1rem, 3vw, 1.5rem);
            font-weight: 700;
        }

        .nav-link {
            color: var(--dark) !important;
            font-weight: 500;
            margin: 5px 0;
            font-size: clamp(0.85rem, 1.5vw, 1rem);
            transition: color 0.3s;
        }

        @media (min-width: 992px) {
            .nav-link {
                margin: 0 10px;
            }
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary) !important;
        }

        .btn-primary-custom {
            background: var(--primary);
            color: white;
            font-weight: 600;
            border: none;
            border-radius: 30px;
            padding: 8px 20px;
            font-size: clamp(0.8rem, 1.2vw, 1rem);
            transition: all 0.3s;
        }

        .btn-primary-custom:hover {
            background: #d63384;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(232, 62, 140, 0.3);
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 10px 0;
            }
            .btn-primary-custom {
                margin-top: 10px;
                margin-left: 0 !important;
            }
        }

        /* HERO */
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.6)), url('{{ asset('images/front background.jpg') }}') center/cover no-repeat;
            min-height: 70vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 40px 20px;
            position: relative;
        }

        .hero-section h1 {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            margin-bottom: 15px;
        }

        .hero-section p {
            font-size: clamp(0.95rem, 2vw, 1.2rem);
            margin-bottom: 20px;
        }

        .hero-section img {
            max-width: 150px !important;
            width: 100% !important;
        }

        @media (max-width: 768px) {
            .hero-section {
                min-height: 60vh;
                padding: 30px 15px;
            }
        }

        @media (max-width: 480px) {
            .hero-section {
                min-height: 50vh;
                padding: 20px 10px;
            }
        }

        /* COUNTDOWN */
        .countdown-bar {
            background: var(--primary);
            color: white;
            padding: clamp(15px, 3vw, 20px) 15px;
            text-align: center;
            font-weight: 700;
            position: relative;
            margin-top: -30px;
            z-index: 10;
            width: 90%;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            display: flex;
            justify-content: center;
            gap: clamp(10px, 3vw, 30px);
            flex-wrap: wrap;
        }

        .countdown-item {
            display: flex;
            flex-direction: column;
            font-size: clamp(1.5rem, 4vw, 2.5rem);
            line-height: 1;
            min-width: 60px;
        }

        .countdown-label {
            font-size: clamp(0.7rem, 2vw, 0.9rem);
            font-weight: 500;
            text-transform: uppercase;
            margin-top: 5px;
        }

        .countdown-colon {
            font-size: clamp(1.2rem, 3vw, 2.5rem);
            margin-top: -5px;
            display: none;
        }

        @media (min-width: 481px) {
            .countdown-colon {
                display: block;
            }
        }

        @media (max-width: 480px) {
            .countdown-bar {
                gap: 5px;
                padding: 12px 10px;
                margin-top: -20px;
            }
            .countdown-colon {
                display: none;
            }
            .countdown-item {
                min-width: 50px;
            }
        }

        /* SECTION TITLES */
        .section-subtitle {
            font-size: clamp(0.7rem, 1.5vw, 0.9rem);
            font-weight: 600;
            color: var(--primary);
            text-transform: uppercase;
            text-align: center;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }

        .section-title {
            font-size: clamp(1.5rem, 4vw, 2.2rem);
            font-weight: 700;
            color: var(--dark);
            text-align: center;
            margin-bottom: 30px;
        }

        /* FOOTER */
        footer {
            background: var(--dark);
            color: #ccc;
            text-align: center;
            padding: clamp(30px, 5vw, 40px) 15px 20px;
            margin-top: 50px;
        }

        footer h5 {
            font-size: clamp(13px, 2vw, 16px) !important;
        }

        footer h6 {
            font-size: clamp(12px, 1.8vw, 13px) !important;
        }

        footer p {
            font-size: clamp(11px, 1.5vw, 12px) !important;
        }

        footer a {
            font-size: clamp(11px, 1.5vw, 12px) !important;
        }

        @media (max-width: 768px) {
            footer {
                padding: 25px 15px 15px;
            }
        }

        /* FLOATING BUTTONS */
        .float-wa {
            position: fixed;
            bottom: 30px;
            left: 20px;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #25D366;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            text-decoration: none;
            z-index: 999;
        }

        .float-wa::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: rgba(37, 211, 102, 0.4);
            animation: wa-pulse 2s infinite;
            z-index: -1;
        }

        .float-wa:hover {
            transform: scale(1.1);
        }

        .float-order {
            position: fixed;
            bottom: 100px;
            left: -5px;
            z-index: 999;
            transition: all 0.3s;
        }

        .float-order:hover {
            transform: translateX(5px);
        }

        .float-order img {
            width: 80px;
            border-radius: 0 10px 10px 0;
            box-shadow: 2px 4px 10px rgba(0, 0, 0, 0.2);
        }

        @keyframes wa-pulse {
            0%   { transform: scale(1); opacity: 1; }
            100% { transform: scale(1.8); opacity: 0; }
        }

        @media (max-width: 480px) {
            .float-wa {
                width: 48px;
                height: 48px;
                font-size: 20px;
                bottom: 20px;
                left: 15px;
            }
            
            .float-order {
                bottom: 85px;
            }
            
            .float-order img {
                width: 70px;
            }
        }

        @keyframes pulse {
            0%   { box-shadow: 0 0 0 0 rgba(255, 78, 80, 0.5); }
            70%  { box-shadow: 0 0 0 12px rgba(255, 78, 80, 0); }
            100% { box-shadow: 0 0 0 0 rgba(255, 78, 80, 0); }
        }
    </style>
    @stack('styles')
</head>

<body>

    {{-- TOP MARQUEE --}}
    <div class="top-marquee">
        <marquee behavior="scroll" direction="left" scrollamount="6">
            🎉 Diwali Booking Started...! | 80% Discount offer 🎉 &nbsp; | &nbsp; 🚚 Minimum order for Tamil Nadu
            Rs.3,000/- | Other states Rs.5,000/- 🚚 &nbsp; | &nbsp; 🎉 Diwali Booking Started...! | 80% Discount offer
            🎉
        </marquee>
    </div>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('images/mercy-crackers-logo.png') }}" alt="Logo" class="rounded-circle me-2"
                    style="width: 50px; height: 50px; object-fit: cover;">
                <span style="color: var(--dark);">Mercy</span> <span
                    style="color: var(--primary); margin-left: 5px;">Crackers</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav mx-auto gap-3">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#categories">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('quick-enquiry') }}">Quick Enquiry</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('safety-tips') }}">Safety Tips</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('enquiry') }}">Contact</a></li>
                </ul>
                <a href="{{ route('enquiry') }}" class="btn btn-primary-custom ms-3">
                    Check Enquiry
                    @php $cartCount = collect(session('cart', []))->sum('qty') @endphp
                    @if($cartCount > 0)
                        <span class="badge bg-light text-dark ms-1 rounded-pill">{{ $cartCount }}</span>
                    @endif
                </a>
            </div>
        </div>
    </nav>

    {{-- FLASH MESSAGES --}}
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    @yield('content')

    {{-- FLOATING BUTTONS --}}
    <a href="https://wa.me/919600465085" class="float-wa" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>
    <a href="{{ url('quick-enquiry') }}" class="float-order">
        <div style="background: linear-gradient(135deg, #ff4e50, #f9d423); color: #fff; padding: 12px 20px; border-radius: 0 20px 20px 0; font-weight: 700; font-size: 0.85rem; box-shadow: 0 0 0 0 rgba(255,78,80,0.5); animation: pulse 2s infinite; display: inline-flex; align-items: center; gap: 8px;">
            ORDER NOW <i class="fas fa-shopping-cart"></i>
        </div>
    </a>

    <footer style="background:#0f172a; padding:2.5rem 2rem 1rem; position:relative; overflow:hidden;">
  <canvas id="footer-canvas" style="position:absolute;top:0;left:0;width:100%;height:100%;pointer-events:none;z-index:0;"></canvas>

  <div style="position:relative;z-index:1;">
    <div class="row g-4 mb-4">

      {{-- Brand --}}
      <div class="col-lg-4">
        <h5 style="color:#fff; font-size:16px; font-weight:600;">🎆 Mercy Crackers</h5>
        <p style="color:rgba(255,255,255,0.6); font-size:12px; line-height:1.7; margin-top:8px;">
          One of the leading crackers shop in Sivakasi, Tamil Nadu. We provide the best crackers online in India at unbelievable prices.
        </p>
        <div class="d-flex gap-2 mt-3">
          <a href="https://wa.me/919600465085" target="_blank" style="width:32px;height:32px;border-radius:8px;background:rgba(255,255,255,0.08);color:rgba(255,255,255,0.7);display:flex;align-items:center;justify-content:center;font-size:14px;text-decoration:none;">
            <i class="fab fa-whatsapp"></i>
          </a>
          <a href="#" style="width:32px;height:32px;border-radius:8px;background:rgba(255,255,255,0.08);color:rgba(255,255,255,0.7);display:flex;align-items:center;justify-content:center;font-size:14px;text-decoration:none;">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="#" style="width:32px;height:32px;border-radius:8px;background:rgba(255,255,255,0.08);color:rgba(255,255,255,0.7);display:flex;align-items:center;justify-content:center;font-size:14px;text-decoration:none;">
            <i class="fab fa-facebook"></i>
          </a>
        </div>
      </div>

      {{-- Quick Links --}}
      <div class="col-lg-2 col-6">
        <h6 style="color:#fff;font-size:13px;font-weight:600;margin-bottom:12px;padding-bottom:8px;border-bottom:2px solid #38bdf8;display:inline-block;">Quick Links</h6>
        <div class="d-flex flex-column gap-2">
          <a href="{{ url('/') }}"              style="color:rgba(255,255,255,0.6);font-size:12px;text-decoration:none;">Home</a>
          <a href="{{ url('/#about') }}"        style="color:rgba(255,255,255,0.6);font-size:12px;text-decoration:none;">About Us</a>
          <a href="{{ url('/#categories') }}"   style="color:rgba(255,255,255,0.6);font-size:12px;text-decoration:none;">Products</a>
          <a href="{{ url('quick-enquiry') }}"  style="color:rgba(255,255,255,0.6);font-size:12px;text-decoration:none;">Quick Enquiry</a>
          <a href="{{ route('safety-tips') }}"  style="color:rgba(255,255,255,0.6);font-size:12px;text-decoration:none;">Safety Tips</a>
          <a href="{{ url('contact') }}"        style="color:rgba(255,255,255,0.6);font-size:12px;text-decoration:none;">Contact</a>
        </div>
      </div>

      {{-- Categories --}}
      <div class="col-lg-2 col-6">
        <h6 style="color:#fff;font-size:13px;font-weight:600;margin-bottom:12px;padding-bottom:8px;border-bottom:2px solid #38bdf8;display:inline-block;">Categories</h6>
        <div class="d-flex flex-column gap-2">
          <a href="{{ url('quick-enquiry') }}" style="color:rgba(255,255,255,0.6);font-size:12px;text-decoration:none;">Aerial Shots</a>
          <a href="{{ url('quick-enquiry') }}" style="color:rgba(255,255,255,0.6);font-size:12px;text-decoration:none;">Rockets</a>
          <a href="{{ url('quick-enquiry') }}" style="color:rgba(255,255,255,0.6);font-size:12px;text-decoration:none;">Flower Pots</a>
          <a href="{{ url('quick-enquiry') }}" style="color:rgba(255,255,255,0.6);font-size:12px;text-decoration:none;">Ground Chakkars</a>
          <a href="{{ url('quick-enquiry') }}" style="color:rgba(255,255,255,0.6);font-size:12px;text-decoration:none;">Childrens Special</a>
        </div>
      </div>

      {{-- Contact --}}
      <div class="col-lg-4">
        <h6 style="color:#fff;font-size:13px;font-weight:600;margin-bottom:12px;padding-bottom:8px;border-bottom:2px solid #38bdf8;display:inline-block;">Contact Us</h6>
        <div class="d-flex flex-column gap-2">
          <p style="color:rgba(255,255,255,0.6);font-size:12px;margin:0;display:flex;gap:8px;align-items:flex-start;">
            <i class="fas fa-phone" style="color:#38bdf8;margin-top:2px;"></i> +91 96004 65085
          </p>
          <p style="color:rgba(255,255,255,0.6);font-size:12px;margin:0;display:flex;gap:8px;align-items:flex-start;">
            <i class="fas fa-phone" style="color:#38bdf8;margin-top:2px;"></i> +91 93676 41972
          </p>
          <p style="color:rgba(255,255,255,0.6);font-size:12px;margin:0;display:flex;gap:8px;align-items:flex-start;">
            <i class="fas fa-envelope" style="color:#38bdf8;margin-top:2px;"></i> mercycrackers@gmail.com
          </p>
          <p style="color:rgba(255,255,255,0.6);font-size:12px;margin:0;display:flex;gap:8px;align-items:flex-start;">
            <i class="fas fa-map-marker-alt" style="color:#38bdf8;margin-top:2px;"></i> 2/192, Kovilpatti to Pasuvandhnai Main Road, Sivanthipatti
          </p>
        </div>
      </div>

    </div>

    {{-- Bottom Bar --}}
    <div style="border-top:0.5px solid rgba(255,255,255,0.1);padding-top:1rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
      <p style="color:rgba(255,255,255,0.4);font-size:11px;margin:0;">
        © {{ date('Y') }} <span style="color:#38bdf8;">Mercy Crackers</span>. All Rights Reserved.
      </p>
      <p style="color:rgba(255,255,255,0.4);font-size:11px;margin:0;">
        🎆 Let us celebrate your Diwali with joy and safety!
      </p>
    </div>
  </div>
</footer>

@push('scripts')
<script>
const fc = document.createElement('canvas');
fc.id = 'footer-canvas';
fc.style.cssText = 'position:absolute;top:0;left:0;width:100%;height:100%;pointer-events:none;z-index:0;';
document.querySelector('footer').appendChild(fc);

const fctx = fc.getContext('2d');
fc.width = fc.offsetWidth;
fc.height = fc.offsetHeight;
const FW = fc.width, FH = fc.height;
const colors = ['#38bdf8','#fbbf24','#f472b6','#34d399','#a78bfa','#fb923c','#fff'];

class Sparkle {
  constructor(x,y,color){
    this.x=x; this.y=y;
    const a=Math.random()*Math.PI*2, s=Math.random()*4+0.5;
    this.vx=Math.cos(a)*s; this.vy=Math.sin(a)*s;
    this.alpha=1; this.color=color;
    this.size=Math.random()*2.5+0.8;
    this.gravity=0.04; this.fade=Math.random()*0.018+0.008;
    this.twinkle=Math.random()*0.3;
    this.type=Math.random()>0.5?'star':'dot';
  }
  update(){
    this.x+=this.vx; this.y+=this.vy;
    this.vy+=this.gravity; this.vx*=0.99;
    this.alpha-=this.fade; this.twinkle+=0.2;
  }
  drawStar(cx,cy,r){
    const sp=4,inner=r*0.4;
    fctx.beginPath();
    for(let i=0;i<sp*2;i++){
      const rad=i%2===0?r:inner;
      const angle=(i*Math.PI)/sp-Math.PI/2;
      i===0?fctx.moveTo(cx+Math.cos(angle)*rad,cy+Math.sin(angle)*rad):fctx.lineTo(cx+Math.cos(angle)*rad,cy+Math.sin(angle)*rad);
    }
    fctx.closePath(); fctx.fill();
  }
  draw(){
    const fl=0.7+Math.abs(Math.sin(this.twinkle))*0.3;
    fctx.save();
    fctx.globalAlpha=Math.max(0,this.alpha*fl);
    fctx.fillStyle=this.color;
    fctx.shadowColor=this.color; fctx.shadowBlur=6;
    if(this.type==='star') this.drawStar(this.x,this.y,this.size*1.5);
    else{ fctx.beginPath(); fctx.arc(this.x,this.y,this.size,0,Math.PI*2); fctx.fill(); }
    fctx.restore();
  }
}

class GlitterTrail {
  constructor(x,y,color){
    this.x=x; this.y=y;
    this.alpha=Math.random()*0.8+0.2;
    this.size=Math.random()*1.5+0.5;
    this.color=color; this.fade=0.06;
  }
  update(){ this.alpha-=this.fade; }
  draw(){
    fctx.save();
    fctx.globalAlpha=Math.max(0,this.alpha);
    fctx.fillStyle=this.color;
    fctx.shadowColor=this.color; fctx.shadowBlur=5;
    fctx.beginPath(); fctx.arc(this.x,this.y,this.size,0,Math.PI*2);
    fctx.fill(); fctx.restore();
  }
}

class Rocket {
  constructor(delay){ this.reset(delay); }
  reset(delay){
    this.x=Math.random()*FW*0.8+FW*0.1;
    this.y=FH;
    this.vy=-(Math.random()*4+8);
    this.vx=(Math.random()-0.5)*1.2;
    this.targetY=Math.random()*FH*0.6+FH*0.05;
    this.color=colors[Math.floor(Math.random()*colors.length)];
    this.trail=[]; this.glitters=[];
    this.exploded=false; this.sparkles=[];
    this.delay=delay!==undefined?delay:Math.random()*60;
  }
  update(){
    if(this.delay>0){this.delay--;return;}
    this.glitters.forEach(g=>g.update());
    this.glitters=this.glitters.filter(g=>g.alpha>0);
    if(!this.exploded){
      if(Math.random()>0.3) this.glitters.push(new GlitterTrail(this.x+(Math.random()-0.5)*3,this.y,this.color));
      this.trail.push({x:this.x,y:this.y});
      if(this.trail.length>20) this.trail.shift();
      this.x+=this.vx; this.y+=this.vy; this.vy+=0.13;
      if(this.y<=this.targetY&&this.vy<0){
        this.exploded=true;
        const bx=this.x,by=this.y;
        const count=Math.floor(Math.random()*80)+120;
        for(let i=0;i<count;i++)
          this.sparkles.push(new Sparkle(bx,by,colors[Math.floor(Math.random()*colors.length)]));
      }
    } else {
      this.sparkles.forEach(p=>p.update());
      this.sparkles=this.sparkles.filter(p=>p.alpha>0);
      if(this.sparkles.length===0&&this.glitters.length===0) this.reset();
    }
  }
  draw(){
    if(this.delay>0) return;
    this.glitters.forEach(g=>g.draw());
    if(!this.exploded){
      const len=this.trail.length;
      for(let i=1;i<len;i++){
        fctx.save();
        fctx.globalAlpha=(i/len)*0.6;
        fctx.strokeStyle=this.color; fctx.lineWidth=1.5;
        fctx.shadowColor=this.color; fctx.shadowBlur=5;
        fctx.beginPath();
        fctx.moveTo(this.trail[i-1].x,this.trail[i-1].y);
        fctx.lineTo(this.trail[i].x,this.trail[i].y);
        fctx.stroke(); fctx.restore();
      }
      fctx.save(); fctx.fillStyle='#fff';
      fctx.shadowColor='#fff'; fctx.shadowBlur=12;
      fctx.beginPath(); fctx.arc(this.x,this.y,2,0,Math.PI*2);
      fctx.fill(); fctx.restore();
    } else {
      this.sparkles.forEach(p=>p.draw());
    }
  }
}

const rockets=Array.from({length:8},(_,i)=>new Rocket(i*30));
function loop(){
  fctx.clearRect(0,0,FW,FH);
  rockets.forEach(r=>{r.update();r.draw();});
  requestAnimationFrame(loop);
}
loop();
</script>
@endpush

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
@extends('layouts.app')
@section('title', 'Safety Tips - Ayngaran Crackers')

@push('styles')
<style>
  .safety-header {
    background: var(--secondary);
    color: white;
    padding: clamp(30px, 5vw, 40px) 15px;
    text-align: center;
    margin-bottom: clamp(30px, 5vw, 40px);
    height: auto !important;
    min-height: 200px;
    background-size: cover !important;
    background-position: center !important;
    background-attachment: scroll !important;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  
  .safety-header h1 {
    font-weight: 700;
    margin: 0;
    text-shadow: 2px 2px 4px gray;
    font-size: clamp(1.8rem, 5vw, 2.5rem);
  }

  .safety-header p {
    font-size: clamp(0.9rem, 2vw, 1rem) !important;
  }

  .safety-content {
    max-width: 900px;
    margin: 0 auto;
    padding: clamp(15px, 3vw, 20px);
  }

  .safety-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    padding: clamp(20px, 4vw, 30px);
    margin-bottom: clamp(20px, 3vw, 30px);
    border-left: 5px solid #25d366;
  }

  .safety-card.danger {
    border-left-color: #e81c62;
  }

  .safety-card h4 {
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: clamp(1rem, 2vw, 1.2rem);
  }

  .safety-list {
    list-style: none;
    padding: 0;
  }

  .safety-list li {
    margin-bottom: clamp(8px, 1.5vw, 10px);
    padding-left: 25px;
    position: relative;
    color: #555;
    line-height: 1.6;
    font-size: clamp(0.9rem, 1.5vw, 1rem);
  }

  .safety-list li::before {
    content: "✅";
    position: absolute;
    left: 0;
    top: 2px;
  }

  .safety-list.danger-list li::before {
    content: "❌";
  }

  @media (max-width: 768px) {
    .safety-header {
      min-height: 180px;
    }

    .safety-card {
      padding: 20px;
      margin-bottom: 20px;
    }
  }

  @media (max-width: 480px) {
    .safety-header {
      min-height: 150px;
      padding: 20px 10px;
    }

    .safety-content {
      padding: 10px;
    }

    .safety-card {
      padding: 15px;
      margin-bottom: 15px;
      border-radius: 8px;
    }

    .safety-card h4 {
      font-size: 1rem;
      margin-bottom: 12px;
    }

    .safety-list li {
      font-size: 0.9rem;
      margin-bottom: 8px;
      padding-left: 22px;
    }
  }
</style>
@endpush

@section('content')
<div class="safety-header" style="background-image: url('{{ asset('images/safety-tips-background.png') }}'); background-size: cover; background-position: center; height: 300px;">
    <div class="container text-center pt-5">
      <h1>Safety Tips</h1>
      <p class="mt-2 mb-0" style="color: white; text-shadow: 1px 1px 2px black;">Ensure a Safe & Happy Diwali Celebration!</p>
    </div>
</div>

<div class="container safety-content mb-5">
    <div class="safety-card">
        <h4><i class="fas fa-check-circle text-success" style="color:#25d366;"></i> Do's (What to do)</h4>
        <ul class="safety-list">
            <li>Always buy fireworks from licensed and reliable sellers like Ayngaran Crackers.</li>
            <li>Store fireworks in a cool, dry place away from children.</li>
            <li>Always keep water or a fire extinguisher nearby when lighting crackers.</li>
            <li>Light crackers in an open space, far from houses, dry leaves, or flammable materials.</li>
            <li>Wear well-fitting cotton clothes to prevent accidental fire hazards.</li>
            <li>Maintain a safe distance while lighting a firework and step back immediately after lighting.</li>
            <li>Supervise children closely while they are playing with sparklers or any fireworks.</li>
            <li>Wash hands thoroughly after handling fireworks.</li>
        </ul>
    </div>

    <div class="safety-card danger">
        <h4><i class="fas fa-times-circle text-danger" style="color:#e81c62;"></i> Don'ts (What NOT to do)</h4>
        <ul class="safety-list danger-list">
            <li>Never attempt to re-light a dud or failed firework. Wait 15 minutes, then soak it in water.</li>
            <li>Do not carry fireworks in your pockets, as friction could cause them to ignite.</li>
            <li>Never light crackers inside a house, garage, or any closed area.</li>
            <li>Do not wear loose, flowing clothes, synthetic clothes, or silk when lighting crackers.</li>
            <li>Never light a cracker while holding it in your hands.</li>
            <li>Avoid throwing lit fireworks at people, animals, or vehicles.</li>
            <li>Do not cover crackers with tin cans or glass bottles.</li>
        </ul>
    </div>
</div>
@endsection

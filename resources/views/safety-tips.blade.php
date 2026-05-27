@extends('layouts.app')
@section('title', 'Safety Tips - Ayngaran Crackers')

@push('styles')
<style>
  .safety-header {
    background: var(--secondary);
    color: white;
    padding: 40px 0;
    text-align: center;
    margin-bottom: 40px;
  }
  .safety-header h1 {
    font-weight: 700;
    margin: 0;
    margin-top: 50px;
    text-shadow: 2px 2px 4px gray;
  }
  .safety-content {
    max-width: 900px;
    margin: 0 auto;
    padding: 20px;
  }
  .safety-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    padding: 30px;
    margin-bottom: 30px;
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
  }
  .safety-list {
    list-style: none;
    padding: 0;
  }
  .safety-list li {
    margin-bottom: 10px;
    padding-left: 25px;
    position: relative;
    color: #555;
    line-height: 1.6;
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

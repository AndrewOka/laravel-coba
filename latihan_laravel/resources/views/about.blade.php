@extends('app')

@section('title', 'Tentang Kopi Senja')

@section('content')
<div class="container my-5 py-5">
    <div class="row align-items-center justify-content-between">
        <div class="col-lg-5 mb-4 mb-lg-0">
            <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=500&auto=format&fit=crop" class="img-fluid rounded shadow-sm" alt="Coffee Shop">
        </div>
        <div class="col-lg-6">
            <span class="text-uppercase fw-bold tracking-wider" style="color: #553c2a; letter-spacing: 2px;">Cerita Kami</span>
            <h2 class="display-5 fw-bold text-dark my-3" style="font-family: 'Playfair Display', serif;">Dari Petani Lokal, Langsung ke Cangkir Anda</h2>
            <p class="text-muted mb-4" style="line-height: 1.8;">Berdiri sejak tahun 2022, Kopi Senja lahir dari kecintaan kami terhadap kopi Indonesia. Kami percaya bahwa secangkir kopi berkualitas tinggi mampu menyatukan ide, hobi, dan kehangatan obrolan di dalam satu meja.</p>
        </div>
    </div>
</div>
@endsection
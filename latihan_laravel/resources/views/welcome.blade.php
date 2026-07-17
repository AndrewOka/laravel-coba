@extends('app')

@section('title', 'Sensasi Kopi Pilihan Terbaik')

@section('content')
<div class="w-100" style="
    background: linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.55)), url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=1600&auto=format&fit=crop'); 
    background-size: cover; 
    background-position: center; 
    min-height: 480px; 
    display: flex; 
    align-items: center;
    font-family: 'Inter', sans-serif;">
    
    <div class="container">
        <div class="row">
            <div class="col-md-7 text-white text-start ps-md-5">
                
                <h1 class="serif-title mb-4" style="font-size: 3.2rem; font-weight: 600; line-height: 1.2; letter-spacing: -0.5px;">
                    Sensasi Kopi <br>Cita Rasa Nusantara
                </h1>
                
                <p class="mb-5" style="opacity: 0.85; max-width: 500px; line-height: 1.7; font-size: 1.05rem; font-weight: 400;">
                    Kopi Senja merayakan seni menyeduh kopi melalui kurasi biji pilihan nusantara dan teknik roasting yang presisi. Menghasilkan minuman kaya aroma yang lembut di lidah, memikat sejak tegukan pertama.
                </p>
                
                <div class="d-flex gap-3">
                    <a href="{{ route('about') }}" class="btn btn-light text-dark fw-bold px-4 py-2.5 rounded-1" style="font-size: 0.95rem;">Pelajari Selengkapnya</a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-light fw-bold px-4 py-2.5 rounded-1" style="font-size: 0.95rem;">Hubungi Kami</a>
                </div>
                
            </div>
        </div>
    </div>
</div>
@endsection
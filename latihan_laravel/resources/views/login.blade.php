@extends('app')

@section('title', 'Login Member')

@section('content')
<div class="container my-5 py-5 d-flex justify-content-center">
    <div class="card-custom shadow-sm" style="width: 100%; max-width: 440px; background: #ffffff; border: 1px solid #ede8e0; border-radius: 8px; padding: 40px;">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-dark" style="font-family: 'Playfair Display', serif; font-size: 2.2rem;">Masuk Member</h3>
            <p class="text-muted small">Silakan masuk menggunakan akun Kopi Senja Anda</p>
        </div>
        <form>
            <div class="mb-3">
                <label class="form-label small fw-bold">Alamat Email</label>
                <input type="email" class="form-control" placeholder="andrew@gmail.com" style="background-color: #faf8f5; border: 1px solid #dcd6cd; padding: 12px;">
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold">Password</label>
                <input type="password" class="form-control" placeholder="••••••••" style="background-color: #faf8f5; border: 1px solid #dcd6cd; padding: 12px;">
            </div>
            
            <button type="submit" class="btn w-100 py-3 fw-bold text-white" style="background-color: #553c2a; border: none; border-radius: 4px; font-size: 1.1rem; transition: background 0.2s;">
                Masuk Sekarang
            </button>
        </form>
        
        <p class="text-center small text-muted mb-0 mt-4">Belum memiliki akun member? <a href="{{ route('register') }}" class="text-decoration-none fw-bold" style="color: #553c2a;">Daftar di Sini</a></p>
    </div>
</div>
@endsection
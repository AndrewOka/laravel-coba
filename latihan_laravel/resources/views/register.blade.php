@extends('app')

@section('title', 'Daftar Member')

@section('content')
<div class="container my-5 py-5 d-flex justify-content-center">
    <div class="card-custom shadow-sm" style="width: 100%; max-width: 440px; background: #ffffff; border: 1px solid #ede8e0; border-radius: 8px; padding: 40px;">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-dark" style="font-family: 'Playfair Display', serif; font-size: 2.2rem;">Gabung Member</h3>
            <p class="text-muted small">Dapatkan diskon 20% khusus untuk pemesanan kopi pertamamu</p>
        </div>
        <form>
            <div class="mb-3">
                <label class="form-label small fw-bold">Nama Lengkap</label>
                <input type="text" class="form-control" placeholder="Nama Lengkap" style="background-color: #faf8f5; border: 1px solid #dcd6cd; padding: 12px;">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">Alamat Email</label>
                <input type="email" class="form-control" placeholder="andrew@gmail.com" style="background-color: #faf8f5; border: 1px solid #dcd6cd; padding: 12px;">
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold">Password</label>
                <input type="password" class="form-control" placeholder="••••••••" style="background-color: #faf8f5; border: 1px solid #dcd6cd; padding: 12px;">
            </div>
            
            <button type="button" class="btn w-100 py-3 fw-bold text-white" style="background-color: #553c2a; border: none; border-radius: 4px; font-size: 1.1rem; transition: background 0.2s;">
                Daftar Member
            </button>
        </form>
        
        <p class="text-center small text-muted mb-0 mt-4">Sudah memiliki akun? <a href="{{ route('login') }}" class="text-decoration-none fw-bold" style="color: #553c2a;">Login</a></p>
    </div>
</div>
@endsection
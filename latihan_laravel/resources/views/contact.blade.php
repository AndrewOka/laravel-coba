@extends('app')

@section('title', 'Hubungi Kami')

@section('content')
<div class="container my-5 py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card-custom shadow-sm">
                <h2 class="fw-bold text-dark mb-2 text-center" style="font-family: 'Playfair Display', serif; font-size: 2.5rem;">Reservasi & Kontak</h2>
                <p class="text-muted text-center mb-4">Ingin mengadakan event, meeting, atau bertanya? Hubungi kami di bawah ini.</p>
                <form>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Lengkap</label>
                        <input type="text" class="form-control" placeholder="Masukkan nama kamu">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nomor WhatsApp</label>
                        <input type="text" class="form-control" placeholder="0812xxxxxx">
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Pesan Anda</label>
                        <textarea class="form-control" rows="4" placeholder="Tuliskan detail pesan..."></textarea>
                    </div>
                    <button type="button" class="btn btn-coffee w-100 py-3 fw-bold">Kirim Sekarang</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
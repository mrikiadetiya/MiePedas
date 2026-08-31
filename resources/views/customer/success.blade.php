@extends('layouts.customer')

@section('content')
<div class="container page-content text-center">
    <div style="background: var(--bg-card); padding: 4rem 2rem; border-radius: 8px; border: 1px solid var(--border-color); max-width: 600px; margin: 0 auto;">
        <div style="font-size: 4rem; color: #4CAF50; margin-bottom: 1rem;">&#10004;</div>
        <h2 class="mb-2">Pesanan Berhasil!</h2>
        <p class="text-muted mb-4">Terima kasih telah memesan. Silakan tunjukkan nomor antrean ini atau lacak status pesanan Anda.</p>
        
        <div style="background: var(--bg-darker); border: 2px dashed var(--primary-red); padding: 2rem; border-radius: 8px; margin-bottom: 2rem;">
            <p class="text-muted mb-2">Nomor Antrean Anda:</p>
            <h1 style="color: var(--primary-red); font-size: 3rem; margin: 0;">{{ session('queue_number') }}</h1>
        </div>

        <a href="{{ route('tracking.index') }}" class="btn btn-outline mb-2" style="width: 100%;">Lacak Pesanan</a>
        <a href="{{ route('home') }}" class="btn" style="width: 100%;">Kembali ke Beranda</a>
    </div>
</div>
@endsection





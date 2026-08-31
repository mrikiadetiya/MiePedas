@extends('layouts.customer')

@section('content')
<section class="section-padding" style="margin-top: 80px;">
    <div class="container">
        <div class="promo-banner">
            <h4 class="text-primary mb-2">PROMO SPESIAL</h4>
            <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">Buy 2 <span class="text-primary">Get 1 Free!</span></h2>
            <p class="text-muted mb-4" style="max-width: 600px; margin: 0 auto 2rem;">Berlaku setiap hari Jumat. Ajak teman-temanmu dan nikmati sensasi pedas bersama tanpa bikin dompet tipis!</p>
            <a href="{{ route('menu.index') }}" class="btn">Pesan Sekarang</a>
            <span class="text-muted" style="margin-left: 1rem; font-size: 0.9rem;">*Syarat & ketentuan berlaku</span>
        </div>
        
        @if(isset($promos) && $promos->count() > 0)
        <div class="grid-3 mt-5">
            @foreach($promos as $promo)
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title text-primary">{{ $promo->title }}</h3>
                    <p class="card-desc">{{ $promo->description }}</p>
                    <div class="d-flex justify-between align-center">
                        <span class="badge">Diskon Rp {{ number_format($promo->discount_amount, 0, ',', '.') }}</span>
                        <a href="{{ route('menu.index') }}" class="btn" style="padding: 0.4rem 1rem;">Pesan</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endsection




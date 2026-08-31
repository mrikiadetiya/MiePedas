@extends('layouts.customer')

@section('content')
<section class="section-padding" style="margin-top: 80px;">
    <div class="container">
        <div class="text-center mb-5">
            <h4 class="text-primary mb-1">GALERI</h4>
            <h2>Momen <span class="text-primary">Mie Prik</span></h2>
            <p class="text-muted mt-2">Intip keseruan dan kelezatan di dapur serta kedai kami.</p>
        </div>
        
        <div class="gallery-grid">
            <div class="gallery-item item-1">
                <img src="https://images.unsplash.com/photo-1547573854-74d2a71d0826?q=80&w=1000&auto=format&fit=crop" alt="Kedai Malam">
            </div>
            <div class="gallery-item item-2">
                <img src="https://images.unsplash.com/photo-1626804475297-41607ea0ca4eb?q=80&w=1000&auto=format&fit=crop" alt="Mie Pedas">
            </div>
            <div class="gallery-item item-3">
                <img src="https://images.unsplash.com/photo-1563227812-0ea4c22e6cc8?q=80&w=1000&auto=format&fit=crop" alt="Minuman Segar">
            </div>
        </div>

        <div class="about-section mt-5" style="background-color: var(--bg-darker); padding: 3rem; border-radius: 12px;">
            <div class="about-img">
                <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1000&auto=format&fit=crop" alt="Proses Memasak Mie Prik">
            </div>
            <div class="about-content">
                <h4 class="text-primary mb-1">TENTANG KAMI</h4>
                <h2 class="mb-3">Cerita di Balik <span class="text-primary">Mie Prik</span></h2>
                <p class="text-muted mb-3">Berawal dari sebuah kedai kecil, Mie Prik hadir untuk menjawab tantangan para pecinta pedas yang tidak pernah puas dengan rasa yang biasa saja.</p>
                <p class="text-muted mb-4">Kami meracik bumbu dari rempah-rempah pilihan Nusantara, dipadukan dengan teknik memasak modern yang mengunci cita rasa di setiap helaian mie. Setiap porsi yang kami sajikan bukan sekadar makanan, tapi sebuah pengalaman.</p>
                
                <div class="stats">
                    <div class="stat-item">
                        <h4>15k+</h4>
                        <p>Pelanggan Setia</p>
                    </div>
                    <div class="stat-item">
                        <h4>100+</h4>
                        <p>Review Bintang 5</p>
                    </div>
                    <div class="stat-item">
                        <h4>10</h4>
                        <p>Varian Rasa</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection




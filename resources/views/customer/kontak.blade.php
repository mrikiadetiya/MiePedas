@extends('layouts.customer')

@section('content')

{{-- ── HERO KONTAK ── --}}
<section class="hero" style="min-height: 60vh; background: linear-gradient(to bottom, rgba(0,0,0,0.6) 0%, rgba(10,10,10,0.9) 100%), url('https://images.unsplash.com/photo-1596524430615-b46475ddff6e?q=80&w=1920&auto=format&fit=crop') center/cover no-repeat; display: flex; align-items: center; justify-content: center; text-align: center; position: relative;">
    <div class="container" style="position: relative; z-index: 1;">
        <span class="hero-eyebrow" style="color: var(--primary); letter-spacing: 4px; font-weight: 700; text-transform: uppercase; font-size: 0.9rem; margin-bottom: 1rem; display: inline-block;">Layanan Pelanggan</span>
        <h1 style="font-size: clamp(2.5rem, 6vw, 4rem); font-weight: 900; line-height: 1.1; margin-bottom: 1rem; letter-spacing: -1px; text-shadow: 0 4px 20px rgba(0,0,0,0.5);">Hubungi <span class="text-primary">Kami</span></h1>
        <p style="font-size: 1.1rem; color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 auto; line-height: 1.8;">Punya pertanyaan, kritik, saran, atau ingin memesan untuk acara besar? Jangan ragu untuk menghubungi tim kami!</p>
    </div>
    <div style="position: absolute; bottom: 0; left: 0; right: 0; height: 100px; background: linear-gradient(to top, var(--bg-dark), transparent);"></div>
</section>

<section class="section-padding" style="padding-top: 2rem;">
    <div class="container">
        
        <div class="contact-grid" style="display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 3rem; align-items: stretch;">
            
            {{-- Informasi Kontak --}}
            <div class="contact-info" style="background: rgba(20, 20, 20, 0.6); backdrop-filter: blur(16px); padding: 3rem; border-radius: 30px; border: 1px solid rgba(255,255,255,0.05); box-shadow: 0 20px 50px rgba(0,0,0,0.5); position: relative; overflow: hidden; display: flex; flex-direction: column; justify-content: center;">
                
                <div style="position: absolute; top: -100px; right: -100px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(255,193,7,0.05) 0%, transparent 70%);"></div>

                <h3 style="font-size: 2rem; font-weight: 800; margin-bottom: 2.5rem; color: var(--text-light);">Info <span class="text-primary">Kontak</span></h3>

                <div class="contact-card" style="display: flex; gap: 1.5rem; margin-bottom: 2rem; align-items: flex-start; transition: transform 0.3s; cursor: default;">
                    <div class="contact-icon" style="width: 50px; height: 50px; background: linear-gradient(135deg, rgba(255,193,7,0.2) 0%, rgba(255,193,7,0.05) 100%); border: 1px solid rgba(255,193,7,0.2); border-radius: 14px; display: flex; justify-content: center; align-items: center; font-size: 1.4rem; flex-shrink: 0; color: var(--primary); transition: all 0.3s;">📍</div>
                    <div>
                        <h5 class="mb-1" style="font-size: 0.9rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--text-muted);">Alamat</h5>
                        <p style="font-size: 1.05rem; font-weight: 500; color: var(--text-light); line-height: 1.5;">Politeknik Negeri Tanah Laut, Pelaihari, Kalimantan Selatan</p>
                    </div>
                </div>
                
                <div class="contact-card" style="display: flex; gap: 1.5rem; margin-bottom: 2rem; align-items: flex-start; transition: transform 0.3s; cursor: default;">
                    <div class="contact-icon" style="width: 50px; height: 50px; background: linear-gradient(135deg, rgba(255,193,7,0.2) 0%, rgba(255,193,7,0.05) 100%); border: 1px solid rgba(255,193,7,0.2); border-radius: 14px; display: flex; justify-content: center; align-items: center; font-size: 1.4rem; flex-shrink: 0; color: var(--primary); transition: all 0.3s;">📞</div>
                    <div>
                        <h5 class="mb-1" style="font-size: 0.9rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--text-muted);">Telepon / WhatsApp</h5>
                        <p style="font-size: 1.05rem; font-weight: 500; color: var(--text-light); line-height: 1.5;">+62 815 2846 8847</p>
                    </div>
                </div>
                
                <div class="contact-card" style="display: flex; gap: 1.5rem; margin-bottom: 2rem; align-items: flex-start; transition: transform 0.3s; cursor: default;">
                    <div class="contact-icon" style="width: 50px; height: 50px; background: linear-gradient(135deg, rgba(255,193,7,0.2) 0%, rgba(255,193,7,0.05) 100%); border: 1px solid rgba(255,193,7,0.2); border-radius: 14px; display: flex; justify-content: center; align-items: center; font-size: 1.4rem; flex-shrink: 0; color: var(--primary); transition: all 0.3s;">🕒</div>
                    <div>
                        <h5 class="mb-1" style="font-size: 0.9rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--text-muted);">Jam Operasional</h5>
                        <p style="font-size: 1.05rem; font-weight: 500; color: var(--text-light); line-height: 1.5;">Setiap Hari: 08.00 - 16.00 WITA</p>
                    </div>
                </div>
                
                <div class="contact-card" style="display: flex; gap: 1.5rem; align-items: flex-start; transition: transform 0.3s; cursor: default;">
                    <div class="contact-icon" style="width: 50px; height: 50px; background: linear-gradient(135deg, rgba(255,193,7,0.2) 0%, rgba(255,193,7,0.05) 100%); border: 1px solid rgba(255,193,7,0.2); border-radius: 14px; display: flex; justify-content: center; align-items: center; font-size: 1.4rem; flex-shrink: 0; color: var(--primary); transition: all 0.3s;">✉️</div>
                    <div>
                        <h5 class="mb-1" style="font-size: 0.9rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--text-muted);">Email</h5>
                        <p style="font-size: 1.05rem; font-weight: 500; color: var(--text-light); line-height: 1.5;">mieprik123@gmail.com</p>
                    </div>
                </div>
                
                {{-- Social Media Links --}}
                <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid var(--border-color); display: flex; gap: 1rem;">
                    <a href="#" style="width: 44px; height: 44px; border-radius: 50%; background: var(--bg-dark); border: 1px solid var(--border-color); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; transition: all 0.3s;" onmouseover="this.style.background='var(--primary)'; this.style.color='#000'; this.style.borderColor='var(--primary)';" onmouseout="this.style.background='var(--bg-dark)'; this.style.color=''; this.style.borderColor='var(--border-color)';">📱</a>
                    <a href="#" style="width: 44px; height: 44px; border-radius: 50%; background: var(--bg-dark); border: 1px solid var(--border-color); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; transition: all 0.3s;" onmouseover="this.style.background='var(--primary)'; this.style.color='#000'; this.style.borderColor='var(--primary)';" onmouseout="this.style.background='var(--bg-dark)'; this.style.color=''; this.style.borderColor='var(--border-color)';">📸</a>
                    <a href="#" style="width: 44px; height: 44px; border-radius: 50%; background: var(--bg-dark); border: 1px solid var(--border-color); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; transition: all 0.3s;" onmouseover="this.style.background='var(--primary)'; this.style.color='#000'; this.style.borderColor='var(--primary)';" onmouseout="this.style.background='var(--bg-dark)'; this.style.color=''; this.style.borderColor='var(--border-color)';">🐦</a>
                </div>
            </div>

            {{-- Peta --}}
            <div class="contact-map" style="border-radius: 30px; overflow: hidden; border: 1px solid rgba(255,255,255,0.05); box-shadow: 0 20px 50px rgba(0,0,0,0.5); height: 100%; min-height: 400px; position: relative;">
                <div style="position: absolute; top: 1.5rem; left: 1.5rem; background: rgba(10,10,10,0.85); backdrop-filter: blur(10px); padding: 0.8rem 1.2rem; border-radius: 14px; border: 1px solid rgba(255,193,7,0.3); z-index: 10;">
                    <span style="font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 0.6rem;"><span style="font-size: 1.2rem;">📍</span> Lokasi Kami</span>
                </div>
                <iframe src="https://maps.google.com/maps?q=Politeknik%20Negeri%20Tanah%20Laut&t=&z=15&ie=UTF8&iwloc=&output=embed" width="100%" height="100%" style="border:0; filter: invert(90%) hue-rotate(180deg) contrast(90%) grayscale(20%);" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
        
    </div>
</section>

{{-- Inline CSS adjustments --}}
<style>
    @media (max-width: 900px) {
        .contact-grid {
            grid-template-columns: 1fr !important;
        }
        .contact-map {
            min-height: 400px !important;
        }
    }
    
    .contact-card:hover {
        transform: translateX(10px) !important;
    }
    
    .contact-card:hover .contact-icon {
        background: var(--primary) !important;
        color: #000 !important;
        box-shadow: 0 5px 15px rgba(255,193,7,0.4);
    }
</style>
@endsection

@extends('layouts.customer')

@section('content')

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes shimmer {
        0% { background-position: -200% center; }
        100% { background-position: 200% center; }
    }

    .lb-hero {
        padding: 100px 0 2.5rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .lb-hero::before {
        content: '';
        position: absolute;
        top: 0; left: 50%;
        transform: translateX(-50%);
        width: 700px; height: 400px;
        background: radial-gradient(ellipse, rgba(255,140,0,0.06) 0%, transparent 70%);
        pointer-events: none;
    }
    .lb-title {
        font-size: clamp(2.2rem, 4.5vw, 3.5rem);
        font-weight: 900;
        letter-spacing: -1.5px;
        background: linear-gradient(135deg, #FFC107, #FF8F00, #FFC107);
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: shimmer 5s linear infinite;
        margin-bottom: 0.6rem;
    }

    /* ── Podium ── */
    .podium-wrap {
        display: flex;
        justify-content: center;
        align-items: flex-end;
        gap: 1.2rem;
        margin-bottom: 3rem;
        padding: 0 1rem;
    }
    .podium-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        border-radius: 24px;
        transition: transform 0.35s ease;
        animation: fadeIn 0.5s ease forwards;
        opacity: 0;
    }
    .podium-card:hover { transform: translateY(-6px); }
    .podium-card:nth-child(1) { animation-delay: 0.2s; }
    .podium-card:nth-child(2) { animation-delay: 0.05s; }
    .podium-card:nth-child(3) { animation-delay: 0.35s; }

    .podium-initial {
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 900; color: #fff;
        margin-bottom: 1rem;
        position: relative;
    }
    .podium-badge {
        position: absolute; bottom: -4px; right: -4px;
        width: 26px; height: 26px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.7rem; font-weight: 900; color: #000;
    }

    /* ── Table-style list ── */
    .lb-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 0.5rem;
    }
    .lb-table tr {
        animation: fadeIn 0.4s ease forwards;
        opacity: 0;
    }
    .lb-table td {
        padding: 1rem 1.2rem;
        background: rgba(22, 22, 22, 0.5);
        backdrop-filter: blur(8px);
        border: none;
        transition: background 0.2s;
    }
    .lb-table tr:hover td {
        background: rgba(35, 35, 35, 0.7);
    }
    .lb-table td:first-child {
        border-radius: 14px 0 0 14px;
        width: 60px;
    }
    .lb-table td:last-child {
        border-radius: 0 14px 14px 0;
        text-align: right;
    }

    .rank-cell {
        font-weight: 800;
        font-size: 1rem;
        color: rgba(255,255,255,0.3);
        text-align: center;
    }
    .name-cell {
        display: flex; align-items: center; gap: 1rem;
    }
    .name-avatar {
        width: 38px; height: 38px;
        border-radius: 50%;
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.08);
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 0.9rem; color: rgba(255,255,255,0.6);
        flex-shrink: 0;
    }
    .name-text {
        font-weight: 600; color: #fff; font-size: 0.98rem;
    }
    .level-cell {
        font-weight: 800;
        font-size: 1.1rem;
        color: var(--primary);
    }

    @media (max-width: 700px) {
        .podium-wrap { gap: 0.6rem; }
        .podium-card { padding: 1.2rem 0.8rem !important; }
        .lb-table td { padding: 0.8rem 0.9rem; }
    }
</style>

{{-- Hero --}}
<section class="lb-hero">
    <div class="container" style="position: relative; z-index: 1;">
        <span class="section-eyebrow" style="margin-bottom: 0.8rem; display: inline-block;">WALL OF FLAME</span>
        <h1 class="lb-title">Leaderboard Pedas</h1>
        <p style="color: var(--text-muted); font-size: 1rem; max-width: 500px; margin: 0 auto; line-height: 1.7;">
            Daftar penakluk level pedas tertinggi di Mie Prik. Berani masuk daftar ini?
        </p>
    </div>
</section>

{{-- Content --}}
<section style="padding: 1rem 0 6rem;">
    <div class="container">
        <div style="max-width: 820px; margin: 0 auto;">

            @if($topSpicers->isEmpty())
                <div style="text-align: center; padding: 5rem 2rem; background: rgba(20,20,20,0.4); backdrop-filter: blur(8px); border-radius: 24px; border: 1px dashed rgba(255,255,255,0.06);">
                    <h3 style="font-weight: 700; color: var(--text-light); margin-bottom: 0.5rem; font-size: 1.4rem;">Belum Ada Penantang</h3>
                    <p style="color: var(--text-muted); max-width: 380px; margin: 0 auto 2rem;">Jadilah yang pertama menaklukkan level tertinggi dan abadikan namamu di sini.</p>
                    <a href="{{ route('menu.index') }}" class="btn" style="padding: 0.8rem 2rem;">Pesan Sekarang</a>
                </div>
            @else

                {{-- Top 3 Podium --}}
                @if($topSpicers->count() >= 3)
                <div class="podium-wrap">

                    {{-- 2nd --}}
                    @php $s = $topSpicers[1]; @endphp
                    <div class="podium-card" style="width: 200px; padding: 2rem 1.2rem 1.8rem; background: linear-gradient(180deg, rgba(192,192,192,0.06) 0%, rgba(18,18,18,0.5) 100%); border: 1px solid rgba(192,192,192,0.15);">
                        <div class="podium-initial" style="width: 64px; height: 64px; font-size: 1.5rem; background: linear-gradient(135deg, rgba(192,192,192,0.2), rgba(192,192,192,0.05)); border: 2px solid rgba(192,192,192,0.25);">
                            {{ strtoupper(substr($s->customer_name, 0, 1)) }}
                            <div class="podium-badge" style="background: #C0C0C0;">2</div>
                        </div>
                        <h4 style="font-size: 1rem; font-weight: 700; color: #fff; margin-bottom: 0.2rem;">{{ $s->customer_name }}</h4>
                        <span style="font-size: 0.7rem; color: #C0C0C0; letter-spacing: 1.5px; text-transform: uppercase; font-weight: 600;">Silver</span>
                        <div style="margin-top: 1rem; font-size: 2rem; font-weight: 900; color: #C0C0C0; line-height: 1;">{{ $s->max_spice_level }}</div>
                        <span style="font-size: 0.7rem; color: rgba(255,255,255,0.3); text-transform: uppercase; letter-spacing: 1px;">Level</span>
                    </div>

                    {{-- 1st --}}
                    @php $s = $topSpicers[0]; @endphp
                    <div class="podium-card" style="width: 240px; padding: 2.5rem 1.5rem 2rem; background: linear-gradient(180deg, rgba(255,193,7,0.1) 0%, rgba(255,140,0,0.03) 50%, rgba(18,18,18,0.6) 100%); border: 1px solid rgba(255,193,7,0.3); box-shadow: 0 20px 50px rgba(255,165,0,0.1);">
                        <div class="podium-initial" style="width: 80px; height: 80px; font-size: 1.8rem; background: linear-gradient(135deg, rgba(255,193,7,0.25), rgba(255,140,0,0.08)); border: 2px solid rgba(255,193,7,0.4);">
                            {{ strtoupper(substr($s->customer_name, 0, 1)) }}
                            <div class="podium-badge" style="background: linear-gradient(135deg, #FFD700, #FFA000); width: 30px; height: 30px; font-size: 0.8rem;">1</div>
                        </div>
                        <h4 style="font-size: 1.2rem; font-weight: 800; color: #fff; margin-bottom: 0.2rem;">{{ $s->customer_name }}</h4>
                        <span style="font-size: 0.7rem; color: var(--primary); letter-spacing: 1.5px; text-transform: uppercase; font-weight: 700;">Raja Pedas</span>
                        <div style="margin-top: 1rem; font-size: 3rem; font-weight: 900; color: var(--primary); line-height: 1; text-shadow: 0 0 20px rgba(255,193,7,0.3);">{{ $s->max_spice_level }}</div>
                        <span style="font-size: 0.7rem; color: rgba(255,255,255,0.3); text-transform: uppercase; letter-spacing: 1px;">Level</span>
                    </div>

                    {{-- 3rd --}}
                    @php $s = $topSpicers[2]; @endphp
                    <div class="podium-card" style="width: 200px; padding: 2rem 1.2rem 1.8rem; background: linear-gradient(180deg, rgba(205,127,50,0.06) 0%, rgba(18,18,18,0.5) 100%); border: 1px solid rgba(205,127,50,0.15);">
                        <div class="podium-initial" style="width: 64px; height: 64px; font-size: 1.5rem; background: linear-gradient(135deg, rgba(205,127,50,0.2), rgba(205,127,50,0.05)); border: 2px solid rgba(205,127,50,0.25);">
                            {{ strtoupper(substr($s->customer_name, 0, 1)) }}
                            <div class="podium-badge" style="background: #CD7F32;">3</div>
                        </div>
                        <h4 style="font-size: 1rem; font-weight: 700; color: #fff; margin-bottom: 0.2rem;">{{ $s->customer_name }}</h4>
                        <span style="font-size: 0.7rem; color: #CD7F32; letter-spacing: 1.5px; text-transform: uppercase; font-weight: 600;">Bronze</span>
                        <div style="margin-top: 1rem; font-size: 2rem; font-weight: 900; color: #CD7F32; line-height: 1;">{{ $s->max_spice_level }}</div>
                        <span style="font-size: 0.7rem; color: rgba(255,255,255,0.3); text-transform: uppercase; letter-spacing: 1px;">Level</span>
                    </div>

                </div>
                @endif

                {{-- Full Rankings Table --}}
                <div style="margin-top: 1rem;">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                        <div style="height: 1px; flex: 1; background: linear-gradient(to right, transparent, rgba(255,255,255,0.06), transparent);"></div>
                        <span style="font-size: 0.72rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 2px; font-weight: 600;">Peringkat Lengkap</span>
                        <div style="height: 1px; flex: 1; background: linear-gradient(to right, transparent, rgba(255,255,255,0.06), transparent);"></div>
                    </div>

                    <table class="lb-table">
                        @foreach($topSpicers as $index => $spicer)
                        @php
                            $rankColors = [0 => '#FFD700', 1 => '#C0C0C0', 2 => '#CD7F32'];
                            $rc = $rankColors[$index] ?? 'rgba(255,255,255,0.3)';
                            $isTop3 = $index < 3;
                        @endphp
                        <tr style="animation-delay: {{ $index * 0.06 }}s;">
                            <td class="rank-cell" style="color: {{ $rc }}; {{ $isTop3 ? 'font-size: 1.1rem;' : '' }}">
                                {{ $index + 1 }}
                            </td>
                            <td>
                                <div class="name-cell">
                                    <div class="name-avatar" style="{{ $isTop3 ? 'border-color: '.$rc.'40; color: '.$rc.';' : '' }}">
                                        {{ strtoupper(substr($spicer->customer_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="name-text" style="{{ $isTop3 ? 'font-weight: 700;' : '' }}">{{ $spicer->customer_name }}</span>
                                        @if($index === 0)
                                            <div style="font-size: 0.7rem; color: var(--primary); letter-spacing: 1px; text-transform: uppercase; font-weight: 600; margin-top: 0.1rem;">Raja Pedas</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="level-cell" style="{{ $isTop3 ? 'color: '.$rc.'; font-size: 1.2rem;' : '' }}">
                                Lv. {{ $spicer->max_spice_level }}
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>

                {{-- CTA --}}
                <div style="text-align: center; margin-top: 3.5rem; padding: 2.5rem 2rem; background: linear-gradient(135deg, rgba(255,140,0,0.04) 0%, rgba(20,20,20,0.3) 100%); border-radius: 20px; border: 1px solid rgba(255,193,7,0.08);">
                    <h3 style="font-weight: 800; font-size: 1.3rem; color: var(--text-light); margin-bottom: 0.4rem;">Berani Naik Level?</h3>
                    <p style="color: var(--text-muted); max-width: 420px; margin: 0 auto 1.5rem; font-size: 0.92rem; line-height: 1.7;">Pesan Mie Prik dengan level pedas tertinggi dan buktikan bahwa kamu layak masuk Wall of Flame.</p>
                    <a href="{{ route('menu.index') }}" class="btn" style="padding: 0.8rem 2.2rem;">Pesan Sekarang</a>
                </div>

            @endif
        </div>
    </div>
</section>

@endsection

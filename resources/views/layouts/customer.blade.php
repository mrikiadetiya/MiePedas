<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mie Prik – Sudah Pasti Pecah!!!</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
</head>
<body>

    @include('components.navbar')

    <main>
        @if(session('success'))
        <div style="position: fixed; top: 90px; right: 2rem; z-index: 900; background: rgba(16,185,129,0.15); color: #10b981; border: 1px solid rgba(16,185,129,0.25); padding: 1rem 1.5rem; border-radius: 12px; font-weight: 600; backdrop-filter: blur(10px);">
            ✅ {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div style="position: fixed; top: 90px; right: 2rem; z-index: 900; background: rgba(239,68,68,0.15); color: #ef4444; border: 1px solid rgba(239,68,68,0.25); padding: 1rem 1.5rem; border-radius: 12px; font-weight: 600; backdrop-filter: blur(10px);">
            ❌ {{ session('error') }}
        </div>
        @endif

        @yield('content')
    </main>

    @if(session('cart') && count(session('cart')) > 0 && !in_array(Route::currentRouteName(), ['cart.index', 'checkout']))
        @php
            $cartTotal = 0;
            $cartCount = 0;
            foreach(session('cart') as $item) {
                $cartTotal += $item['price'] * $item['quantity'];
                $cartCount += $item['quantity'];
            }
        @endphp
        <div class="cart-popup">
            <div class="cart-popup-info">
                <span class="cart-count">{{ $cartCount }} Item di Keranjang</span>
                <span class="cart-total">Rp {{ number_format($cartTotal, 0, ',', '.') }}</span>
            </div>
            <a href="{{ route('cart.index') }}" class="btn cart-popup-btn">Lanjut Bayar ➔</a>
        </div>
    @endif

    @include('components.footer')

    <!-- Add to Cart Modal -->
    <div id="addToCartModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
        <div style="background: var(--bg-card); padding: 2rem; border-radius: 16px; width: 90%; max-width: 400px; border: 1px solid var(--border-color); position: relative;">
            <button onclick="closeCartModal()" style="position: absolute; top: 1rem; right: 1rem; background: transparent; border: none; font-size: 1.5rem; color: var(--text-muted); cursor: pointer;">&times;</button>
            <h3 style="margin-bottom: 0.5rem; color: var(--text-light);" id="modalMenuName">Nama Menu</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem;" id="modalMenuPrice">Rp 0</p>
            
            <form action="{{ route('cart.add') }}" method="POST" id="addToCartForm">
                @csrf
                <input type="hidden" name="menu_id" id="modalMenuId">
                
                <!-- Spice Level Option (hidden by default) -->
                <div id="spiceLevelContainer" style="display: none; margin-bottom: 1.5rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.75rem; color: var(--text-light);">Level Pedas</label>
                    
                    <style>
                        .spice-radio:checked + .spice-chip {
                            background: var(--primary, #ffc107);
                            color: #111;
                            border-color: var(--primary, #ffc107);
                            font-weight: 700;
                        }
                        .spice-chip {
                            padding: 0.5rem 0.8rem;
                            border-radius: 8px;
                            border: 1px solid var(--border-color, #333);
                            background: var(--bg-dark, #1a1a1a);
                            color: var(--text-muted, #999);
                            font-size: 0.9rem;
                            transition: all 0.2s ease;
                            text-align: center;
                            min-width: 45px;
                            user-select: none;
                        }
                        .spice-chip:hover {
                            border-color: var(--primary, #ffc107);
                            color: var(--text-light, #eee);
                        }
                    </style>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                        @for($i = 0; $i <= 8; $i++)
                            <label style="cursor: pointer;">
                                <input type="radio" name="spice_level" value="{{ $i }}" class="spice-radio" style="display: none;">
                                <div class="spice-chip">
                                    {{ $i == 0 ? '0' : $i }}
                                </div>
                            </label>
                        @endfor
                        {{-- MAX chip --}}
                        <label style="cursor: pointer;">
                            <input type="radio" name="spice_level" value="max" class="spice-radio" id="spiceLevelMax" style="display: none;">
                            <div class="spice-chip" style="background: linear-gradient(135deg, #ff4500, #ff0080); color: #fff; border-color: #ff4500; font-weight: 800; letter-spacing: 0.5px;">🔥 MAX <span style="font-size:0.7rem; opacity:0.85;">+1rb</span></div>
                        </label>
                    </div>

                    {{-- Custom level input (shown when MAX is selected) --}}
                    <div id="customLevelWrap" style="display: none; margin-top: 0.8rem;">
                        <label style="display: block; font-size: 0.82rem; color: var(--text-muted); margin-bottom: 0.4rem;">Masukkan level pilihanmu (min. 9):</label>
                        <div style="display: flex; align-items: center; gap: 0.6rem;">
                            <input type="number" id="customLevelInput" min="9" placeholder="" style="width: 100px; padding: 0.5rem 0.75rem; border-radius: 8px; border: 1px solid #ff4500; background: var(--bg-dark); color: var(--text-light); font-size: 1rem; font-weight: 700; outline: none;">
                            <span style="font-size: 0.8rem; color: #ff6b35; font-weight: 600;">+Rp 1.000</span>
                        </div>
                        <input type="hidden" name="extra_max" id="extraMaxHidden" value="0">
                    </div>
                </div>

                <!-- Extra Topping Option (hidden by default) -->
                <div id="extraToppingContainer" style="display: none; margin-bottom: 1.5rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.75rem; color: var(--text-light);">Topping Tambahan</label>
                    <label style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer; padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid var(--border-color); background: var(--bg-dark); user-select: none;">
                        <input type="checkbox" name="extra_telor" id="extraTelorCheckbox" value="1" style="width: 1.2rem; height: 1.2rem; accent-color: var(--primary);">
                        <span style="color: var(--text-light); font-size: 0.95rem; flex: 1;">Extra Telor</span>
                        <span style="color: var(--primary); font-weight: 600; font-size: 0.9rem;">+Rp 3.000</span>
                    </label>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-light);">Jumlah Pesanan</label>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <button type="button" onclick="updateQty(-1)" style="width: 40px; height: 40px; border-radius: 8px; border: 1px solid var(--border-color); background: var(--bg-dark); color: var(--text-light); cursor: pointer; font-size: 1.2rem; display: flex; align-items: center; justify-content: center;">-</button>
                        <input type="number" name="quantity" id="modalQuantity" value="1" min="1" style="width: 60px; height: 40px; text-align: center; border-radius: 8px; border: 1px solid var(--border-color); background: var(--bg-dark); color: var(--text-light); outline: none;" readonly>
                        <button type="button" onclick="updateQty(1)" style="width: 40px; height: 40px; border-radius: 8px; border: 1px solid var(--border-color); background: var(--bg-dark); color: var(--text-light); cursor: pointer; font-size: 1.2rem; display: flex; align-items: center; justify-content: center;">+</button>
                    </div>
                </div>

                <button type="submit" class="btn" style="width: 100%; display: flex; justify-content: center; align-items: center; gap: 0.5rem;">
                    <span>🛒</span> Tambah ke Keranjang
                </button>
            </form>
        </div>
    </div>

    <!-- Navbar Scroll Script -->
    <script>
        const header = document.querySelector('header');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 40) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Active nav link
        const links = document.querySelectorAll('.nav-links a');
        links.forEach(link => {
            if (link.href === window.location.href) link.classList.add('active');
        });

        // Mobile Menu Toggle
        const mobileBtn = document.getElementById('mobileMenuBtn');
        const navLinks = document.querySelector('.nav-links');
        
        if (mobileBtn && navLinks) {
            mobileBtn.addEventListener('click', () => {
                navLinks.classList.toggle('show');
                mobileBtn.innerHTML = navLinks.classList.contains('show') ? '✕' : '☰';
            });
        }

        // Cart Modal Logic — simpan harga dasar agar bisa ditambah/dikurangi +1rb MAX
        let _basePrice = 0;

        function openCartModal(id, name, price) {
            _basePrice = parseInt(price);
            document.getElementById('modalMenuId').value = id;
            document.getElementById('modalMenuName').innerText = name;
            document.getElementById('modalMenuPrice').innerText = 'Rp ' + _basePrice.toLocaleString('id-ID');
            document.getElementById('modalQuantity').value = 1;

            const spiceRadios = document.querySelectorAll('.spice-radio');
            const extraTelorCheckbox = document.getElementById('extraTelorCheckbox');

            if (name.toLowerCase().includes('mie prik')) {
                document.getElementById('spiceLevelContainer').style.display = 'block';
                document.getElementById('extraToppingContainer').style.display = 'block';
                // Reset to level 0 and enable all
                spiceRadios.forEach(radio => {
                    radio.disabled = false;
                    if (radio.value === '0') radio.checked = true;
                });
                extraTelorCheckbox.disabled = false;
                extraTelorCheckbox.checked = false;
                // Hide custom level input
                document.getElementById('customLevelWrap').style.display = 'none';
                document.getElementById('customLevelInput').value = '';
            } else {
                document.getElementById('spiceLevelContainer').style.display = 'none';
                document.getElementById('extraToppingContainer').style.display = 'none';
                // Disable all so it won't be submitted
                spiceRadios.forEach(radio => {
                    radio.disabled = true;
                    radio.checked = false;
                });
                extraTelorCheckbox.disabled = true;
                extraTelorCheckbox.checked = false;
                document.getElementById('customLevelWrap').style.display = 'none';
            }

            const modal = document.getElementById('addToCartModal');
            modal.style.display = 'flex';
        }

        // Show/hide custom input when MAX chip is selected
        document.addEventListener('DOMContentLoaded', function() {
            const maxRadio = document.getElementById('spiceLevelMax');
            const allSpiceRadios = document.querySelectorAll('.spice-radio');

            allSpiceRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    const wrap = document.getElementById('customLevelWrap');
                    const priceEl = document.getElementById('modalMenuPrice');
                    if (this.value === 'max') {
                        wrap.style.display = 'block';
                        document.getElementById('customLevelInput').focus();
                        document.getElementById('extraMaxHidden').value = '1';
                        // Tampilkan harga + 1000
                        priceEl.innerText = 'Rp ' + (_basePrice + 1000).toLocaleString('id-ID');
                        priceEl.style.color = '#ff6b35';
                    } else {
                        wrap.style.display = 'none';
                        document.getElementById('customLevelInput').value = '';
                        document.getElementById('extraMaxHidden').value = '0';
                        // Kembalikan harga normal
                        priceEl.innerText = 'Rp ' + _basePrice.toLocaleString('id-ID');
                        priceEl.style.color = '';
                    }
                });
            });

            // Before submit: inject custom level value into hidden field & override radio name
            const cartForm = document.getElementById('addToCartForm');
            if (cartForm) {
                cartForm.addEventListener('submit', function(e) {
                    const maxRadio = document.getElementById('spiceLevelMax');
                    if (maxRadio && maxRadio.checked) {
                        const customVal = parseInt(document.getElementById('customLevelInput').value);
                        if (!customVal || customVal < 9) {
                            e.preventDefault();
                            document.getElementById('customLevelInput').style.borderColor = '#ff0000';
                            document.getElementById('customLevelInput').focus();
                            return;
                        }
                        // Set the hidden field and rename MAX radio so it won't submit
                        maxRadio.value = customVal;
                    }
                });
            }
        });

        function closeCartModal() {
            document.getElementById('addToCartModal').style.display = 'none';
        }

        function updateQty(change) {
            const input = document.getElementById('modalQuantity');
            let val = parseInt(input.value) + change;
            if (val < 1) val = 1;
            input.value = val;
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('addToCartModal');
            if (event.target == modal) {
                closeCartModal();
            }
        }
    </script>
</body>
</html>



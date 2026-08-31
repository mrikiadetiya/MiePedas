@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h1>Menu Management</h1>
        <p>{{ $menus->count() }} total items</p>
    </div>
    <button onclick="document.getElementById('modal-add').style.display='flex'" class="btn-add-menu">+ Add Menu</button>
</div>

{{-- Flash Messages --}}
@if(session('success'))
<div style="background: rgba(16,185,129,0.1); color: #10b981; border: 1px solid rgba(16,185,129,0.2); padding: 1rem 1.5rem; border-radius: 12px; margin-bottom: 1.5rem; font-weight: 600;">
    ✅ {{ session('success') }}
</div>
@endif
@if(session('error'))
<div style="background: rgba(239,68,68,0.1); color: #ef4444; border: 1px solid rgba(239,68,68,0.2); padding: 1rem 1.5rem; border-radius: 12px; margin-bottom: 1.5rem; font-weight: 600;">
    ❌ {{ session('error') }}
</div>
@endif
@if($errors->any())
<div style="background: rgba(239,68,68,0.1); color: #ef4444; border: 1px solid rgba(239,68,68,0.2); padding: 1rem 1.5rem; border-radius: 12px; margin-bottom: 1.5rem;">
    <strong>⚠️ Terdapat kesalahan:</strong>
    <ul style="margin-top: 0.5rem; padding-left: 1.5rem;">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- Search & Filter --}}
<form method="GET" action="{{ route('admin.menus.index') }}" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; gap: 1rem;">
    <div class="menu-search-wrap">
        <span style="color: var(--admin-text-muted);">🔍</span>
        <input type="text" name="search" class="search-bar" placeholder="Search menus..." value="{{ request('search') }}" style="border:none; background:transparent; width:100%;">
    </div>
    <div style="display: flex; gap: 0.8rem;">
        <a href="{{ route('admin.menus.index') }}" class="tab-btn {{ !request('category_id') ? 'active' : '' }}">All</a>
        @foreach($categories as $cat)
        <a href="{{ route('admin.menus.index', ['category_id' => $cat->id]) }}" class="tab-btn {{ request('category_id') == $cat->id ? 'active' : '' }}">{{ $cat->name }}</a>
        @endforeach
    </div>
</form>

{{-- Menu Grid --}}
@if($menus->count() > 0)
<div class="menu-grid">
    @foreach($menus as $menu)
    <div class="menu-card">
        <div style="position: relative; overflow: hidden;">
            <img src="{{ $menu->image ?? 'https://images.unsplash.com/photo-1612929633738-8fe01f7c8166?q=80&w=600&auto=format&fit=crop' }}"
                 alt="{{ $menu->name }}" class="menu-card-img">
            @if($menu->is_available)
            <span class="menu-badge">TERSEDIA</span>
            @else
            <span class="menu-badge" style="background: #6b7280;">HABIS</span>
            @endif
        </div>
        <div class="menu-card-body">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                <span class="menu-category-label">{{ $menu->category->name ?? 'Uncategorized' }}</span>
                <strong class="menu-price">Rp {{ number_format($menu->price, 0, ',', '.') }}</strong>
            </div>
            <h3 class="menu-name">{{ $menu->name }}</h3>
            <p class="menu-desc">{{ Str::limit($menu->description, 80) }}</p>
            <div class="menu-footer">
                <div class="menu-actions">
                    <button onclick="openEdit({{ $menu->id }}, '{{ $menu->name }}', '{{ $menu->category_id }}', '{{ $menu->price }}', '{{ addslashes($menu->description) }}', {{ $menu->is_available ? 1 : 0 }})"
                        class="action-btn action-btn-edit">✏️ Edit</button>
                    <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Hapus menu {{ $menu->name }}?')" style="margin:0;">
                        @csrf @method('DELETE')
                        <button type="submit" class="action-btn action-btn-delete" title="Hapus">🗑️</button>
                    </form>
                </div>
                <label class="toggle" title="{{ $menu->is_available ? 'Tersedia' : 'Habis' }}">
                    <input type="checkbox" {{ $menu->is_available ? 'checked' : '' }}
                        onchange="toggleAvailability({{ $menu->id }}, this.checked)">
                    <span class="slider"></span>
                </label>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div style="text-align: center; padding: 5rem; color: var(--admin-text-muted);">
    <div style="font-size: 3rem; margin-bottom: 1rem;">🍜</div>
    <h3 style="margin-bottom: 0.5rem;">Belum ada menu</h3>
    <p>Tambahkan menu pertama Anda dengan klik tombol "Add Menu".</p>
</div>
@endif

{{-- Modal Add --}}
<div id="modal-add" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.7); z-index: 9999; justify-content: center; align-items: center; backdrop-filter: blur(4px);">
    <div style="background: var(--admin-bg-card); border: 1px solid var(--admin-border); border-radius: 20px; padding: 2.5rem; width: 100%; max-width: 560px; position: relative;">
        <h2 style="margin-bottom: 2rem;">➕ Tambah Menu Baru</h2>
        <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom: 1.2rem;">
                <label class="settings-label">Nama Menu *</label>
                <input type="text" name="name" class="settings-input" placeholder="Contoh: Mie Prik Spesial" required>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.2rem;">
                <div>
                    <label class="settings-label">Kategori *</label>
                    <select name="category_id" class="settings-input" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="settings-label">Harga (Rp) *</label>
                    <input type="number" name="price" class="settings-input" placeholder="25000" min="0" required>
                </div>
            </div>
            <div style="margin-bottom: 1.2rem;">
                <label class="settings-label">Deskripsi</label>
                <textarea name="description" class="settings-input" rows="3" placeholder="Deskripsi singkat menu..."></textarea>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label class="settings-label">Gambar Menu</label>
                <input type="file" name="image" accept="image/*" class="settings-input" style="padding: 0.6rem;">
            </div>
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                <label class="toggle"><input type="checkbox" name="is_available" checked><span class="slider"></span></label>
                <span>Tersedia untuk dipesan</span>
            </div>
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn-add-menu" style="flex: 1; justify-content: center;">Simpan Menu</button>
                <button type="button" onclick="document.getElementById('modal-add').style.display='none'"
                    style="flex: 1; background: transparent; border: 1px solid var(--admin-border); color: var(--admin-text-muted); padding: 0.8rem; border-radius: 30px; cursor: pointer;">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div id="modal-edit" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.7); z-index: 9999; justify-content: center; align-items: center; backdrop-filter: blur(4px);">
    <div style="background: var(--admin-bg-card); border: 1px solid var(--admin-border); border-radius: 20px; padding: 2.5rem; width: 100%; max-width: 560px; position: relative;">
        <h2 style="margin-bottom: 2rem;">✏️ Edit Menu</h2>
        <form id="form-edit" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div style="margin-bottom: 1.2rem;">
                <label class="settings-label">Nama Menu *</label>
                <input type="text" id="edit-name" name="name" class="settings-input" required>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.2rem;">
                <div>
                    <label class="settings-label">Kategori *</label>
                    <select id="edit-category" name="category_id" class="settings-input" required>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="settings-label">Harga (Rp) *</label>
                    <input type="number" id="edit-price" name="price" class="settings-input" min="0" required>
                </div>
            </div>
            <div style="margin-bottom: 1.2rem;">
                <label class="settings-label">Deskripsi</label>
                <textarea id="edit-desc" name="description" class="settings-input" rows="3"></textarea>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label class="settings-label">Gambar Baru (kosongkan jika tidak diubah)</label>
                <input type="file" name="image" accept="image/*" class="settings-input" style="padding: 0.6rem;">
            </div>
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                <label class="toggle"><input type="checkbox" id="edit-available" name="is_available"><span class="slider"></span></label>
                <span>Tersedia untuk dipesan</span>
            </div>
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn-add-menu" style="flex: 1; justify-content: center;">Update Menu</button>
                <button type="button" onclick="document.getElementById('modal-edit').style.display='none'"
                    style="flex: 1; background: transparent; border: 1px solid var(--admin-border); color: var(--admin-text-muted); padding: 0.8rem; border-radius: 30px; cursor: pointer;">Batal</button>
            </div>
        </form>
    </div>
</div>

<style>
.btn-add-menu { background: var(--admin-primary); color: #000; padding: 0.8rem 1.5rem; border-radius: 30px; font-weight: 700; font-size: 1rem; display: inline-flex; align-items: center; gap: 0.5rem; transition: 0.2s; text-decoration: none; border: none; cursor: pointer; }
.btn-add-menu:hover { background: var(--admin-primary-hover); }
.menu-search-wrap { display: flex; align-items: center; gap: 0.8rem; background: var(--admin-bg-card); border: 1px solid var(--admin-border); border-radius: 30px; padding: 0.6rem 1.5rem; flex: 1; max-width: 500px; }
.menu-search-wrap input { color: white; outline: none; font-size: 1rem; width: 100%; }
.menu-search-wrap input::placeholder { color: var(--admin-text-muted); }
.menu-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; }
.menu-card { background: var(--admin-bg-card); border: 1px solid var(--admin-border); border-radius: 16px; overflow: hidden; transition: 0.2s; }
.menu-card:hover { border-color: rgba(255,193,7,0.3); transform: translateY(-3px); }
.menu-card-img { width: 100%; height: 200px; object-fit: cover; transition: 0.3s; }
.menu-card:hover .menu-card-img { transform: scale(1.05); }
.menu-badge { position: absolute; top: 12px; left: 12px; background: var(--admin-primary); color: #000; font-size: 0.7rem; font-weight: 800; padding: 0.25rem 0.7rem; border-radius: 6px; }
.menu-card-body { padding: 1.2rem; }
.menu-category-label { font-size: 0.75rem; font-weight: 700; color: var(--admin-primary); background: rgba(255,193,7,0.1); padding: 0.2rem 0.6rem; border-radius: 6px; }
.menu-price { color: var(--admin-primary); font-size: 1rem; }
.menu-name { font-size: 1.1rem; font-weight: 700; margin: 0.5rem 0; }
.menu-desc { color: var(--admin-text-muted); font-size: 0.85rem; margin-bottom: 1rem; line-height: 1.5; min-height: 40px; }
.menu-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 0.75rem; border-top: 1px solid var(--admin-border); gap: 0.5rem; }
.menu-actions { display: flex; align-items: center; gap: 0.4rem; }
.action-btn { display: inline-flex; align-items: center; justify-content: center; gap: 0.3rem; height: 32px; border-radius: 8px; cursor: pointer; font-size: 0.8rem; font-weight: 600; white-space: nowrap; transition: all 0.2s ease; border: 1px solid transparent; line-height: 1; }
.action-btn-edit { padding: 0 0.8rem; background: rgba(255,193,7,0.12); color: var(--admin-primary); border-color: rgba(255,193,7,0.3); }
.action-btn-edit:hover { background: rgba(255,193,7,0.25); border-color: rgba(255,193,7,0.5); }
.action-btn-delete { padding: 0 0.75rem; background: rgba(239,68,68,0.1); color: #ef4444; border-color: rgba(239,68,68,0.3); }
.action-btn-delete:hover { background: rgba(239,68,68,0.22); border-color: rgba(239,68,68,0.5); }
.settings-label { display: block; font-size: 0.85rem; font-weight: 600; color: var(--admin-text-muted); margin-bottom: 0.5rem; }
.settings-input { width: 100%; padding: 0.8rem 1rem; background: var(--admin-bg-dark); border: 1px solid var(--admin-border); border-radius: 10px; color: var(--admin-text-light); font-size: 0.95rem; outline: none; resize: vertical; }
.settings-input:focus { border-color: var(--admin-primary); }
.toggle { position: relative; display: inline-block; width: 48px; height: 26px; flex-shrink: 0; }
.toggle input { opacity: 0; width: 0; height: 0; }
.slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,0.08); border: 1px solid var(--admin-border); transition: 0.3s; border-radius: 34px; }
.slider:before { position: absolute; content: ""; height: 20px; width: 20px; left: 2px; bottom: 2px; background: #6b7280; transition: 0.3s; border-radius: 50%; box-shadow: 0 1px 3px rgba(0,0,0,0.4); }
.toggle input:checked + .slider { background: rgba(255,193,7,0.18); border-color: var(--admin-primary); }
.toggle input:checked + .slider:before { transform: translateX(22px); background: var(--admin-primary); }
</style>

<script>
// Auto-open modal Add jika ada validation errors (user baru mau tambah menu)
@if($errors->any())
document.getElementById('modal-add').style.display = 'flex';
@endif

function openEdit(id, name, categoryId, price, desc, isAvailable) {
    var form = document.getElementById('form-edit');
    // Set action ke PUT /admin/menus/{id}
    form.action = '{{ url("admin/menus") }}/' + id;

    // Method spoofing untuk PUT
    var methodInput = form.querySelector('input[name="_method"]');
    if (!methodInput) {
        methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        form.appendChild(methodInput);
    }
    methodInput.value = 'PUT';

    document.getElementById('edit-name').value = name;
    document.getElementById('edit-category').value = categoryId;
    document.getElementById('edit-price').value = price;
    document.getElementById('edit-desc').value = desc;
    document.getElementById('edit-available').checked = isAvailable == 1;
    document.getElementById('modal-edit').style.display = 'flex';
}

// Klik di luar modal untuk menutupnya
document.addEventListener('click', function(e) {
    var modalAdd = document.getElementById('modal-add');
    var modalEdit = document.getElementById('modal-edit');
    if (e.target === modalAdd) modalAdd.style.display = 'none';
    if (e.target === modalEdit) modalEdit.style.display = 'none';
});
</script>
@endsection



@extends('layouts.app')

@section('title', 'Kelola Menu - HEPI KOPI')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/produk.css') }}">
<style>
    /* Gaya tambahan untuk dropdown more horizontal dengan ikon di kanan */
    .more-dropdown div {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 8px 16px;
        font-size: 14px;
        cursor: pointer;
        transition: background 0.1s;
    }
    .more-dropdown div img {
        width: 16px;
        height: 16px;
        object-fit: contain;
    }
    .more-dropdown .edit-option {
        color: #1F2937;
    }
    .more-dropdown .delete-option {
        color: #D10101;
    }
    .more-dropdown {
        min-width: 140px;
    }

    /* ========== SKELETON LOADING ========== */
    .skeleton {
        background: #e8e8e8;
        border-radius: 8px;
        animation: shimmer 1.5s ease-in-out infinite;
        background-image: linear-gradient(
            90deg,
            #e8e8e8 0%,
            #f5f5f5 50%,
            #e8e8e8 100%
        );
        background-size: 200% 100%;
    }

    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }

    /* ===== SKELETON MENU GRID ===== */
    .skeleton-produk-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 24px;
        margin-top: 24px;
    }
    .skeleton-produk-card {
        background: white;
        border-radius: 16px;
        padding: 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border: 1px solid #f0f0f0;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    .skeleton-produk-card .skeleton-more {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        align-self: flex-end;
        margin-bottom: 8px;
    }
    .skeleton-produk-card .skeleton-image {
        width: 100%;
        aspect-ratio: 1/1;
        border-radius: 12px;
        margin-bottom: 12px;
    }
    .skeleton-produk-card .skeleton-name {
        width: 70%;
        height: 16px;
        border-radius: 4px;
        margin-bottom: 6px;
    }
    .skeleton-produk-card .skeleton-price {
        width: 40%;
        height: 14px;
        border-radius: 4px;
        margin-bottom: 12px;
    }
    .skeleton-produk-card .skeleton-footer {
        display: flex;
        justify-content: space-between;
        width: 100%;
    }
    .skeleton-produk-card .skeleton-tag {
        width: 50%;
        height: 24px;
        border-radius: 14px;
    }
    .skeleton-produk-card .skeleton-stok {
        width: 30%;
        height: 24px;
        border-radius: 20px;
    }

    /* ===== SKELETON FILTER BAR ===== */
    .skeleton-filter-bar {
        display: flex;
        gap: 12px;
        margin-top: 16px;
        flex-wrap: wrap;
    }
    .skeleton-filter-btn {
        width: 120px;
        height: 40px;
        border-radius: 20px;
    }

    /* ===== SKELETON HEADER ===== */
    .skeleton-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .skeleton-title {
        width: 180px;
        height: 32px;
        border-radius: 8px;
    }
    .skeleton-btn-tambah {
        width: 160px;
        height: 44px;
        border-radius: 40px;
    }

    /* ========== CUSTOM MODAL ========== */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(2px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        visibility: hidden;
        opacity: 0;
        transition: visibility 0.2s, opacity 0.2s;
    }
    .modal-overlay.active {
        visibility: visible;
        opacity: 1;
    }
    .modal-container {
        background: white;
        border-radius: 28px;
        width: 90%;
        max-width: 400px;
        box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.2);
        overflow: hidden;
        animation: modalFadeIn 0.2s ease-out;
    }
    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    .modal-header {
        padding: 24px 24px 8px 24px;
    }
    .modal-header h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        color: #1F2937;
    }
    .modal-body {
        padding: 0 24px 16px 24px;
    }
    .modal-body p {
        margin: 0;
        font-size: 16px;
        color: #4B5563;
        line-height: 1.5;
    }
    .modal-footer {
        padding: 16px 24px 24px 24px;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }
    .modal-btn {
        padding: 10px 20px;
        border-radius: 40px;
        font-size: 14px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: background 0.2s;
    }
    .modal-btn.cancel {
        background: #F3F4F6;
        color: #1F2937;
    }
    .modal-btn.cancel:hover {
        background: #E5E7EB;
    }
    .modal-btn.delete {
        background: #D10101;
        color: white;
    }
    .modal-btn.delete:hover {
        background: #A80000;
    }

    @media (max-width: 768px) {
        .skeleton-produk-grid {
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 16px;
        }
        .skeleton-filter-btn {
            width: 100px;
            height: 36px;
        }
        .skeleton-title {
            width: 140px;
            height: 28px;
        }
        .skeleton-btn-tambah {
            width: 130px;
            height: 38px;
        }
        .skeleton-page-header {
            flex-direction: column;
            align-items: stretch;
        }
    }
</style>
@endpush

@section('content')
<div class="dashboard-wrapper">
    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-header-inner">
                <img src="{{ asset('images/logo.png') }}" alt="HEPI KOPI" class="sidebar-logo">
                <button id="splitToggle" class="split-sidebar-toggle">
                    <img src="{{ asset('images/split.svg') }}" alt="Split">
                </button>
            </div>
        </div>
        <ul class="sidebar-menu">
            <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>

            @if(session('user.role') == 'owner')
                <li><a href="{{ url('/kelola-menu') }}" class="active">Kelola menu</a></li>
                <li><a href="{{ url('/kelola-karyawan') }}">Kelola karyawan</a></li>
                <li><a href="{{ url('/laporan-transaksi') }}">Laporan transaksi</a></li>
                <li><a href="{{ url('/pengaturan') }}">Pengaturan</a></li>
            @else
                <li><a href="{{ url('/kelola-menu') }}" class="active">Lihat menu</a></li>
                <li><a href="{{ url('/laporan-transaksi') }}">Laporan transaksi</a></li>
            @endif
        </ul>
        <div class="sidebar-logout">
            <a href="{{ url('/logout') }}">Log out</a>
        </div>
        <div class="sidebar-footer">
            <small>Hak Cipta © 2026 Hepi Kopi</small>
        </div>
    </div>

    <!-- KONTEN UTAMA -->
    <div class="main-content" id="mainContent">
        <div class="top-bar">
            <div class="left-group">
                <div class="search-wrapper">
                    <img src="{{ asset('images/search.svg') }}" alt="search" class="search-icon">
                    <input type="text" id="searchInput" placeholder="Cari menu..." class="search-input">
                </div>
                <div class="bell-icon">
                    <img src="{{ asset('images/bell.svg') }}" alt="Notifications">
                </div>
            </div>
            <div class="profile-info">
                <div class="profile-text">
                    <span class="user-name">{{ session('user.nama') ?? 'Chavira Veliby' }}</span>
                    <span class="user-role">{{ session('user.role') == 'owner' ? 'Owner' : 'Kasir' }}</span>
                </div>
                <div class="profile-icon">
                    <img src="{{ asset('images/default-avatar.png') }}" alt="Profil">
                </div>
            </div>
        </div>

        <!-- KONTEN KELOLA MENU -->
        <div class="kelola-produk-container">
            <!-- ===== SKELETON ===== -->
            <div id="skeletonContainer">
                <div class="skeleton-page-header">
                    <div class="skeleton-title skeleton"></div>
                    <div class="skeleton-btn-tambah skeleton"></div>
                </div>
                <div class="skeleton-filter-bar">
                    <div class="skeleton-filter-btn skeleton"></div>
                    <div class="skeleton-filter-btn skeleton"></div>
                    <div class="skeleton-filter-btn skeleton"></div>
                </div>
                <div class="skeleton-produk-grid">
                    @for ($i = 0; $i < 8; $i++)
                    <div class="skeleton-produk-card">
                        <div class="skeleton-more skeleton"></div>
                        <div class="skeleton-image skeleton"></div>
                        <div class="skeleton-name skeleton"></div>
                        <div class="skeleton-price skeleton"></div>
                        <div class="skeleton-footer">
                            <div class="skeleton-tag skeleton"></div>
                            <div class="skeleton-stok skeleton"></div>
                        </div>
                    </div>
                    @endfor
                </div>
            </div>

            <!-- ===== KONTEN ASLI ===== -->
            <div id="realContent" style="display: none;">
                <div class="page-header">
                    <h1>Kelola menu</h1>
                    <button class="btn-tambah" id="tambahProdukBtn">
                        <img src="{{ asset('images/plus.svg') }}"> Tambah produk
                    </button>
                </div>

                <!-- FILTER BAR -->
                <div class="filter-bar">
                    <div class="filter-dropdown-container">
                        <button class="filter-btn" id="filterKategoriBtn">Kategori ▼</button>
                        <div class="filter-dropdown-menu" id="filterKategoriMenu">
                            <div data-filter="kategori" data-value="all">Semua</div>
                            @foreach($categories as $cat)
                            <div data-filter="kategori" data-value="{{ $cat->name }}">{{ $cat->name }}</div>
                            @endforeach
                        </div>
                    </div>
                    <div class="filter-dropdown-container">
                        <button class="filter-btn" id="filterUrutBtn">Urutkan ▼</button>
                        <div class="filter-dropdown-menu" id="filterUrutMenu">
                            <div data-filter="sort" data-value="name_asc">Nama A-Z</div>
                            <div data-filter="sort" data-value="name_desc">Nama Z-A</div>
                            <div data-filter="sort" data-value="price_asc">Harga termurah</div>
                            <div data-filter="sort" data-value="price_desc">Harga termahal</div>
                        </div>
                    </div>
                    <div class="filter-dropdown-container">
                        <button class="filter-btn" id="filterStokBtn">Stok ▼</button>
                        <div class="filter-dropdown-menu" id="filterStokMenu">
                            <div data-filter="stok" data-value="all">Semua</div>
                            <div data-filter="stok" data-value="habis">Stok habis</div>
                            <div data-filter="stok" data-value="tersedia">Stok tersedia</div>
                        </div>
                    </div>
                </div>

                <div class="produk-grid" id="produkGrid">
                    @foreach($produk as $item)
                    @php
                        $imageName = str_replace(' ', '_', $item->nama) . '.png';
                        $categoryName = $item->category ? $item->category->name : 'Non Coffee';
                        $categoryColor = $item->category ? $item->category->color : '#FF9494';
                    @endphp
                    <div class="produk-card" data-id="{{ $item->id }}" data-nama="{{ $item->nama }}" data-kategori="{{ $categoryName }}" data-harga="{{ $item->harga }}" data-stok="{{ $item->stok }}">
                        <div class="card-header">
                            <button class="btn-more" data-id="{{ $item->id }}">
                                <img src="{{ asset('images/more.svg') }}">
                            </button>
                        </div>
                        <div class="card-gambar">
                            <img src="{{ asset('images/menu/'.$imageName) }}" alt="{{ $item->nama }}" class="produk-img" onerror="this.src='{{ asset('images/default-product.png') }}'">
                        </div>
                        <div class="card-info-produk">
                            <div class="produk-nama">{{ $item->nama }}</div>
                            <div class="produk-harga">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                        </div>
                        <div class="card-footer-produk">
                            <span class="tag-kategori" style="background-color: {{ $categoryColor }}; color: white;">
                                {{ $categoryName }}
                            </span>
                            <span class="produk-stok">{{ $item->stok }} stok</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS MENU -->
<div id="confirmModal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-header">
            <h3 id="modalTitle">Hapus menu</h3>
        </div>
        <div class="modal-body">
            <p id="modalMessage">Apakah Anda yakin ingin menghapus menu ini?</p>
        </div>
        <div class="modal-footer">
            <button class="modal-btn cancel" id="modalCancelBtn">Batal</button>
            <button class="modal-btn delete" id="modalConfirmBtn">Hapus</button>
        </div>
    </div>
</div>

<script>
    (function() {
        // ========== HILANGKAN SKELETON SETELAH SEMUA RESOURCE SIAP ==========
        const skeletonContainer = document.getElementById('skeletonContainer');
        const realContent = document.getElementById('realContent');

        function showRealContent() {
            if (skeletonContainer && realContent) {
                skeletonContainer.style.display = 'none';
                realContent.style.display = 'block';
            }
            // Jalankan fungsi setelah konten tampil
            initKelolaMenuFunctions();
        }

        // Tunggu semua resource (termasuk gambar) selesai dimuat
        if (document.readyState === 'complete') {
            setTimeout(showRealContent, 300);
        } else {
            window.addEventListener('load', function() {
                setTimeout(showRealContent, 300);
            });
        }

        // ========== FUNGSI KELOLA MENU ==========
        function initKelolaMenuFunctions() {
            const produkCards = document.querySelectorAll('.produk-card');
            const searchInput = document.getElementById('searchInput');

            let filterState = {
                kategori: 'all',
                sort: 'name_asc',
                stok: 'all'
            };

            // ========== CUSTOM MODAL ==========
            const modalOverlay = document.getElementById('confirmModal');
            const modalTitle = document.getElementById('modalTitle');
            const modalMessage = document.getElementById('modalMessage');
            const modalCancelBtn = document.getElementById('modalCancelBtn');
            const modalConfirmBtn = document.getElementById('modalConfirmBtn');

            let currentConfirmCallback = null;

            function showConfirmDialog(title, message, onConfirm, confirmButtonText = 'Hapus') {
                modalTitle.innerText = title;
                modalMessage.innerText = message;
                modalConfirmBtn.innerText = confirmButtonText;
                currentConfirmCallback = onConfirm;
                modalOverlay.classList.add('active');
            }

            function closeModal() {
                modalOverlay.classList.remove('active');
                currentConfirmCallback = null;
            }

            modalCancelBtn.addEventListener('click', closeModal);
            modalConfirmBtn.addEventListener('click', () => {
                if (currentConfirmCallback) {
                    currentConfirmCallback();
                }
                closeModal();
            });
            modalOverlay.addEventListener('click', (e) => {
                if (e.target === modalOverlay) closeModal();
            });

            function applyFilters() {
                let visibleCards = Array.from(produkCards);
                if (filterState.kategori !== 'all') {
                    visibleCards = visibleCards.filter(card => card.getAttribute('data-kategori') === filterState.kategori);
                }
                if (filterState.stok !== 'all') {
                    visibleCards = visibleCards.filter(card => {
                        const stok = parseInt(card.getAttribute('data-stok'));
                        if (filterState.stok === 'habis') return stok === 0;
                        if (filterState.stok === 'tersedia') return stok > 0;
                        return true;
                    });
                }
                const searchQuery = searchInput ? searchInput.value.toLowerCase() : '';
                if (searchQuery) {
                    visibleCards = visibleCards.filter(card => card.getAttribute('data-nama').toLowerCase().includes(searchQuery));
                }
                const sortType = filterState.sort;
                if (sortType === 'name_asc') {
                    visibleCards.sort((a, b) => a.getAttribute('data-nama').localeCompare(b.getAttribute('data-nama')));
                } else if (sortType === 'name_desc') {
                    visibleCards.sort((a, b) => b.getAttribute('data-nama').localeCompare(a.getAttribute('data-nama')));
                } else if (sortType === 'price_asc') {
                    visibleCards.sort((a, b) => parseInt(a.getAttribute('data-harga')) - parseInt(b.getAttribute('data-harga')));
                } else if (sortType === 'price_desc') {
                    visibleCards.sort((a, b) => parseInt(b.getAttribute('data-harga')) - parseInt(a.getAttribute('data-harga')));
                }
                const grid = document.getElementById('produkGrid');
                const allCards = Array.from(produkCards);
                allCards.forEach(card => card.style.display = 'none');
                visibleCards.forEach(card => card.style.display = '');
                visibleCards.forEach(card => grid.appendChild(card));
            }

            function refreshFilters() { applyFilters(); }

            if (searchInput) searchInput.addEventListener('input', refreshFilters);

            function setupDropdown(btnId, menuId, filterKey) {
                const btn = document.getElementById(btnId);
                const menu = document.getElementById(menuId);
                if (!btn || !menu) return;
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    document.querySelectorAll('.filter-dropdown-menu.show').forEach(m => m.classList.remove('show'));
                    menu.classList.toggle('show');
                });
                menu.querySelectorAll('div[data-filter]').forEach(item => {
                    item.addEventListener('click', () => {
                        const value = item.getAttribute('data-value');
                        if (filterKey === 'kategori') filterState.kategori = value;
                        else if (filterKey === 'sort') filterState.sort = value;
                        else if (filterKey === 'stok') filterState.stok = value;
                        btn.innerHTML = item.innerText + ' ▼';
                        refreshFilters();
                        menu.classList.remove('show');
                    });
                });
            }
            setupDropdown('filterKategoriBtn', 'filterKategoriMenu', 'kategori');
            setupDropdown('filterUrutBtn', 'filterUrutMenu', 'sort');
            setupDropdown('filterStokBtn', 'filterStokMenu', 'stok');

            document.addEventListener('click', (e) => {
                if (!e.target.closest('.filter-dropdown-container')) {
                    document.querySelectorAll('.filter-dropdown-menu.show').forEach(m => m.classList.remove('show'));
                }
            });
            refreshFilters();

            // ========== DROPDOWN MORE (POPUP) dengan ikon horizontal ==========
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.more-dropdown') && !e.target.closest('.btn-more')) {
                    document.querySelectorAll('.more-dropdown').forEach(d => d.classList.remove('show'));
                }
            });

            document.querySelectorAll('.btn-more').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const id = this.getAttribute('data-id');
                    let dropdown = this.parentElement.querySelector('.more-dropdown');
                    if (!dropdown) {
                        dropdown = document.createElement('div');
                        dropdown.className = 'more-dropdown';
                        dropdown.innerHTML = `
                            <div class="edit-option" data-id="${id}">
                                <span>Edit</span>
                                <img src="{{ asset('images/icon/edit.svg') }}" alt="Edit">
                            </div>
                            <div class="delete-option" data-id="${id}">
                                <span>Hapus</span>
                                <img src="{{ asset('images/trash.svg') }}" alt="Delete">
                            </div>
                        `;
                        this.parentElement.appendChild(dropdown);
                    }
                    document.querySelectorAll('.more-dropdown').forEach(d => {
                        if (d !== dropdown) d.classList.remove('show');
                    });
                    dropdown.classList.toggle('show');
                });
            });

            // Edit & Delete handler dengan custom modal
            document.addEventListener('click', async function(e) {
                if (e.target.classList.contains('edit-option') || e.target.closest('.edit-option')) {
                    const targetDiv = e.target.closest('.edit-option');
                    if (targetDiv) {
                        const id = targetDiv.getAttribute('data-id');
                        window.location.href = `/kelola-menu/${id}/edit`;
                    }
                }
                if (e.target.classList.contains('delete-option') || e.target.closest('.delete-option')) {
                    const targetDiv = e.target.closest('.delete-option');
                    if (targetDiv) {
                        const id = targetDiv.getAttribute('data-id');
                        showConfirmDialog(
                            'Hapus menu',
                            `Apakah Anda yakin ingin menghapus menu ini?`,
                            async () => {
                                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                                try {
                                    const response = await fetch(`/kelola-menu/${id}`, {
                                        method: 'DELETE',
                                        headers: {
                                            'X-CSRF-TOKEN': csrfToken,
                                            'Accept': 'application/json',
                                        }
                                    });
                                    const data = await response.json();
                                    if (data.success) {
                                        location.reload();
                                    } else {
                                        alert('Gagal menghapus menu');
                                    }
                                } catch (err) {
                                    alert('Terjadi kesalahan');
                                }
                            }
                        );
                    }
                }
            });

            document.getElementById('tambahProdukBtn')?.addEventListener('click', () => {
                window.location.href = "{{ url('/kelola-menu/create') }}";
            });
        }
    })();
</script>
@endsection
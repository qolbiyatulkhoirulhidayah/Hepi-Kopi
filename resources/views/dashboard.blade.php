@extends('layouts.app')

@section('title', 'Dashboard - HEPI KOPI')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

<style>
    /* ========== POPUP ALERT ========== */
    .alert-popup-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.3);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        visibility: hidden;
        opacity: 0;
        transition: visibility 0.3s, opacity 0.3s;
    }
    .alert-popup-overlay.active {
        visibility: visible;
        opacity: 1;
    }
    .alert-popup {
        background: white;
        border-radius: 14px;
        padding: 32px 40px 28px;
        max-width: 400px;
        width: 90%;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        animation: popupFadeIn 0.25s ease-out;
        position: relative;
    }
    @keyframes popupFadeIn {
        from { opacity: 0; transform: scale(0.92); }
        to { opacity: 1; transform: scale(1); }
    }
    .alert-popup .popup-icon {
        width: 72px;
        height: 72px;
        margin-bottom: 16px;
    }
    .alert-popup .popup-title {
        font-size: 20px;
        font-weight: 700;
        color: #1F2937;
        margin-bottom: 8px;
    }
    .alert-popup .popup-desc {
        font-size: 15px;
        color: #6B7280;
        line-height: 1.5;
        margin-bottom: 20px;
    }
    .alert-popup .popup-close-btn {
        background: #D10101;
        border: none;
        color: white;
        padding: 10px 24px;
        border-radius: 40px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: background 0.2s;
    }
    .alert-popup .popup-close-btn:hover {
        background: #A80000;
    }
    .alert-popup .popup-close-icon {
        position: absolute;
        top: 12px;
        right: 16px;
        cursor: pointer;
        width: 28px;
        height: 28px;
        opacity: 0.5;
        transition: opacity 0.2s;
    }
    .alert-popup .popup-close-icon:hover {
        opacity: 1;
    }

    /* ========== FOOTER COPYRIGHT ========== */
    .app-footer {
        text-align: center;
        padding: 16px 24px;
        border-top: 1px solid #E5E7EB;
        background: #F9FAFB;
        color: #6B7280;
        font-size: 12px;
        margin-top: 16px;
    }
    .app-footer small {
        display: block;
    }
    @media (max-width: 640px) {
        .app-footer {
            padding: 12px 16px;
            font-size: 11px;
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
            <li><a href="{{ url('/dashboard') }}" class="active">Dashboard</a></li>

            @if(session('user.role') == 'owner')
                <li><a href="{{ url('/kelola-menu') }}">Kelola menu</a></li>
                <li><a href="{{ url('/kelola-karyawan') }}">Kelola karyawan</a></li>
                <li><a href="{{ url('/laporan-transaksi') }}">Laporan transaksi</a></li>
                <li><a href="{{ url('/pengaturan') }}">Pengaturan</a></li>
            @else
                <li><a href="{{ url('/kelola-menu') }}">Lihat menu</a></li>
                <li><a href="{{ url('/laporan-transaksi') }}">Laporan transaksi</a></li>
            @endif
        </ul>
        <div class="sidebar-logout">
            <a href="{{ url('/logout') }}">Log out</a>
        </div>
        <!-- HAPUS sidebar-footer di sini -->
    </div>

    <!-- KONTEN UTAMA -->
    <div class="main-content" id="mainContent">
        <div class="dashboard-container">
            <div class="dashboard-two-columns">
                <!-- KOLOM KIRI -->
                <div class="dashboard-left">
                    <div class="top-bar">
                        <div class="left-group">
                            <div class="search-wrapper">
                                <img src="{{ asset('images/search.svg') }}" alt="search" class="search-icon">
                                <input type="text" id="searchInput" placeholder="Search menu..." class="search-input">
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

                    <!-- ===== SKELETON KIRI ===== -->
                    <div id="skeletonLeft">
                        <div class="skeleton-menu-header">
                            <div class="skeleton-menu-title skeleton"></div>
                            <div class="skeleton-menu-categories">
                                <div class="skeleton-category-tab skeleton"></div>
                                <div class="skeleton-category-tab skeleton"></div>
                                <div class="skeleton-category-tab skeleton"></div>
                                <div class="skeleton-category-tab skeleton"></div>
                            </div>
                        </div>
                        <div class="skeleton-menu-grid">
                            @for ($i = 0; $i < 8; $i++)
                            <div class="skeleton-menu-card">
                                <div class="skeleton-product-image skeleton"></div>
                                <div class="skeleton-product-name skeleton"></div>
                                <div class="skeleton-price-stock">
                                    <div class="skeleton-price skeleton"></div>
                                    <div class="skeleton-stock skeleton"></div>
                                </div>
                                <div class="skeleton-btn-add skeleton"></div>
                            </div>
                            @endfor
                        </div>
                        <div style="margin-top:32px;">
                            <div class="skeleton-history-title skeleton"></div>
                            <div class="skeleton-history-grid">
                                @for ($i = 0; $i < 4; $i++)
                                <div class="skeleton-history-card">
                                    <div class="skeleton-history-header">
                                        <div class="skeleton-history-id skeleton"></div>
                                        <div class="skeleton-history-time skeleton"></div>
                                    </div>
                                    <div class="skeleton-history-items skeleton"></div>
                                    <div class="skeleton-history-method skeleton"></div>
                                </div>
                                @endfor
                            </div>
                        </div>
                    </div>

                    <!-- ===== KONTEN ASLI KIRI ===== -->
                    <div id="realLeft" style="display: none;">
                        <!-- MENU PRODUK -->
                        <div class="menu-section">
                            <div class="menu-header-filter">
                                <h2 id="pageTitle">Menu / Coffee</h2>
                                <div>
                                    <div class="menu-categories">
                                        @foreach($categories as $index => $cat)
                                        <span class="category-tab {{ $index == 0 ? 'active' : '' }}" data-cat="{{ $cat->name }}">
                                            {{ $cat->name }}
                                        </span>
                                        @endforeach
                                    </div>
                                    <div class="filter-icon-wrapper">
                                        <div class="filter-icon" id="filterIcon">
                                            <img src="{{ asset('images/filter-kategori.svg') }}" alt="Filter">
                                        </div>
                                        <div id="filterDropdown" class="filter-dropdown">
                                            <div class="filter-dropdown-section">
                                                <div class="filter-dropdown-section-title">Urutkan menurut</div>
                                                <div class="filter-dropdown-item">
                                                    <input type="radio" name="sortBy" id="sortByName" value="name" checked>
                                                    <label for="sortByName">Nama</label>
                                                </div>
                                                <div class="filter-dropdown-item">
                                                    <input type="radio" name="sortBy" id="sortByPrice" value="price">
                                                    <label for="sortByPrice">Harga</label>
                                                </div>
                                            </div>
                                            <div class="filter-dropdown-section">
                                                <div class="filter-dropdown-section-title">Arah pengurutan</div>
                                                <div class="filter-dropdown-item">
                                                    <input type="radio" name="sortOrder" id="sortAsc" value="asc" checked>
                                                    <label for="sortAsc">A ke Z (Termurah dulu)</label>
                                                </div>
                                                <div class="filter-dropdown-item">
                                                    <input type="radio" name="sortOrder" id="sortDesc" value="desc">
                                                    <label for="sortDesc">Z ke A (Termahal dulu)</label>
                                                </div>
                                            </div>
                                            <div class="filter-dropdown-section">
                                                <div class="filter-dropdown-section-title">Tampilan</div>
                                                <div class="filter-dropdown-item">
                                                    <input type="checkbox" id="hideOutOfStock">
                                                    <label for="hideOutOfStock">Sembunyikan produk stok habis</label>
                                                </div>
                                            </div>
                                            <div class="filter-dropdown-footer">
                                                <button id="resetFiltersBtn" class="filter-reset-btn">Reset</button>
                                                <button id="applyFiltersBtn" class="filter-apply-btn">Terapkan</button>
                                            </div>
                                        </div>
                                    </div>                                    
                                </div>
                            </div>
                            <div class="menu-grid" id="menuGrid">
                                @foreach($menus as $menu)
                                @php
                                    $imageName = str_replace(' ', '_', $menu->nama) . '.png';
                                    $isInCart = isset($cart[$menu->id]);
                                    $categoryName = $menu->category ? $menu->category->name : 'Non Coffee';
                                @endphp
                                <div class="menu-card" data-id="{{ $menu->id }}" data-name="{{ $menu->nama }}" data-category="{{ $categoryName }}" data-stok="{{ $menu->stok }}" data-harga="{{ $menu->harga }}">
                                    <img src="{{ asset('images/menu/'.$imageName) }}" alt="{{ $menu->nama }}" class="product-image" onerror="this.src='{{ asset('images/default-product.png') }}'">
                                    <div class="product-name">{{ $menu->nama }}</div>
                                    <div class="price-stock-row">
                                        <span class="product-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                                        <span class="product-stock">{{ $menu->stok }} Item</span>
                                    </div>
                                    <form method="POST" action="{{ url('/cart/add') }}" class="add-to-cart-form">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $menu->id }}">
                                        <input type="hidden" name="nama" value="{{ $menu->nama }}">
                                        <input type="hidden" name="harga" value="{{ $menu->harga }}">
                                        <button type="submit" class="btn-add {{ $isInCart ? 'selected' : '' }}" {{ $isInCart ? 'disabled' : '' }}>
                                            {{ $isInCart ? 'Item di pilih' : 'Tambah item' }}
                                        </button>
                                    </form>
                                </div>
                                @endforeach
                            </div>
                            <div id="noMenuMessage" class="no-menu-message" style="display: none;">
                                <img src="{{ asset('images/not-found-menu.svg') }}" alt="Not found" onerror="this.style.display='none'">
                                <h2>Kategori ini kosong</h2>
                                <p>Menu minuman saat ini belum tersedia. Silakan cek kembali nanti.</p>
                            </div>
                        </div>

                        <!-- RIWAYAT TRANSAKSI -->
                        <div class="history-section">
                            <h3>Riwayat transaksi</h3>
                            <div class="history-grid">
                                @foreach($riwayat as $trx)
                                <div class="history-card">
                                    <div class="history-card-header">
                                        <span class="history-id">{{ $trx->id }}</span>
                                        <span class="history-time">{{ $trx->waktu }}</span>
                                    </div>
                                    <div class="history-card-body">
                                        <div class="history-items">{{ $trx->item_count }} Item</div>
                                    </div>
                                    <div class="history-card-footer">
                                        <span class="history-method {{ $trx->metode == 'Tunai' ? 'method-tunai' : 'method-nontunai' }}">
                                            {{ $trx->metode }}
                                        </span>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: CART SECTION -->
                <div class="dashboard-right" id="dashboardRight" style="position: relative;">
                    <div class="cart-section" id="cartSection">
                        <!-- SKELETON OVERLAY -->
                        <div class="skeleton-cart-overlay" id="skeletonCartOverlay">
                            <div style="padding: 0 4px;">
                                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                                    <div>
                                        <div style="width:80px; height:22px; border-radius:6px;" class="skeleton"></div>
                                        <div style="width:100px; height:14px; border-radius:4px; margin-top:4px;" class="skeleton"></div>
                                    </div>
                                    <div style="width:24px; height:24px; border-radius:50%;" class="skeleton"></div>
                                </div>
                                <div class="skeleton-cart-items">
                                    @for ($i=0; $i<3; $i++)
                                    <div class="skeleton-cart-item">
                                        <div class="skeleton-cart-left">
                                            <div class="skeleton-cart-image skeleton"></div>
                                            <div class="skeleton-cart-info">
                                                <div class="skeleton-cart-name skeleton"></div>
                                                <div class="skeleton-cart-price skeleton"></div>
                                            </div>
                                        </div>
                                        <div class="skeleton-cart-actions">
                                            <div class="skeleton-cart-btn skeleton"></div>
                                            <div class="skeleton-cart-qty skeleton"></div>
                                            <div class="skeleton-cart-btn skeleton"></div>
                                        </div>
                                    </div>
                                    @endfor
                                </div>
                                <div>
                                    <div style="width:120px; height:18px; border-radius:4px;" class="skeleton"></div>
                                    <div class="skeleton-payment-tabs">
                                        <div class="skeleton-payment-tab skeleton"></div>
                                        <div class="skeleton-payment-tab skeleton"></div>
                                        <div class="skeleton-payment-tab skeleton"></div>
                                    </div>
                                </div>
                                <div style="margin:12px 0 16px;">
                                    <div style="width:100px; height:14px; border-radius:4px;" class="skeleton"></div>
                                    <div style="height:44px; border-radius:12px; margin-top:6px;" class="skeleton"></div>
                                </div>
                                <div style="border-top:1px solid #f0f0f0; padding-top:12px;">
                                    <div style="width:150px; height:18px; border-radius:4px; margin-bottom:12px;" class="skeleton"></div>
                                    <div class="skeleton-summary-row">
                                        <div class="skeleton-summary-label skeleton"></div>
                                        <div class="skeleton-summary-value skeleton"></div>
                                    </div>
                                    <div class="skeleton-summary-row">
                                        <div class="skeleton-summary-label skeleton"></div>
                                        <div class="skeleton-summary-value skeleton"></div>
                                    </div>
                                    <div class="skeleton-summary-row">
                                        <div class="skeleton-summary-label skeleton"></div>
                                        <div class="skeleton-summary-value skeleton"></div>
                                    </div>
                                </div>
                                <div class="skeleton-checkout-btn skeleton"></div>
                            </div>
                        </div>

                        <!-- KONTEN ASLI -->
                        <div class="cart-header">
                            <div class="cart-title-group">
                                <h2>Keranjang</h2>
                                <p>Pesanan customer</p>
                            </div>
                            <div class="cart-close">
                                <img src="{{ asset('images/icon/close.svg') }}" alt="Close">
                            </div>
                        </div>

                        <div class="cart-items"></div>

                        <!-- Tipe pembayaran -->
                        <div class="payment-type">
                            <h4>Tipe pembayaran</h4>
                            <div class="payment-tabs">
                                <span class="payment-tab active" data-method="Tunai">Tunai</span>
                                <span class="payment-tab" data-method="QRIS">QRIS</span>
                                <span class="payment-tab" data-method="Transfer">Transfer</span>
                            </div>
                            <input type="hidden" id="selectedPaymentMethod" name="payment_method" value="Tunai">
                        </div>

                        <!-- AREA DINAMIS -->
                        <div class="payment-dynamic-area">
                            <div class="cash-input-row" id="cashInputRow">
                                <label>Uang customers</label>
                                <div class="cash-input-wrapper">
                                    <span>Rp</span>
                                    <input type="number" id="uangCustomer" class="uang-customer" value="0" step="1000">
                                    <span>▼</span>
                                </div>
                            </div>

                            <div class="payment-card-container">
                                <div id="qrisSection" style="display: none;">
                                    <div class="payment-title">Kode QRIS</div>
                                    <div class="qr-card-minimal">
                                        <img src="{{ asset('images/QRIS.png') }}" alt="QR Code" class="qr-code-minimal" onerror="this.src='https://placehold.co/180x180?text=QRIS'">
                                    </div>
                                </div>
                                <div id="transferSection" style="display: none;">
                                    <div class="payment-title">No. Rekening</div>
                                    <div class="payment-card">
                                        <div class="transfer-card-pattern">
                                            <div class="bank-info-row bank-name">Bank Central Asia (BCA)</div>
                                            <div class="bank-info-row bank-account">123 456 7890</div>
                                            <div class="bank-info-row bank-owner">HEPI KOPI</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Ringkasan pembayaran -->
                        <div class="payment-summary" id="paymentSummary">
                            <h3>Ringkasan pembayaran</h3>
                            <div class="summary-row">
                                <span>Total pembayaran</span>
                                <span id="totalBayarSummary">Rp 0</span>
                            </div>
                            <div class="summary-row non-cash-hide" id="uangCustomerRow">
                                <span>Uang customer</span>
                                <span id="uangCustomerSummary">Rp 0</span>
                            </div>
                            <div class="summary-row non-cash-hide" id="uangKembaliRow">
                                <span>Uang kembali</span>
                                <span id="uangKembaliSummary">Rp 0</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total pembayaran</span>
                                <span id="totalBayarTotal">Rp 0</span>
                            </div>
                        </div>

                        <button type="button" class="btn-checkout" id="checkoutBtn">Lanjutkan transaksi</button>
                        <div id="cartMessages"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== FOOTER COPYRIGHT DI SINI ===== -->
        <div class="app-footer">
            <small>Hak Cipta &copy; 2026 Hepi Kopi. All rights reserved.</small>
        </div>
    </div>
</div>

<!-- POPUP ALERT -->
<div id="alertPopup" class="alert-popup-overlay">
    <div class="alert-popup">
        <img src="{{ asset('images/icon/close.svg') }}" alt="close" class="popup-close-icon" id="popupCloseIcon">
        <img id="popupIcon" src="{{ asset('images/icon/sukses.svg') }}" alt="icon" class="popup-icon">
        <div class="popup-title" id="popupTitle">Sukses</div>
        <div class="popup-desc" id="popupDesc">Pesan berhasil</div>
    </div>
</div>

<script>
    window.assetBase = "{{ asset('') }}";
    window.defaultProductImage = "{{ asset('images/default-product.png') }}";

    (function() {
        // ---------- ELEMEN ----------
        const skeletonLeft = document.getElementById('skeletonLeft');
        const realLeft = document.getElementById('realLeft');
        const skeletonOverlay = document.getElementById('skeletonCartOverlay');
        const dashboardRight = document.getElementById('dashboardRight');

        const hasCartItems = {{ count($cart) > 0 ? 'true' : 'false' }};

        // ---------- SKELETON ----------
        function showSkeletons() {
            if (skeletonLeft) skeletonLeft.style.display = 'block';
            if (realLeft) realLeft.style.display = 'none';
            if (hasCartItems && skeletonOverlay) {
                skeletonOverlay.classList.add('active');
            }
            if (dashboardRight) dashboardRight.style.display = 'flex';
        }

        function hideSkeletons() {
            if (skeletonLeft) skeletonLeft.style.display = 'none';
            if (realLeft) realLeft.style.display = 'block';
            if (skeletonOverlay) skeletonOverlay.classList.remove('active');
            initDashboardFunctions();
        }

        if (document.readyState === 'complete') {
            setTimeout(hideSkeletons, 300);
        } else {
            window.addEventListener('load', function() {
                setTimeout(hideSkeletons, 300);
            });
        }
        showSkeletons();

        // ---------- POPUP ALERT ----------
        function showPopupAlert(title, desc, isSuccess = true) {
            const overlay = document.getElementById('alertPopup');
            const icon = document.getElementById('popupIcon');
            const titleEl = document.getElementById('popupTitle');
            const descEl = document.getElementById('popupDesc');

            icon.src = isSuccess 
                ? window.assetBase + 'images/icon/sukses.svg' 
                : window.assetBase + 'images/icon/close.svg';
            titleEl.textContent = title;
            descEl.textContent = desc;

            overlay.classList.add('active');

            clearTimeout(window.popupTimer);
            window.popupTimer = setTimeout(() => {
                overlay.classList.remove('active');
            }, 3000);
        }

        // Event close popup
        document.getElementById('popupCloseBtn').addEventListener('click', function() {
            document.getElementById('alertPopup').classList.remove('active');
            clearTimeout(window.popupTimer);
        });
        document.getElementById('popupCloseIcon').addEventListener('click', function() {
            document.getElementById('alertPopup').classList.remove('active');
            clearTimeout(window.popupTimer);
        });
        document.getElementById('alertPopup').addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('active');
                clearTimeout(window.popupTimer);
            }
        });

        // ---------- FUNGSI DASHBOARD ----------
        function initDashboardFunctions() {
            // SIDEBAR TOGGLE
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('sidebarToggle');
            if (toggleBtn) toggleBtn.addEventListener('click', () => sidebar.classList.toggle('collapsed'));

            // SEARCH & FILTER
            const searchInput = document.getElementById('searchInput');
            let filterState = { sortBy: 'name', sortOrder: 'asc', hideOutOfStock: false };

            function applyAllFilters() {
                const activeTab = document.querySelector('.category-tab.active');
                const activeCategory = activeTab ? activeTab.getAttribute('data-cat') : 'Coffee';
                const query = searchInput ? searchInput.value.toLowerCase() : '';
                const cards = Array.from(document.querySelectorAll('.menu-card'));

                cards.forEach(card => {
                    const cardCategory = card.getAttribute('data-category');
                    const cardName = card.getAttribute('data-name').toLowerCase();
                    const stok = parseInt(card.getAttribute('data-stok'));
                    let show = true;
                    if (cardCategory !== activeCategory) show = false;
                    if (show && query && !cardName.includes(query)) show = false;
                    if (show && filterState.hideOutOfStock && stok === 0) show = false;
                    card.style.display = show ? '' : 'none';
                });

                const sortBy = filterState.sortBy;
                const sortOrder = filterState.sortOrder;
                const menuGrid = document.getElementById('menuGrid');
                let visibleCards = cards.filter(card => card.style.display !== 'none');

                if (sortBy === 'name') {
                    visibleCards.sort((a, b) => {
                        const nameA = a.getAttribute('data-name').toLowerCase();
                        const nameB = b.getAttribute('data-name').toLowerCase();
                        return sortOrder === 'asc' ? nameA.localeCompare(nameB) : nameB.localeCompare(nameA);
                    });
                } else if (sortBy === 'price') {
                    visibleCards.sort((a, b) => {
                        const priceA = parseInt(a.getAttribute('data-harga'));
                        const priceB = parseInt(b.getAttribute('data-harga'));
                        return sortOrder === 'asc' ? priceA - priceB : priceB - priceA;
                    });
                }
                const hiddenCards = cards.filter(card => card.style.display === 'none');
                visibleCards.forEach(card => menuGrid.appendChild(card));
                hiddenCards.forEach(card => menuGrid.appendChild(card));

                const noMenuMessage = document.getElementById('noMenuMessage');
                if (visibleCards.length === 0) {
                    menuGrid.style.display = 'none';
                    noMenuMessage.style.display = 'block';
                } else {
                    menuGrid.style.display = 'grid';
                    noMenuMessage.style.display = 'none';
                }
            }

            function refreshFilters() {
                applyAllFilters();
                const activeTab = document.querySelector('.category-tab.active');
                if (activeTab && document.getElementById('pageTitle')) {
                    const categoryName = activeTab.getAttribute('data-cat');
                    document.getElementById('pageTitle').innerText = `Menu / ${categoryName}`;
                }
            }

            const categoryTabs = document.querySelectorAll('.category-tab');
            function applyCategoryFilter(category) {
                categoryTabs.forEach(tab => {
                    if (tab.getAttribute('data-cat') === category) tab.classList.add('active');
                    else tab.classList.remove('active');
                });
                refreshFilters();
            }
            if (categoryTabs.length) {
                categoryTabs.forEach(tab => {
                    tab.addEventListener('click', function() {
                        applyCategoryFilter(this.getAttribute('data-cat'));
                    });
                });
            }
            const defaultActive = document.querySelector('.category-tab.active');
            applyCategoryFilter(defaultActive ? defaultActive.getAttribute('data-cat') : 'Coffee');

            if (searchInput) searchInput.addEventListener('input', () => refreshFilters());

            // DROPDOWN FILTER
            const filterIcon = document.getElementById('filterIcon');
            const filterDropdown = document.getElementById('filterDropdown');
            const applyBtn = document.getElementById('applyFiltersBtn');
            const resetBtn = document.getElementById('resetFiltersBtn');
            const hideOutOfStockCheck = document.getElementById('hideOutOfStock');

            function syncDropdownToState() {
                document.querySelector(`input[name="sortBy"][value="${filterState.sortBy}"]`).checked = true;
                document.querySelector(`input[name="sortOrder"][value="${filterState.sortOrder}"]`).checked = true;
                hideOutOfStockCheck.checked = filterState.hideOutOfStock;
            }
            function syncStateToDropdown() {
                filterState.sortBy = document.querySelector('input[name="sortBy"]:checked').value;
                filterState.sortOrder = document.querySelector('input[name="sortOrder"]:checked').value;
                filterState.hideOutOfStock = hideOutOfStockCheck.checked;
            }

            if (filterIcon) {
                filterIcon.addEventListener('click', (e) => { e.stopPropagation(); filterDropdown.classList.toggle('show'); });
                document.addEventListener('click', (e) => {
                    if (filterDropdown && !filterDropdown.contains(e.target) && e.target !== filterIcon && !filterIcon.contains(e.target)) {
                        filterDropdown.classList.remove('show');
                    }
                });
            }
            if (applyBtn) applyBtn.addEventListener('click', () => { syncStateToDropdown(); refreshFilters(); filterDropdown.classList.remove('show'); });
            if (resetBtn) resetBtn.addEventListener('click', () => {
                filterState = { sortBy: 'name', sortOrder: 'asc', hideOutOfStock: false };
                syncDropdownToState();
                refreshFilters();
                filterDropdown.classList.remove('show');
            });
            syncDropdownToState();

            // PAYMENT TABS
            const paymentTabs = document.querySelectorAll('.payment-tab');
            const hiddenPaymentInput = document.getElementById('selectedPaymentMethod');
            const cashInputRow = document.getElementById('cashInputRow');
            const qrisSection = document.getElementById('qrisSection');
            const transferSection = document.getElementById('transferSection');
            const paymentSummary = document.getElementById('paymentSummary');

            function updatePaymentUI(method) {
                if (cashInputRow) cashInputRow.style.display = 'none';
                if (qrisSection) qrisSection.style.display = 'none';
                if (transferSection) transferSection.style.display = 'none';

                if (method === 'Tunai') {
                    if (cashInputRow) cashInputRow.style.display = 'block';
                    if (paymentSummary) paymentSummary.classList.remove('non-tunai');
                } else if (method === 'QRIS') {
                    if (qrisSection) qrisSection.style.display = 'block';
                    if (paymentSummary) paymentSummary.classList.add('non-tunai');
                } else if (method === 'Transfer') {
                    if (transferSection) transferSection.style.display = 'block';
                    if (paymentSummary) paymentSummary.classList.add('non-tunai');
                }
            }

            if (paymentTabs.length && hiddenPaymentInput) {
                paymentTabs.forEach(tab => {
                    tab.addEventListener('click', function() {
                        const method = this.getAttribute('data-method');
                        paymentTabs.forEach(t => t.classList.remove('active'));
                        this.classList.add('active');
                        hiddenPaymentInput.value = method;
                        updatePaymentUI(method);
                    });
                });
            }
            updatePaymentUI('Tunai');

            // SPLIT TOGGLE
            const splitToggle = document.getElementById('splitToggle');
            let splitActive = false;
            function updateSplitImages() {
                document.querySelectorAll('.menu-card').forEach(card => {
                    const nameSpan = card.querySelector('.product-name');
                    if (!nameSpan) return;
                    const name = nameSpan.innerText;
                    const imageName = name.replace(/ /g, '_') + '.png';
                    const imageUrl = window.assetBase + 'images/menu/' + imageName;
                    const existingWrapper = card.querySelector('.product-name-wrapper');
                    const existingImg = card.querySelector('.split-image');
                    if (splitActive) {
                        if (!existingWrapper) {
                            const wrapper = document.createElement('div');
                            wrapper.className = 'product-name-wrapper';
                            nameSpan.parentNode.insertBefore(wrapper, nameSpan);
                            wrapper.appendChild(nameSpan);
                            const img = document.createElement('img');
                            img.src = imageUrl;
                            img.className = 'split-image';
                            img.onerror = function() { this.style.display = 'none'; };
                            wrapper.insertBefore(img, nameSpan);
                        }
                    } else {
                        if (existingWrapper) {
                            const parent = existingWrapper.parentNode;
                            const nameSpanInner = existingWrapper.querySelector('.product-name');
                            parent.insertBefore(nameSpanInner, existingWrapper);
                            parent.removeChild(existingWrapper);
                        } else if (existingImg) existingImg.remove();
                    }
                });
            }
            if (splitToggle) splitToggle.addEventListener('click', () => { splitActive = !splitActive; updateSplitImages(); });

            // CART FUNCTIONALITY
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            async function request(url, formData) {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    body: formData
                });
                if (!response.ok) throw new Error('HTTP error ' + response.status);
                return await response.json();
            }

            const cartItemsDiv = document.querySelector('.cart-items');
            const uangCustomer = document.getElementById('uangCustomer');
            // Hilangkan penggunaan messagesDiv, karena pakai popup
            // const messagesDiv = document.getElementById('cartMessages');
            const totalBayarSummary = document.getElementById('totalBayarSummary');
            const uangCustomerSummary = document.getElementById('uangCustomerSummary');
            const uangKembaliSummary = document.getElementById('uangKembaliSummary');
            const totalBayarTotal = document.getElementById('totalBayarTotal');

            function escapeHtml(str) { return str.replace(/[&<>]/g, m => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;' })[m] || m); }

            function attachCartEvents() {
                document.querySelectorAll('.cart-actions .qty-btn').forEach(btn => {
                    btn.removeEventListener('click', quantityClickHandler);
                    btn.addEventListener('click', quantityClickHandler);
                });
            }

            async function quantityClickHandler(e) {
                const btn = e.currentTarget;
                const id = btn.getAttribute('data-id');
                const delta = parseInt(btn.getAttribute('data-delta'));
                const qtySpan = btn.parentElement.querySelector('.qty-num');
                let newQty = parseInt(qtySpan.innerText) + delta;
                if (newQty < 0) newQty = 0;
                const formData = new FormData();
                formData.append('id', id);
                formData.append('jumlah', newQty);
                try {
                    const data = await request('{{ url("/cart/update") }}', formData);
                    if (data.success) updateUI(data.cart, data.total);
                    else showPopupAlert('Gagal', 'Terjadi kesalahan saat memperbarui keranjang.', false);
                } catch (err) { showPopupAlert('Gagal', 'Terjadi kesalahan saat memperbarui keranjang.', false); }
            }

            function updateUI(cart, total) {
                if (Object.keys(cart).length === 0) {
                    cartItemsDiv.innerHTML = '<div class="empty-cart">Keranjang kosong</div>';
                    if (dashboardRight) dashboardRight.style.display = 'none';
                } else {
                    if (dashboardRight) dashboardRight.style.display = 'flex';
                    let html = '';
                    const minusIcon = window.assetBase + 'images/icon/min.svg';
                    const plusIcon = window.assetBase + 'images/icon/plus.svg';
                    for (let id in cart) {
                        const item = cart[id];
                        const imageName = item.nama.replace(/ /g, '_') + '.png';
                        const imageUrl = window.assetBase + 'images/menu/' + imageName;
                        const defaultImg = window.defaultProductImage;
                        html += `
                            <div class="cart-item" data-id="${item.id}">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <img src="${imageUrl}" alt="${escapeHtml(item.nama)}" class="cart-item-image" onerror="this.onerror=null; this.src='${defaultImg}'">
                                    <div class="cart-item-info">
                                        <strong>${escapeHtml(item.nama)}</strong>
                                        <div class="price">Rp ${item.harga.toLocaleString('id-ID')}</div>
                                    </div>
                                </div>
                                <div class="cart-actions">
                                    <button class="qty-btn" data-id="${item.id}" data-delta="-1"><img src="${minusIcon}" alt="minus"></button>
                                    <span class="qty-num">${item.jumlah}</span>
                                    <button class="qty-btn" data-id="${item.id}" data-delta="1"><img src="${plusIcon}" alt="plus"></button>
                                </div>
                            </div>
                        `;
                    }
                    cartItemsDiv.innerHTML = html;
                    attachCartEvents();
                }
                if (totalBayarSummary) totalBayarSummary.innerText = `Rp ${total.toLocaleString('id-ID')}`;
                if (totalBayarTotal) totalBayarTotal.innerText = `Rp ${total.toLocaleString('id-ID')}`;
                let bayar = parseInt(uangCustomer.value) || 0;
                let kembali = bayar - total;
                if (kembali < 0) kembali = 0;
                if (uangCustomerSummary) uangCustomerSummary.innerText = `Rp ${bayar.toLocaleString('id-ID')}`;
                if (uangKembaliSummary) uangKembaliSummary.innerText = `Rp ${kembali.toLocaleString('id-ID')}`;
                document.querySelectorAll('.menu-card').forEach(card => {
                    const id = card.getAttribute('data-id');
                    const btn = card.querySelector('.btn-add');
                    if (!btn) return;
                    if (cart[id]) {
                        btn.innerText = 'Item di pilih';
                        btn.disabled = true;
                        btn.classList.add('selected');
                    } else {
                        btn.innerText = 'Tambah item';
                        btn.disabled = false;
                        btn.classList.remove('selected');
                    }
                });
            }

            document.querySelectorAll('.add-to-cart-form').forEach(form => {
                form.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    const formData = new FormData(form);
                    try {
                        const data = await request(form.action, formData);
                        if (data.success) { 
                            updateUI(data.cart, data.total); 
                            showPopupAlert('Item Ditambahkan', 'Menu berhasil ditambahkan ke keranjang.', true);
                        } else {
                            showPopupAlert('Gagal', 'Gagal menambahkan item ke keranjang.', false);
                        }
                    } catch (err) { showPopupAlert('Gagal', 'Terjadi kesalahan saat menambahkan item.', false); }
                });
            });

            document.querySelectorAll('.menu-card').forEach(card => {
                const idInput = card.querySelector('input[name="id"]');
                if (idInput) card.setAttribute('data-id', idInput.value);
            });

            if (uangCustomer) {
                uangCustomer.addEventListener('input', function() {
                    const total = parseInt(totalBayarSummary.innerText.replace(/\./g, '').replace('Rp ', '')) || 0;
                    const bayar = parseInt(this.value) || 0;
                    const kembali = bayar - total;
                    if (uangCustomerSummary) uangCustomerSummary.innerText = `Rp ${bayar.toLocaleString('id-ID')}`;
                    if (uangKembaliSummary) uangKembaliSummary.innerText = `Rp ${(kembali < 0 ? 0 : kembali).toLocaleString('id-ID')}`;
                });
            }

            const checkoutBtn = document.getElementById('checkoutBtn');
            if (checkoutBtn) {
                checkoutBtn.addEventListener('click', async function() {
                    const formData = new FormData();
                    const paymentMethod = hiddenPaymentInput ? hiddenPaymentInput.value : 'Tunai';
                    formData.append('payment_method', paymentMethod);
                    const uang = paymentMethod === 'Tunai' ? (uangCustomer ? uangCustomer.value : 0) : 0;
                    formData.append('uang_customer', uang);
                    try {
                        const response = await fetch('{{ url("/checkout") }}', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: formData
                        });
                        const data = await response.json();
                        if (data.success) {
                            showPopupAlert('Transaksi Berhasil', 'Pesanan telah diproses. Terima kasih!', true);
                            setTimeout(() => location.reload(), 1500);
                        } else {
                            showPopupAlert('Gagal', data.message || 'Gagal memproses transaksi', false);
                        }
                    } catch (err) { showPopupAlert('Gagal', 'Terjadi kesalahan saat memproses transaksi.', false); }
                });
            }

            const initialCart = {!! json_encode($cart) !!};
            const initialTotal = {{ $total }};
            updateUI(initialCart, initialTotal);
            if (Object.keys(initialCart).length === 0) dashboardRight.style.display = 'none';
            else dashboardRight.style.display = 'flex';

            refreshFilters();
        }
    })();
</script>
@endsection
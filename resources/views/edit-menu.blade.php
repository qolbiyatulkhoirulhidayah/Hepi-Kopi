@extends('layouts.app')

@section('title', 'Kelola menu / Edit menu - HEPI KOPI')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/produk.css') }}">
<style>
    /* Container utama edit menu */
    .edit-menu-container {
        width: 100%;
        max-width: 100%;
        background: white;
        border-radius: 28px;
        padding: 24px 32px;
        margin: 0;
    }
    .back-link {
        display: inline-block;
        margin-bottom: 20px;
        color: #6B7280;
        text-decoration: none;
        font-size: 14px;
    }
    .back-link:hover {
        color: #D10101;
    }
    h1 {
        font-size: 22px;
        font-weight: 700;
        margin: 0 0 24px 0;
        color: #1F2937;
    }
    .preview-area {
        display: flex;
        gap: 40px;
        margin-bottom: 32px;
        flex-wrap: wrap;
        align-items: flex-start;
    }
    .preview-col {
        flex: 0 0 260px;
    }
    .preview-title {
        font-size: 14px;
        font-weight: 600;
        margin: 0 0 12px 0;
        color: #1F2937;
    }
    .produk-card {
        background: white;
        border-radius: 14px;
        padding: 15px;
        box-shadow: inset 0 0 3px rgba(0,0,0,0.25);
        transition: transform 0.2s;
    }
    .produk-card:hover {
        transform: translateY(-4px);
    }
    .card-header {
        display: flex;
        justify-content: flex-end;
    }
    .btn-more {
        background: none;
        border: none;
        cursor: pointer;
        padding: 4px;
        border-radius: 50%;
        transition: background 0.2s;
    }
    .btn-more:hover {
        background: #F3F4F6;
    }
    .btn-more img {
        width: 24px;
        height: 24px;
    }
    .card-gambar {
        display: flex;
        justify-content: center;
        margin: 8px 0;
    }
    .produk-img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 16px;
        display: block;
        margin: 0 auto;
    }
    .card-info-produk {
        text-align: center;
        margin-bottom: 12px;
    }
    .produk-nama {
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 4px;
        color: #1F2937;
    }
    .produk-harga {
        font-size: 12px;
        font-weight: 600;
        color: #D10101;
    }
    .card-footer-produk {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 12px;
    }
    .tag-kategori {
        border-radius: 14px;
        padding: 6px 16px;
        font-size: 12px;
        font-weight: 600;
    }
    .tag-coffee {
        background-color: #594444;
        color: #FFFFFF;
    }
    .tag-noncoffee {
        background-color: #FF9494;
        color: #1B1B1B;
    }
    .produk-stok {
        font-size: 12px;
        font-weight: 500;
        color: #6B7280;
        background: #FFFFFF;
        padding: 4px 12px;
        border-radius: 20px;
    }
    .form-fields {
        flex: 1;
        min-width: 260px;
        overflow-y: auto;
        max-height: calc(100vh - 280px);
        padding-right: 8px;
    }
    .form-fields::-webkit-scrollbar {
        width: 6px;
    }
    .form-fields::-webkit-scrollbar-track {
        background: #F3F4F6;
        border-radius: 10px;
    }
    .form-fields::-webkit-scrollbar-thumb {
        background: #D1D5DB;
        border-radius: 10px;
    }
    .form-fields::-webkit-scrollbar-thumb:hover {
        background: #9CA3AF;
    }
    .media-upload-section {
        margin-bottom: 24px;
    }
    .media-upload-label {
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 8px;
        color: #1F2937;
        display: block;
    }
    .upload-card {
        display: flex;
        gap: 14px;
        padding: 8px 14px;
        border: 1px solid #D9D9D9;
        border-radius: 14px;
        background: white;
        align-items: center;
        cursor: pointer;
        transition: background 0.2s;
    }
    .upload-card:hover {
        background: #F9FAFB;
    }
    .upload-icon-wrapper {
        background: #E9E0E0;
        border-radius: 24px;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .upload-icon-wrapper img {
        width: 24px;
        height: 24px;
    }
    .upload-text {
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .upload-title {
        font-size: 16px;
        font-weight: 700;
        color: #1F2937;
        margin-bottom: 4px;
    }
    .upload-subtitle {
        font-size: 12px;
        color: #6B7280;
    }
    .category-options {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 12px;
    }
    .category-row {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .category-card {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 8px 14px;
        border: 1px solid #D9D9D9;
        border-radius: 14px;
        background: white;
        cursor: pointer;
        transition: all 0.2s;
    }
    .category-card:hover {
        background: #F9FAFB;
    }
    .category-card.active {
        border-color: #059C1D;
        background: #DDF5E1;
    }
    .category-icon-wrapper {
        background: #E9E0E0;
        border-radius: 24px;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .category-icon-wrapper img {
        width: 24px;
        height: 24px;
    }
    .category-name {
        flex: 1;
        font-size: 16px;
        font-weight: 500;
        color: #1F2937;
    }
    .category-delete-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        transition: background 0.2s;
        cursor: pointer;
    }
    .category-delete-icon:hover {
        background: #E5E7EB;
    }
    .category-delete-icon img {
        width: 18px;
        height: 18px;
    }
    .category-edit-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        transition: background 0.2s;
        cursor: pointer;
        flex-shrink: 0;
    }
    .category-edit-icon:hover {
        background: #E5E7EB;
    }
    .category-edit-icon img {
        width: 18px;
        height: 18px;
    }
    .form-group {
        margin-bottom: 24px;
    }
    .form-group label {
        display: block;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 8px;
        color: #1F2937;
    }
    .category-label-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }
    .category-label-row label {
        font-weight: 600;
        font-size: 14px;
        color: #1F2937;
        margin: 0;
    }
    .add-category-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: none;
        border: none;
        cursor: pointer;
        font-size: 13px;
        color: #6B7280;
        padding: 0;
        transition: color 0.2s;
    }
    .add-category-btn:hover {
        color: #D10101;
    }
    .add-category-btn img {
        width: 16px;
        height: 16px;
    }
    .form-group input, .form-group select {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #E5E7EB;
        border-radius: 16px;
        font-size: 14px;
        background: white;
        transition: all 0.2s;
    }
    .form-group input:focus, .form-group select:focus {
        outline: none;
        border-color: #D10101;
        box-shadow: 0 0 0 2px rgba(209,1,1,0.1);
    }
    .status-options {
        display: flex;
        gap: 12px;
    }
    .status-option {
        flex: 1;
        text-align: center;
        padding: 14px 0;
        border-radius: 14px;
        background: white;
        border: 1px solid #D9D9D9;
        cursor: pointer;
        transition: all 0.2s;
        font-weight: 500;
        font-size: 14px;
        color: #1F2937;
    }
    .status-option.active {
        background: #D10101;
        border-color: #D10101;
        color: white;
    }
    .status-option input {
        display: none;
    }
    .radio-group {
        display: none;
    }
    .form-actions {
        display: flex;
        gap: 16px;
        margin-top: 8px;
    }
    .btn-cancel {
        flex: 1;
        background: #F3F4F6;
        color: #1F2937;
        border: none;
        padding: 12px 28px;
        border-radius: 14px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        transition: background 0.2s;
        text-align: center;
        text-decoration: none;
        display: inline-block;
    }
    .btn-cancel:hover {
        background: #E5E7EB;
    }
    .btn-save {
        flex: 1;
        background: #D10101;
        color: white;
        border: none;
        padding: 12px 28px;
        border-radius: 14px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        transition: background 0.2s;
    }
    .btn-save:hover {
        background: #A80000;
    }

    .dashboard-two-columns {
        display: flex;
        gap: 24px;
        align-items: stretch;
    }
    .main-editor {
        flex: 1;
        min-width: 0;
    }
    .category-side-panel {
        width: 0;
        overflow: hidden;
        background: white;
        border-radius: 28px;
        box-shadow: 0 0 10px rgba(0,0,0,0.05);
        transition: width 0.3s ease;
        flex-shrink: 0;
        height: 100%;
    }
    .category-side-panel.open {
        width: 430px;
    }
    .panel-content {
        padding: 24px;
        height: 100%;
        display: flex;
        flex-direction: column;
        gap: 20px;
        overflow-y: auto;
    }
    .panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 24px;
        margin-bottom: 20px;
        background: white;
        flex-shrink: 0;
    }
    .panel-header h2 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
        color: #1F2937;
    }
    .panel-close {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1.5px solid #1B1B1B;
        border-radius: 50%;
        cursor: pointer;
        transition: background 0.2s;
        background: none;
    }
    .panel-close img {
        width: 20px;
        height: 20px;
    }
    .panel-close:hover {
        background: #F3F4F6;
    }
    .panel-body {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 20px;
        overflow-y: auto;
    }
    .panel-footer {
        display: flex;
        gap: 16px;
        padding-top: 20px;
        border-top: 1px solid #F0F0F0;
        flex-shrink: 0;
    }
    .panel-btn {
        flex: 1;
        height: 50px;
        border-radius: 14px;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        border: none;
    }
    .panel-btn.cancel {
        background: #E9E9E9;
        color: #303030;
    }
    .panel-btn.save {
        background: #E60000;
        color: white;
        font-weight: 600;
    }
    .color-list {
        display: flex;
        flex-direction: row;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        margin-top: 8px;
    }
    .color-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        background-color: #EDEDED;
    }
    .color-circle.selected {
        box-shadow: 0 0 0 2px white, 0 0 0 4px #6B5252;
    }
    .color-circle .check-icon {
        display: none;
        width: 18px;
        height: 18px;
        background: white;
        mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='20 6 9 17 4 12'%3E%3C/polyline%3E%3C/svg%3E") no-repeat center;
        background-color: white;
    }
    .color-circle.selected .check-icon {
        display: block;
    }
    .color-circle.add-color {
        font-size: 0;
        background-color: #EDEDED;
    }
    .color-circle.add-color img {
        width: 20px;
        height: 20px;
    }

    /* Preview warna di panel */
    .color-preview {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        border: 1px solid #ccc;
        margin-left: 16px;
        flex-shrink: 0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .color-select-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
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
        .edit-menu-container {
            padding: 16px;
        }
        .preview-col {
            flex: 0 0 100%;
            text-align: center;
        }
        .form-fields {
            width: 100%;
            max-height: calc(100vh - 240px);
        }
        .upload-card, .category-card {
            padding: 8px 12px;
        }
        .upload-icon-wrapper, .category-icon-wrapper {
            width: 40px;
            height: 40px;
        }
        .upload-icon-wrapper img, .category-icon-wrapper img {
            width: 20px;
            height: 20px;
        }
        .upload-title, .category-name {
            font-size: 14px;
        }
        .upload-subtitle {
            font-size: 11px;
        }
        .category-row {
            gap: 8px;
        }
        .category-edit-icon, .category-delete-icon {
            width: 28px;
            height: 28px;
        }
        .category-edit-icon img, .category-delete-icon img {
            width: 16px;
            height: 16px;
        }
        .category-side-panel.open {
            width: 100%;
        }
        .dashboard-two-columns {
            flex-direction: column;
        }
        .color-list {
            gap: 8px;
        }
        .color-circle {
            width: 32px;
            height: 32px;
        }
        .panel-header {
            padding: 8px 16px;
        }
        .panel-header h2 {
            font-size: 16px;
        }
        .panel-close {
            width: 32px;
            height: 32px;
        }
        .panel-close img {
            width: 16px;
            height: 16px;
        }
        .color-preview {
            width: 40px;
            height: 40px;
        }
    }
</style>
@endpush

@section('content')
<div class="dashboard-wrapper">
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
        <div class="sidebar-logout"><a href="{{ url('/logout') }}">Log out</a></div>
        <div class="sidebar-footer"><small>Hak Cipta © 2026 Hepi Kopi</small></div>
    </div>

    <div class="main-content" id="mainContent">
        <div class="top-bar">
            <div class="left-group">
                <div class="search-wrapper">
                    <img src="{{ asset('images/search.svg') }}" alt="search" class="search-icon">
                    <input type="text" id="searchInput" placeholder="Cari menu..." class="search-input" style="display: none;">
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

        <div class="dashboard-container">
            <div class="dashboard-two-columns">
                <div class="main-editor">
                    <div class="edit-menu-container">
                        <a href="{{ url('/kelola-menu') }}" class="back-link">← Kembali ke Kelola menu</a>
                        <h1>Kelola menu / Edit menu</h1>

                        <form action="{{ route('kelola.menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data" id="editMenuForm">
                            @csrf
                            @method('PUT')

                            <div class="preview-area">
                                <div class="preview-col">
                                    <div class="preview-title">Preview menu</div>
                                    <div id="previewCard" class="produk-card">
                                        <div class="card-header">
                                            <button class="btn-more" type="button" disabled style="opacity:0.5;">
                                                <img src="{{ asset('images/more.svg') }}" alt="more">
                                            </button>
                                        </div>
                                        <div class="card-gambar">
                                            @php
                                                $imagePath = 'images/menu/'.str_replace(' ', '_', $menu->nama).'.png';
                                            @endphp
                                            <img id="previewImage" src="{{ asset($imagePath) }}" alt="{{ $menu->nama }}" class="produk-img" onerror="this.src='{{ asset('images/default-product.png') }}'">
                                        </div>
                                        <div class="card-info-produk">
                                            <div id="previewNama" class="produk-nama">{{ $menu->nama }}</div>
                                            <div id="previewHarga" class="produk-harga">Rp {{ number_format($menu->harga, 0, ',', '.') }}</div>
                                        </div>
                                        <div class="card-footer-produk">
                                            <span id="previewKategori" class="tag-kategori tag-coffee">
                                                {{ $menu->category->name ?? 'Kategori' }}
                                            </span>
                                            <span id="previewStok" class="produk-stok">{{ $menu->stok }} stok</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-fields">
                                    <div class="media-upload-section">
                                        <div class="media-upload-label">Media</div>
                                        <div class="upload-card" id="triggerFileUpload">
                                            <div class="upload-icon-wrapper">
                                                <img src="{{ asset('images/icon/add_image.svg') }}" alt="Add image">
                                            </div>
                                            <div class="upload-text">
                                                <div class="upload-title">Add image</div>
                                                <div class="upload-subtitle">Add media for this product</div>
                                            </div>
                                        </div>
                                        <input type="file" name="gambar" id="fileUploadInput" accept="image/png" style="display: none;">
                                    </div>

                                    <div class="form-group">
                                        <label>Product title</label>
                                        <input type="text" name="nama" id="inputNama" value="{{ old('nama', $menu->nama) }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Stock</label>
                                        <input type="number" name="stok" id="inputStok" value="{{ old('stok', $menu->stok) }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Price</label>
                                        <input type="number" name="harga" id="inputHarga" value="{{ old('harga', $menu->harga) }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Status</label>
                                        <div class="status-options">
                                            <div class="status-option {{ $menu->is_active ? 'active' : '' }}" data-value="1">
                                                Active
                                                <input type="radio" name="is_active" value="1" {{ $menu->is_active ? 'checked' : '' }}>
                                            </div>
                                            <div class="status-option {{ !$menu->is_active ? 'active' : '' }}" data-value="0">
                                                Inactive
                                                <input type="radio" name="is_active" value="0" {{ !$menu->is_active ? 'checked' : '' }}>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="category-label-row">
                                            <label>Category</label>
                                            <button type="button" class="add-category-btn" id="addCategoryBtn">
                                                <img src="{{ asset('images/icon/plus.svg') }}" alt="Add">
                                                Add category
                                            </button>
                                        </div>
                                        <div class="category-options" id="categoryOptionsContainer">
                                            @foreach($categories as $cat)
                                            <div class="category-row" data-id="{{ $cat->id }}">
                                                <div class="category-card {{ $menu->category_id == $cat->id ? 'active' : '' }}" data-id="{{ $cat->id }}" data-color="{{ $cat->color }}">
                                                    <div class="category-icon-wrapper" style="background-color: {{ $cat->color }};">
                                                        <img src="{{ asset('images/icon/icon_kategori.svg') }}" alt="{{ $cat->name }}">
                                                    </div>
                                                    <div class="category-name">{{ $cat->name }}</div>
                                                    <div class="category-delete-icon" data-id="{{ $cat->id }}">
                                                        <img src="{{ asset('images/icon/minus.svg') }}" alt="Delete">
                                                    </div>
                                                </div>
                                                <div class="category-edit-icon" data-id="{{ $cat->id }}">
                                                    <img src="{{ asset('images/icon/edit.svg') }}" alt="Edit">
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                        <input type="hidden" name="category_id" id="categoryIdInput" value="{{ $menu->category_id }}">
                                    </div>

                                    <div class="form-actions">
                                        <a href="{{ url('/kelola-menu') }}" class="btn-cancel">Cancel</a>
                                        <button type="submit" class="btn-save">Simpan perubahan</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div id="categorySidePanel" class="category-side-panel">
                    <div class="panel-content">
                        <div class="panel-header">
                            <h2 id="panelTitle">Create category</h2>
                            <button class="panel-close" id="closePanelBtn">
                                <img src="{{ asset('images/icon/close.svg') }}" alt="Close">
                            </button>
                        </div>
                        <div class="panel-body">
                            <div class="form-group">
                                <label>Category title</label>
                                <input type="text" id="categoryNameInput" placeholder="Category name" value="">
                            </div>
                            <div class="form-group">
                                <label>Choose color</label>
                                <div class="color-select-row">
                                    <div class="color-list" id="colorList"></div>
                                    <div id="colorPreview" class="color-preview" style="background-color: #6B5252;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="panel-footer">
                            <button id="panelCancelBtn" class="panel-btn cancel">Cancel</button>
                            <button id="panelSaveBtn" class="panel-btn save">Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL KONFIRMASI -->
<div id="confirmModal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-header">
            <h3 id="modalTitle">Hapus kategori</h3>
        </div>
        <div class="modal-body">
            <p id="modalMessage">Apakah Anda yakin ingin menghapus kategori ini?</p>
        </div>
        <div class="modal-footer">
            <button class="modal-btn cancel" id="modalCancelBtn">Batal</button>
            <button class="modal-btn delete" id="modalConfirmBtn">Hapus</button>
        </div>
    </div>
</div>

<script>
    (function() {
        if (typeof window.assetBase === 'undefined') {
            window.assetBase = "{{ asset('') }}";
        }

        // ========== CUSTOM MODAL (dengan tombol dinamis) ==========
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

        // ========== REAL-TIME PREVIEW ==========
        const inputNama = document.getElementById('inputNama');
        const inputStok = document.getElementById('inputStok');
        const inputHarga = document.getElementById('inputHarga');
        const previewNama = document.getElementById('previewNama');
        const previewHarga = document.getElementById('previewHarga');
        const previewStok = document.getElementById('previewStok');
        const previewImage = document.getElementById('previewImage');
        const categoryIdInput = document.getElementById('categoryIdInput');
        const previewKategoriSpan = document.getElementById('previewKategori');

        // ========== DIRTY FORM DETECTION ==========
        const form = document.getElementById('editMenuForm');
        const backLink = document.querySelector('.back-link');
        const cancelBtn = document.querySelector('.btn-cancel');

        let isSubmitting = false; // <-- TAMBAHKAN INI

        // Simpan nilai awal form
        let initialFormValues = {
            nama: inputNama.value,
            stok: inputStok.value,
            harga: inputHarga.value,
            is_active: document.querySelector('input[name="is_active"]:checked')?.value || '1',
            category_id: categoryIdInput.value
        };

        function isFormDirty() {
            const currentIsActive = document.querySelector('input[name="is_active"]:checked')?.value || '1';
            return (
                inputNama.value !== initialFormValues.nama ||
                inputStok.value !== initialFormValues.stok ||
                inputHarga.value !== initialFormValues.harga ||
                currentIsActive !== initialFormValues.is_active ||
                categoryIdInput.value !== initialFormValues.category_id
            );
        }

        function confirmLeave(callback) {
            if (isFormDirty()) {
                showConfirmDialog(
                    'Perubahan belum disimpan',
                    'Anda memiliki perubahan yang belum disimpan. Yakin ingin meninggalkan halaman ini?',
                    () => { if (callback) callback(); },
                    'Lanjutkan'
                );
            } else {
                if (callback) callback();
            }
        }

        // Intercept back link
        if (backLink) {
            backLink.addEventListener('click', (e) => {
                e.preventDefault();
                confirmLeave(() => {
                    window.location.href = backLink.href;
                });
            });
        }

        // Intercept cancel button (btn-cancel)
        if (cancelBtn && cancelBtn.tagName === 'A') {
            cancelBtn.addEventListener('click', (e) => {
                e.preventDefault();
                confirmLeave(() => {
                    window.location.href = cancelBtn.href;
                });
            });
        }

        // Tandai bahwa form sedang disubmit
        form.addEventListener('submit', function() {
            isSubmitting = true;
        });

        // Intercept browser/tab close
        window.addEventListener('beforeunload', (e) => {
            if (isFormDirty() && !isSubmitting) {
                e.preventDefault();
                e.returnValue = '';
            }
        });

        function updatePreview() {
            previewNama.innerText = inputNama.value;
            previewStok.innerText = inputStok.value + ' stok';
            const harga = parseInt(inputHarga.value) || 0;
            previewHarga.innerText = 'Rp ' + harga.toLocaleString('id-ID');
            const selectedCard = document.querySelector('.category-card.active');
            if (selectedCard) {
                const catName = selectedCard.querySelector('.category-name').innerText;
                previewKategoriSpan.innerText = catName;
                const catColor = selectedCard.getAttribute('data-color');
                previewKategoriSpan.style.backgroundColor = catColor;
                previewKategoriSpan.style.color = '#fff';
            } else {
                previewKategoriSpan.innerText = 'Kategori';
            }
        }

        inputNama.addEventListener('input', updatePreview);
        inputStok.addEventListener('input', updatePreview);
        inputHarga.addEventListener('input', updatePreview);

        // ========== STATUS BUTTONS ==========
        const statusOptions = document.querySelectorAll('.status-option');
        const radioActive = document.querySelector('input[name="is_active"][value="1"]');
        const radioInactive = document.querySelector('input[name="is_active"][value="0"]');
        function setActiveStatus(value) {
            statusOptions.forEach(opt => {
                if (opt.getAttribute('data-value') === value) opt.classList.add('active');
                else opt.classList.remove('active');
            });
            if (value === '1') radioActive.checked = true;
            else radioInactive.checked = true;
        }
        statusOptions.forEach(opt => {
            opt.addEventListener('click', () => setActiveStatus(opt.getAttribute('data-value')));
        });

        // ========== FILE UPLOAD ==========
        document.getElementById('triggerFileUpload').addEventListener('click', () => {
            document.getElementById('fileUploadInput').click();
        });
        document.getElementById('fileUploadInput').addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                const reader = new FileReader();
                reader.onload = (event) => { previewImage.src = event.target.result; };
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        // ========== CATEGORY SELECTION ==========
        const categoryOptionsContainer = document.getElementById('categoryOptionsContainer');

        function setActiveCategory(catId) {
            const allCards = document.querySelectorAll('.category-card');
            allCards.forEach(card => {
                if (card.getAttribute('data-id') == catId) {
                    card.classList.add('active');
                } else {
                    card.classList.remove('active');
                }
            });
            categoryIdInput.value = catId;
            updatePreview();
        }

        categoryOptionsContainer.addEventListener('click', (e) => {
            const card = e.target.closest('.category-card');
            if (!card) return;
            if (e.target.closest('.category-delete-icon')) return;
            const catId = card.getAttribute('data-id');
            setActiveCategory(catId);
        });

        // ========== DELETE CATEGORY (dengan custom modal) ==========
        categoryOptionsContainer.addEventListener('click', (e) => {
            const deleteBtn = e.target.closest('.category-delete-icon');
            if (!deleteBtn) return;
            e.stopPropagation();
            const row = deleteBtn.closest('.category-row');
            const catId = deleteBtn.getAttribute('data-id');
            const catName = row.querySelector('.category-name').innerText;

            showConfirmDialog(
                'Hapus kategori',
                `Apakah Anda yakin ingin menghapus kategori "${catName}"? Kategori yang sedang digunakan tidak bisa dihapus.`,
                () => {
                    fetch(`/categories/${catId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success || data.message) {
                            row.remove();
                            if (categoryIdInput.value == catId) {
                                const firstCard = document.querySelector('.category-card');
                                if (firstCard) {
                                    setActiveCategory(firstCard.getAttribute('data-id'));
                                } else {
                                    categoryIdInput.value = '';
                                    updatePreview();
                                }
                            }
                        } else if (data.error) {
                            alert('Gagal menghapus: ' + data.error);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat menghapus kategori.');
                    });
                }
            );
        });

        // ========== EDIT CATEGORY (buka panel) ==========
        categoryOptionsContainer.addEventListener('click', (e) => {
            const editBtn = e.target.closest('.category-edit-icon');
            if (!editBtn) return;
            e.stopPropagation();
            const row = editBtn.closest('.category-row');
            const card = row.querySelector('.category-card');
            const catId = card.getAttribute('data-id');
            const currentName = card.querySelector('.category-name').innerText;
            const currentColor = card.getAttribute('data-color') || '#6B5252';
            openEditPanel(catId, currentName, currentColor);
        });

        // ========== SIDE PANEL KATEGORI (AJAX) ==========
        const sidePanel = document.getElementById('categorySidePanel');
        const panelTitle = document.getElementById('panelTitle');
        const categoryNameInput = document.getElementById('categoryNameInput');
        const colorListContainer = document.getElementById('colorList');
        const panelCancelBtn = document.getElementById('panelCancelBtn');
        const panelSaveBtn = document.getElementById('panelSaveBtn');
        const closePanelBtn = document.getElementById('closePanelBtn');

        const colorPalette = [
            '#6B5252', '#933535', '#C81034', '#8D4AB8',
            '#B74BFF', '#FF5555', '#F6C66A', '#C7D92B'
        ];

        let currentMode = 'add';
        let currentEditingId = null;
        let selectedColor = colorPalette[0];

        function renderColorOptions(selected) {
            colorListContainer.innerHTML = '';
            const addBtn = document.createElement('div');
            addBtn.className = 'color-circle add-color';
            const plusImg = document.createElement('img');
            plusImg.src = window.assetBase + 'images/icon/plus.svg';
            plusImg.alt = 'Add';
            addBtn.appendChild(plusImg);
            addBtn.addEventListener('click', () => {
                console.log('Fitur tambah warna akan datang');
            });
            colorListContainer.appendChild(addBtn);
            colorPalette.forEach(color => {
                const circle = document.createElement('div');
                circle.className = 'color-circle';
                circle.style.backgroundColor = color;
                if (color === selected) circle.classList.add('selected');
                const checkIcon = document.createElement('div');
                checkIcon.className = 'check-icon';
                circle.appendChild(checkIcon);
                circle.addEventListener('click', () => {
                    document.querySelectorAll('.color-circle').forEach(c => c.classList.remove('selected'));
                    circle.classList.add('selected');
                    selectedColor = color;
                    // Update preview swatch
                    const previewDiv = document.getElementById('colorPreview');
                    if (previewDiv) previewDiv.style.backgroundColor = color;
                });
                colorListContainer.appendChild(circle);
            });
        }

        function openPanel() {
            sidePanel.classList.add('open');
        }

        function closePanel() {
            sidePanel.classList.remove('open');
            currentEditingId = null;
            currentMode = 'add';
        }

        function openAddPanel() {
            currentMode = 'add';
            panelTitle.innerText = 'Create category';
            categoryNameInput.value = '';
            selectedColor = colorPalette[0];
            renderColorOptions(selectedColor);
            const previewDiv = document.getElementById('colorPreview');
            if (previewDiv) previewDiv.style.backgroundColor = selectedColor;
            panelCancelBtn.innerText = 'Cancel';
            openPanel();
        }

        function openEditPanel(id, currentName, currentColor) {
            currentMode = 'edit';
            currentEditingId = id;
            panelTitle.innerText = 'Edit category';
            categoryNameInput.value = currentName;
            selectedColor = currentColor;
            renderColorOptions(selectedColor);
            const previewDiv = document.getElementById('colorPreview');
            if (previewDiv) previewDiv.style.backgroundColor = currentColor;
            panelCancelBtn.innerText = 'Hapus';
            openPanel();
        }

        function saveCategory() {
            const newName = categoryNameInput.value.trim();
            if (!newName) {
                alert('Nama kategori tidak boleh kosong');
                return;
            }
            if (currentMode === 'add') {
                fetch('/categories', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        name: newName,
                        color: selectedColor
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.id) {
                        const newRow = document.createElement('div');
                        newRow.className = 'category-row';
                        newRow.setAttribute('data-id', data.id);
                        newRow.innerHTML = `
                            <div class="category-card" data-id="${data.id}" data-color="${data.color}">
                                <div class="category-icon-wrapper" style="background-color: ${data.color};">
                                    <img src="${window.assetBase}images/icon/icon_kategori.svg" alt="Category">
                                </div>
                                <div class="category-name">${escapeHtml(data.name)}</div>
                                <div class="category-delete-icon" data-id="${data.id}">
                                    <img src="${window.assetBase}images/icon/minus.svg" alt="Delete">
                                </div>
                            </div>
                            <div class="category-edit-icon" data-id="${data.id}">
                                <img src="${window.assetBase}images/icon/edit.svg" alt="Edit">
                            </div>
                        `;
                        categoryOptionsContainer.appendChild(newRow);
                    } else {
                        alert('Gagal menambahkan kategori: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menambahkan kategori.');
                });
            } else if (currentMode === 'edit' && currentEditingId) {
                fetch(`/categories/${currentEditingId}`, {
                    method: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        name: newName,
                        color: selectedColor
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const card = document.querySelector(`.category-card[data-id="${currentEditingId}"]`);
                        if (card) {
                            card.querySelector('.category-name').innerText = newName;
                            card.setAttribute('data-color', selectedColor);
                            const iconWrapper = card.querySelector('.category-icon-wrapper');
                            if (iconWrapper) iconWrapper.style.backgroundColor = selectedColor;
                        }
                        if (categoryIdInput.value == currentEditingId) {
                            updatePreview();
                        }
                    } else {
                        alert('Gagal memperbarui kategori: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat memperbarui kategori.');
                });
            }
            closePanel();
        }

        function escapeHtml(str) {
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }

        closePanelBtn.addEventListener('click', closePanel);

        // Tombol "Hapus" di panel edit (menggunakan modal custom)
        panelCancelBtn.addEventListener('click', () => {
            if (currentMode === 'edit' && currentEditingId) {
                showConfirmDialog(
                    'Hapus kategori',
                    `Apakah Anda yakin ingin menghapus kategori "${categoryNameInput.value}"?`,
                    () => {
                        fetch(`/categories/${currentEditingId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success || data.message) {
                                const row = document.querySelector(`.category-row[data-id="${currentEditingId}"]`);
                                if (row) row.remove();
                                if (categoryIdInput.value == currentEditingId) {
                                    const firstCard = document.querySelector('.category-card');
                                    if (firstCard) {
                                        setActiveCategory(firstCard.getAttribute('data-id'));
                                    } else {
                                        categoryIdInput.value = '';
                                        updatePreview();
                                    }
                                }
                            } else if (data.error) {
                                alert('Gagal menghapus: ' + data.error);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Terjadi kesalahan saat menghapus kategori.');
                        });
                    }
                );
            }
            closePanel();
        });

        panelSaveBtn.addEventListener('click', saveCategory);
        document.getElementById('addCategoryBtn').addEventListener('click', openAddPanel);

        const initialCatId = categoryIdInput.value;
        if (initialCatId) {
            setActiveCategory(initialCatId);
        } else {
            updatePreview();
        }
    })();
</script>
@endsection
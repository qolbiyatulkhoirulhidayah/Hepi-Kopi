@extends('layouts.app')

@section('title', 'Kelola karyawan / Tambah karyawan - HEPI KOPI')

@push('styles')
<link rel="stylesheet" href="{{ secure_asset('css/dashboard.css') }}">
<style>
    .edit-karyawan-container {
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
    .karyawan-card-preview {
        background: white;
        border-radius: 24px;
        padding: 24px 20px;
        box-shadow: inset 0 0 3px rgba(0,0,0,0.25);
        text-align: center;
        transition: transform 0.2s;
    }
    .karyawan-card-preview:hover {
        transform: translateY(-4px);
    }
    .preview-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        margin: 0 auto 16px;
        border: 3px solid #1900FF;
        display: block;
    }
    .preview-name {
        font-size: 18px;
        font-weight: 700;
        color: #1F2937;
        margin-bottom: 4px;
    }
    .preview-role {
        font-size: 14px;
        color: #6B7280;
        margin-bottom: 12px;
    }
    .preview-status {
        display: inline-block;
        background: #EEEAF9;
        border-radius: 40px;
        padding: 6px 16px;
        font-size: 12px;
        font-weight: 600;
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
    .form-group input,
    .form-group select {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #E5E7EB;
        border-radius: 16px;
        font-size: 14px;
        background: white;
        transition: all 0.2s;
    }
    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #D10101;
        box-shadow: 0 0 0 2px rgba(209,1,1,0.1);
    }
    .upload-avatar-section {
        margin-bottom: 24px;
    }
    .upload-avatar-label {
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
    @media (max-width: 768px) {
        .edit-karyawan-container {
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
        .dashboard-two-columns {
            flex-direction: column;
        }
        .preview-avatar {
            width: 100px;
            height: 100px;
        }
    }
</style>
@endpush

@section('content')
<div class="dashboard-wrapper">
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-header-inner">
                <img src="{{ secure_asset('images/logo.png') }}" alt="HEPI KOPI" class="sidebar-logo">
                <button id="splitToggle" class="split-sidebar-toggle">
                    <img src="{{ secure_asset('images/split.svg') }}" alt="Split">
                </button>
            </div>
        </div>
        <ul class="sidebar-menu">
            <li><a href="{{ secure_url('/dashboard') }}">Dashboard</a></li>

            @if(session('user.role') == 'owner')
                <li><a href="{{ secure_url('/kelola-menu') }}">Kelola menu</a></li>
                <li><a href="{{ secure_url('/kelola-karyawan') }}" class="active">Kelola karyawan</a></li>
                <li><a href="{{ secure_url('/laporan-transaksi') }}">Laporan transaksi</a></li>
                <li><a href="{{ secure_url('/pengaturan') }}">Pengaturan</a></li>
            @else
                <li><a href="{{ secure_url('/kelola-menu') }}">Lihat menu</a></li>
                <li><a href="{{ secure_url('/laporan-transaksi') }}">Laporan transaksi</a></li>
            @endif
        </ul>
        <div class="sidebar-logout"><a href="{{ secure_url('/logout') }}">Log out</a></div>
        <div class="sidebar-footer"><small>Hak Cipta © 2026 Hepi Kopi</small></div>
    </div>

    <div class="main-content" id="mainContent">
        <div class="top-bar">
            <div class="left-group">
                <div class="search-wrapper">
                    <img src="{{ secure_asset('images/search.svg') }}" alt="search" class="search-icon">
                    <input type="text" id="searchInput" placeholder="Cari..." class="search-input" style="display: none;">
                </div>
                <div class="bell-icon">
                    <img src="{{ secure_asset('images/bell.svg') }}" alt="Notifications">
                </div>
            </div>
            <div class="profile-info">
                <div class="profile-text">
                    <span class="user-name">{{ session('user.nama') ?? 'Chavira Veliby' }}</span>
                    <span class="user-role">{{ session('user.role') == 'owner' ? 'Owner' : 'Kasir' }}</span>
                </div>
                <div class="profile-icon">
                    <img src="{{ secure_asset('images/default-avatar.png') }}" alt="Profil">
                </div>
            </div>
        </div>

        <div class="dashboard-container">
            <div class="dashboard-two-columns">
                <div class="main-editor">
                    <div class="edit-karyawan-container">
                        <a href="{{ secure_url('/kelola-karyawan') }}" class="back-link">← Kembali ke Kelola karyawan</a>
                        <h1>Tambah karyawan</h1>

                        <form action="{{ route('karyawan.store') }}" method="POST" enctype="multipart/form-data" id="createKaryawanForm">
                            @csrf

                            <div class="preview-area">
                                <div class="preview-col">
                                    <div class="preview-title">Preview karyawan</div>
                                    <div id="previewCard" class="karyawan-card-preview">
                                        <img id="previewAvatar" src="{{ secure_asset('images/default-avatar.png') }}" alt="Preview" class="preview-avatar">
                                        <div id="previewName" class="preview-name">-</div>
                                        <div id="previewRole" class="preview-role">Karyawan</div>
                                        <span id="previewStatus" class="preview-status">Aktif</span>
                                    </div>
                                </div>

                                <div class="form-fields">
                                    <div class="upload-avatar-section">
                                        <div class="upload-avatar-label">Foto profil (opsional)</div>
                                        <div class="upload-card" id="triggerFileUpload">
                                            <div class="upload-icon-wrapper">
                                                <img src="{{ secure_asset('images/icon/add_image.svg') }}" alt="Upload">
                                            </div>
                                            <div class="upload-text">
                                                <div class="upload-title">Upload foto</div>
                                                <div class="upload-subtitle">Upload foto profil karyawan</div>
                                            </div>
                                        </div>
                                        <input type="file" name="avatar" id="fileUploadInput" accept="image/*" style="display: none;">
                                    </div>

                                    <div class="form-group">
                                        <label>Nama lengkap <span style="color:red;">*</span></label>
                                        <input type="text" name="nama" id="inputNama" placeholder="Masukkan nama lengkap karyawan" required>
                                    </div>

                                    <div class="form-group">
                                        <label>PIN <span style="color:red;">*</span></label>
                                        <input type="text" name="pin" id="inputPin" placeholder="Masukkan PIN (hanya angka)" required inputmode="numeric" pattern="[0-9]*" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                    </div>

                                    <div class="form-group">
                                        <label>Role <span style="color:red;">*</span></label>
                                        <select name="role" id="inputRole" required>
                                            <option value="kasir" selected>Kasir</option>
                                            <option value="owner">Owner</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Status <span style="color:red;">*</span></label>
                                        <select name="status" id="inputStatus" required>
                                            <option value="aktif" selected>Aktif</option>
                                            <option value="tidak aktif">Tidak Aktif</option>
                                        </select>
                                    </div>

                                    <div class="form-actions">
                                        <a href="{{ secure_url('/kelola-karyawan') }}" class="btn-cancel">Cancel</a>
                                        <button type="submit" class="btn-save">Tambah karyawan</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div style="width: 0; flex: 0;"></div>
            </div>
        </div>
    </div>
</div>

<script>
    (function() {
        // MODAL
        const modalOverlay = document.getElementById('confirmModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalMessage = document.getElementById('modalMessage');
        const modalCancelBtn = document.getElementById('modalCancelBtn');
        const modalConfirmBtn = document.getElementById('modalConfirmBtn');
        let currentConfirmCallback = null;

        function showConfirmDialog(title, message, onConfirm, confirmButtonText = 'Lanjutkan') {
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

        // PREVIEW
        const inputNama = document.getElementById('inputNama');
        const inputRole = document.getElementById('inputRole');
        const inputStatus = document.getElementById('inputStatus');
        const previewName = document.getElementById('previewName');
        const previewRole = document.getElementById('previewRole');
        const previewStatus = document.getElementById('previewStatus');
        const previewAvatar = document.getElementById('previewAvatar');

        function updatePreview() {
            previewName.innerText = inputNama.value || '-';
            const roleText = inputRole.value === 'owner' ? 'Owner' : 'Karyawan';
            previewRole.innerText = roleText;
            previewStatus.innerText = inputStatus.value || 'Aktif';
        }
        inputNama.addEventListener('input', updatePreview);
        inputRole.addEventListener('change', updatePreview);
        inputStatus.addEventListener('change', updatePreview);
        updatePreview();

        // UPLOAD
        document.getElementById('triggerFileUpload').addEventListener('click', () => {
            document.getElementById('fileUploadInput').click();
        });
        document.getElementById('fileUploadInput').addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                const reader = new FileReader();
                reader.onload = (event) => {
                    previewAvatar.src = event.target.result;
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        // DIRTY FORM
        const form = document.getElementById('createKaryawanForm');
        const backLink = document.querySelector('.back-link');
        const cancelBtn = document.querySelector('.btn-cancel');
        let initialFormValues = {
            nama: inputNama.value,
            role: inputRole.value,
            status: inputStatus.value,
        };
        function isFormDirty() {
            return (
                inputNama.value !== initialFormValues.nama ||
                inputRole.value !== initialFormValues.role ||
                inputStatus.value !== initialFormValues.status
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
        if (backLink) {
            backLink.addEventListener('click', (e) => {
                e.preventDefault();
                confirmLeave(() => {
                    window.location.href = backLink.href;
                });
            });
        }
        if (cancelBtn && cancelBtn.tagName === 'A') {
            cancelBtn.addEventListener('click', (e) => {
                e.preventDefault();
                confirmLeave(() => {
                    window.location.href = cancelBtn.href;
                });
            });
        }
        window.addEventListener('beforeunload', (e) => {
            if (isFormDirty()) {
                e.preventDefault();
                e.returnValue = '';
            }
        });

        // SIDEBAR TOGGLE
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('splitToggle');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('collapsed');
            });
        }
    })();
</script>
@endsection
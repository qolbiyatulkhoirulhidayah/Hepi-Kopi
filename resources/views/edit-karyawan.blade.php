@extends('layouts.app')

@section('title', 'Kelola karyawan / Edit karyawan - HEPI KOPI')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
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
        font-size: 16px;
        font-weight: 600;
        margin: 0 0 12px 0;
        color: #1F2937;
    }
    .karyawan-card-preview {
        background: white;
        border-radius: 14px;
        padding: 24px 20px;
        box-shadow: inset 0 0 3px rgba(0,0,0,0.25);
        text-align: center;
        transition: transform 0.2s;
    }
    .karyawan-card-preview:hover {
        background: #F9FAFB;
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
        font-size: 16px;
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

    /* ===== TOMBOL ROLE (sama seperti sebelumnya) ===== */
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

    /* ===== TOGGLE SWITCH UNTUK STATUS (diperbaiki) ===== */
    .status-toggle-wrapper {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: none;
        border-radius: 14px;
        padding: 8px 0px;
    }
    .status-left {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .status-left .status-title {
        font-weight: 600;
        font-size: 16px;
        color: #1F2937;
        margin: 0;
    }
    .status-left .status-desc {
        font-size: 13px;
        color: #6B7280;
        margin: 0;
    }
    .toggle-switch {
        position: relative;
        width: 52px;
        height: 28px;
        flex-shrink: 0;
        display: inline-block;
        cursor: pointer;
    }
    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
        position: absolute;
        top: 0;
        left: 0;
        margin: 0;
    }
    .toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .3s;
        border-radius: 34px;
        pointer-events: none; /* agar klik diteruskan ke input melalui label */
    }
    .toggle-slider::before {
        content: "";
        position: absolute;
        height: 20px;
        width: 20px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .3s;
        border-radius: 50%;
    }
    .toggle-switch input:checked + .toggle-slider {
        background-color: #D10101;
    }
    .toggle-switch input:checked + .toggle-slider::before {
        transform: translateX(24px);
    }

    .upload-avatar-section {
        margin-bottom: 24px;
    }
    .upload-avatar-label {
        font-weight: 600;
        font-size: 16px;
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
        .status-toggle-wrapper {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }
        .toggle-switch {
            align-self: flex-end;
        }
    }

    /* Modal konfirmasi */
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
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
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
                <li><a href="{{ url('/kelola-menu') }}">Kelola menu</a></li>
                <li><a href="{{ url('/kelola-karyawan') }}" class="active">Kelola karyawan</a></li>
                <li><a href="{{ url('/laporan-transaksi') }}">Laporan transaksi</a></li>
                <li><a href="{{ url('/pengaturan') }}">Pengaturan</a></li>
            @else
                <li><a href="{{ url('/kelola-menu') }}">Lihat menu</a></li>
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
                    <input type="text" id="searchInput" placeholder="Cari..." class="search-input" style="display: none;">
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
                    <div class="edit-karyawan-container">
                        <a href="{{ url('/kelola-karyawan') }}" class="back-link">← Kembali ke Kelola karyawan</a>
                        <h1>Edit karyawan</h1>

                        <form action="{{ route('karyawan.update', $karyawan->id) }}" method="POST" enctype="multipart/form-data" id="editKaryawanForm">
                            @csrf
                            @method('PUT')

                            <div class="preview-area">
                                <div class="preview-col">
                                    <div class="preview-title">Preview karyawan</div>
                                    <div id="previewCard" class="karyawan-card-preview">
                                        <img id="previewAvatar" src="{{ asset('images/'.$karyawan->avatar) }}" alt="{{ $karyawan->nama }}" class="preview-avatar" onerror="this.src='{{ asset('images/default-avatar.png') }}'">
                                        <div id="previewName" class="preview-name">{{ $karyawan->nama }}</div>
                                        <div id="previewRole" class="preview-role">{{ $karyawan->role == 'owner' ? 'Owner' : 'Karyawan' }}</div>
                                        <span id="previewStatus" class="preview-status">{{ $karyawan->status ?? 'Aktif' }}</span>
                                    </div>
                                </div>

                                <div class="form-fields">
                                    <div class="upload-avatar-section">
                                        <div class="upload-avatar-label">Foto profil (opsional)</div>
                                        <div class="upload-card" id="triggerFileUpload">
                                            <div class="upload-icon-wrapper">
                                                <img src="{{ asset('images/icon/add_image.svg') }}" alt="Upload">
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
                                        <input type="text" name="nama" id="inputNama" value="{{ old('nama', $karyawan->nama) }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label>PIN</label>
                                        <input type="password" name="pin" id="inputPin" placeholder="Kosongkan jika tidak ingin mengubah PIN">
                                    </div>

                                    <!-- ROLE - tombol pilihan -->
                                    <div class="form-group">
                                        <label>Role <span style="color:red;">*</span></label>
                                        <div class="status-options" id="roleOptionsContainer">
                                            <div class="status-option {{ $karyawan->role == 'owner' ? 'active' : '' }}" data-value="owner">
                                                Owner
                                                <input type="radio" name="role" value="owner" {{ $karyawan->role == 'owner' ? 'checked' : '' }}>
                                            </div>
                                            <div class="status-option {{ $karyawan->role == 'kasir' ? 'active' : '' }}" data-value="kasir">
                                                Kasir
                                                <input type="radio" name="role" value="kasir" {{ $karyawan->role == 'kasir' ? 'checked' : '' }}>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- STATUS - TOGGLE SWITCH dengan layout horizontal -->
                                    <div class="form-group">
                                        <div class="status-toggle-wrapper">
                                            <div class="status-left">
                                                <div class="status-title">Status</div>
                                                <div class="status-desc">Aktifkan atau nonaktifkan akun karyawan</div>
                                            </div>
                                            <label class="toggle-switch">
                                                <input type="checkbox" name="status_toggle" id="statusToggle"
                                                       {{ ($karyawan->status ?? 'aktif') == 'aktif' ? 'checked' : '' }}>
                                                <span class="toggle-slider"></span>
                                            </label>
                                        </div>
                                        <!-- Hidden input untuk mengirim nilai status sesuai toggle -->
                                        <input type="hidden" name="status" id="statusHidden" value="{{ ($karyawan->status ?? 'aktif') == 'aktif' ? 'aktif' : 'tidak aktif' }}">
                                    </div>

                                    <div class="form-actions">
                                        <a href="{{ url('/kelola-karyawan') }}" class="btn-cancel">Cancel</a>
                                        <button type="submit" class="btn-save">Simpan perubahan</button>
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

<!-- MODAL KONFIRMASI -->
<div id="confirmModal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-header">
            <h3 id="modalTitle">Perubahan belum disimpan</h3>
        </div>
        <div class="modal-body">
            <p id="modalMessage">Anda memiliki perubahan yang belum disimpan. Yakin ingin meninggalkan halaman ini?</p>
        </div>
        <div class="modal-footer">
            <button class="modal-btn cancel" id="modalCancelBtn">Batal</button>
            <button class="modal-btn delete" id="modalConfirmBtn">Lanjutkan</button>
        </div>
    </div>
</div>

<script>
    (function() {
        // ========== MODAL KONFIRMASI ==========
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

        // ========== ELEMEN ==========
        const inputNama = document.getElementById('inputNama');
        const previewName = document.getElementById('previewName');
        const previewRole = document.getElementById('previewRole');
        const previewStatus = document.getElementById('previewStatus');
        const previewAvatar = document.getElementById('previewAvatar');

        // Role radio
        function getSelectedRole() {
            const checked = document.querySelector('input[name="role"]:checked');
            return checked ? checked.value : 'kasir';
        }

        // Toggle status
        const statusToggle = document.getElementById('statusToggle');
        const statusHidden = document.getElementById('statusHidden');

        function getSelectedStatus() {
            return statusToggle.checked ? 'aktif' : 'tidak aktif';
        }

        // Update preview
        function updatePreview() {
            previewName.innerText = inputNama.value;
            const roleText = getSelectedRole() === 'owner' ? 'Owner' : 'Karyawan';
            previewRole.innerText = roleText;
            const statusText = getSelectedStatus() === 'aktif' ? 'Aktif' : 'Tidak Aktif';
            previewStatus.innerText = statusText;
        }

        // Event untuk nama
        inputNama.addEventListener('input', updatePreview);

        // Event untuk role options
        document.querySelectorAll('#roleOptionsContainer .status-option').forEach(opt => {
            opt.addEventListener('click', function() {
                document.querySelectorAll('#roleOptionsContainer .status-option').forEach(el => el.classList.remove('active'));
                this.classList.add('active');
                const radio = this.querySelector('input[type="radio"]');
                if (radio) radio.checked = true;
                updatePreview();
            });
        });

        // Event untuk toggle status
        statusToggle.addEventListener('change', function() {
            // Update hidden input
            statusHidden.value = this.checked ? 'aktif' : 'tidak aktif';
            updatePreview();
        });

        // ========== UPLOAD FOTO ==========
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

        // ========== DIRTY FORM ==========
        const form = document.getElementById('editKaryawanForm');
        const backLink = document.querySelector('.back-link');
        const cancelBtn = document.querySelector('.btn-cancel');

        let isSubmitting = false;

        let initialFormValues = {
            nama: inputNama.value,
            role: getSelectedRole(),
            status: getSelectedStatus(),
        };

        function isFormDirty() {
            return (
                inputNama.value !== initialFormValues.nama ||
                getSelectedRole() !== initialFormValues.role ||
                getSelectedStatus() !== initialFormValues.status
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

        form.addEventListener('submit', function() {
            isSubmitting = true;
        });

        window.addEventListener('beforeunload', (e) => {
            if (isFormDirty() && !isSubmitting) {
                e.preventDefault();
                e.returnValue = '';
            }
        });

        // ========== SIDEBAR TOGGLE ==========
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('splitToggle');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('collapsed');
            });
        }

        // Inisialisasi preview
        updatePreview();
    })();
</script>
@endsection
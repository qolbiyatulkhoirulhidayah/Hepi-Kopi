@extends('layouts.app')

@section('title', 'Pengaturan - HEPI KOPI')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<style>
    /* ====== SETTINGS LAYOUT ====== */
    .settings-layout {
        display: flex;
        gap: 14px;
        padding: 14px;
        flex: 1;
        overflow: hidden;
        height: 100%;
        background: transparent;
        min-height: 80vh;
    }
    .settings-menu {
        width: 280px;
        flex-shrink: 0;
        background: white;
        border-radius: 14px;
        padding: 16px 8px;
        border: 1px solid #E5E7EB;
        height: 100%;
        min-height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }
    .settings-menu-spacer {
        flex: 1;
    }
    .settings-menu-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        margin: 4px 0;
        border-radius: 14px;
        font-size: 15px;
        font-weight: 500;
        color: #1F2937;
        cursor: pointer;
        transition: all 0.2s;
    }
    .settings-menu-item i {
        width: 24px;
        font-style: normal;
        font-weight: 600;
    }
    .settings-menu-item:hover {
        background: #F3F4F6;
    }
    .settings-menu-item.active {
        background: #D10101;
        color: white;
    }
    .settings-content {
        flex: 1;
        background: white;
        border-radius: 14px;
        padding: 32px;
        border: 1px solid #E5E7EB;
        overflow-y: auto;
        max-height: 100%;
        scrollbar-width: thin;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }
    .settings-content::-webkit-scrollbar {
        width: 6px;
    }
    .settings-content::-webkit-scrollbar-track {
        background: #F3F4F6;
        border-radius: 10px;
    }
    .settings-content::-webkit-scrollbar-thumb {
        background: #D1D5DB;
        border-radius: 10px;
    }
    .settings-content h2 {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 8px;
        color: #1F2937;
    }
    .settings-content .sub {
        color: #6B7280;
        margin-bottom: 32px;
        font-size: 14px;
        border-bottom: 1px solid #F3F4F6;
        padding-bottom: 16px;
    }
    .form-row {
        margin-bottom: 20px;
    }
    .form-row label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 6px;
        color: #4B5563;
    }
    .form-row input, .form-row textarea {
        width: 100%;
        padding: 12px 16px;
        background: white;
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        font-size: 14px;
        color: #1F2937;
        outline: none;
        transition: 0.2s;
    }
    .form-row input:focus, .form-row textarea:focus {
        border-color: #D10101;
        box-shadow: 0 0 0 2px rgba(209,1,1,0.1);
    }
    .qr-preview {
        max-width: 180px;
        margin: 12px 0;
        border: 1px solid #E5E7EB;
        border-radius: 14px;
        padding: 8px;
        background: white;
    }
    .qr-preview img {
        width: 100%;
        border-radius: 8px;
    }
    .btn-save, .btn-secondary, .btn-danger {
        background: #D10101;
        color: white;
        border: none;
        border-radius: 14px;
        padding: 10px 24px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 8px;
        transition: 0.2s;
    }
    .btn-save:hover, .btn-danger:hover {
        background: #A80000;
    }
    .btn-secondary {
        background: #F3F4F6;
        color: #1F2937;
    }
    .btn-secondary:hover {
        background: #E5E7EB;
    }
    .info-message {
        font-size: 13px;
        margin-top: 16px;
        padding: 8px 12px;
        border-radius: 12px;
        background: #F3F4F6;
        color: #D10101;
    }
    .payment-method-card {
        background: #F9FAFB;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
        border: 1px solid #E5E7EB;
    }
    .payment-method-title {
        font-size: 18px;
        font-weight: 600;
        color: #1F2937;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .bank-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-bottom: 20px;
    }
    .bank-item {
        background: white;
        border: 1px solid #E5E7EB;
        border-radius: 14px;
        padding: 16px;
        transition: all 0.2s;
    }
    .bank-item-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .bank-name-display {
        font-weight: 600;
        font-size: 16px;
        color: #1F2937;
    }
    .bank-actions {
        display: flex;
        gap: 8px;
    }
    .bank-actions button {
        background: none;
        border: none;
        cursor: pointer;
        font-size: 18px;
        padding: 4px 8px;
        border-radius: 8px;
        transition: 0.2s;
    }
    .bank-actions button.edit-bank:hover {
        background: #E5E7EB;
        color: #D10101;
    }
    .bank-actions button.delete-bank:hover {
        background: #FEF2F2;
        color: #D10101;
    }
    .bank-details {
        padding-left: 8px;
        border-left: 3px solid #D10101;
        margin-top: 8px;
    }
    .bank-details p {
        margin: 6px 0;
        font-size: 13px;
        color: #4B5563;
    }
    .add-bank-btn {
        background: #F3F4F6;
        border: 1px dashed #D1D5DB;
        border-radius: 12px;
        padding: 12px;
        text-align: center;
        cursor: pointer;
        transition: 0.2s;
        color: #D10101;
        font-weight: 500;
        margin-top: 12px;
    }
    .add-bank-btn:hover {
        background: #E5E7EB;
        border-color: #D10101;
    }
    .backup-buttons, .payment-buttons {
        display: flex;
        gap: 16px;
        margin-top: 20px;
        flex-wrap: wrap;
    }
    .about-text {
        color: #4B5563;
        line-height: 1.6;
    }

    /* MODAL */
    .bank-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.1);
        backdrop-filter: blur(2px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        visibility: hidden;
        opacity: 0;
        transition: visibility 0.2s, opacity 0.2s;
    }
    .bank-modal-overlay.active {
        visibility: visible;
        opacity: 1;
    }
    .bank-modal-container {
        background: white;
        border-radius: 28px;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 20px 35px -10px rgba(0,0,0,0.2);
        overflow: hidden;
    }
    .bank-modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid #F0F0F0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .bank-modal-header h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
    }
    .bank-modal-close {
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
        color: #6B7280;
    }
    .bank-modal-body { padding: 24px; }
    .bank-modal-footer {
        padding: 16px 24px 24px;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    @media (max-width: 768px) {
        .settings-layout { flex-direction: column; padding: 20px; }
        .settings-menu { width: 100%; }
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
            <li><a href="{{ url('/kelola-menu') }}">Kelola menu</a></li>
            <li><a href="{{ url('/kelola-karyawan') }}">Kelola karyawan</a></li>
            <li><a href="{{ url('/laporan-transaksi') }}">Laporan transaksi</a></li>
            <li><a href="{{ url('/pengaturan') }}" class="active">Pengaturan</a></li>
        </ul>
        <div class="sidebar-logout"><a href="{{ url('/logout') }}">Log out</a></div>
        <div class="sidebar-footer"><small>Hak Cipta © 2026 Hepi Kopi</small></div>
    </div>

    <div class="main-content" id="mainContent">
        <div class="top-bar">
            <div class="left-group">
                <div class="search-wrapper">
                    <img src="{{ asset('images/search.svg') }}" alt="search" class="search-icon">
                    <input type="text" id="searchInput" placeholder="Cari..." class="search-input" style="display:none;">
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

        <!-- ======================== SETTINGS LAYOUT ======================== -->
        <div class="settings-layout">
            <div class="settings-menu">
                <div class="settings-menu-item active" data-tab="organization"><i>🏢</i> Organization Information</div>
                <div class="settings-menu-item" data-tab="payment"><i>💳</i> Payment Settings</div>
                <div class="settings-menu-item" data-tab="backup"><i>💾</i> Backup & Restore</div>
                <div class="settings-menu-item" data-tab="about"><i>ℹ️</i> About</div>
                <div class="settings-menu-spacer"></div>
            </div>

            <div class="settings-content" id="settingsContent">
                <!-- ORGANIZATION INFORMATION -->
                <div id="tab-organization" class="tab-content active">
                    <h2>Organization Information</h2>
                    <div class="sub">Data bisnis dan kontak toko</div>
                    <div class="form-row"><label>Business Name</label><input type="text" id="businessName" value="HEPI KOPI"></div>
                    <div class="form-row"><label>Email Address</label><input type="email" id="email" value="info@hepi-kopi.com"></div>
                    <div class="form-row"><label>Phone Number</label><input type="text" id="phone" value="08123456789"></div>
                    <div class="form-row"><label>Fax</label><input type="text" id="fax" value="021-1234567"></div>
                    <div class="form-row"><label>Address</label><input type="text" id="address" value="Jl. Contoh No. 123"></div>
                    <div class="form-row"><label>Country</label><input type="text" id="country" value="Indonesia"></div>
                    <div class="form-row"><label>City</label><input type="text" id="city" value="Jakarta Selatan"></div>
                    <div class="form-row"><label>Postcode</label><input type="text" id="postcode" value="12345"></div>
                    <div class="form-row"><label>State</label><input type="text" id="state" value="DKI Jakarta"></div>
                    <button class="btn-save" id="saveOrgBtn">Save Organization</button>
                    <div id="orgMessage" class="info-message"></div>
                </div>

                <!-- PAYMENT SETTINGS -->
                <div id="tab-payment" class="tab-content" style="display: none;">
                    <h2>Payment Settings</h2>
                    <div class="sub">Konfigurasi metode pembayaran (QRIS, Transfer Bank, Tunai)</div>

                    <!-- QRIS -->
                    <div class="payment-method-card">
                        <div class="payment-method-title"><span>📱</span> QRIS</div>
                        <div class="form-row">
                            <label>QR Code Image</label>
                            <div id="qrisPreview" class="qr-preview"><img id="qrisImagePreview" src="{{ asset('images/QRIS.png') }}" alt="QRIS Preview" onerror="this.src='https://placehold.co/180x180?text=QRIS'"></div>
                            <button type="button" class="btn-secondary" id="uploadQrisBtn">Upload QRIS Image</button>
                            <input type="file" id="qrisFileInput" accept="image/png,image/jpeg" style="display: none;">
                        </div>
                        <div class="form-row"><label>QRIS Description (optional)</label><textarea id="qrisDescription" rows="2" placeholder="Contoh: Scan QR code untuk pembayaran via QRIS"></textarea></div>
                    </div>

                    <!-- Transfer Bank (Multiple) -->
                    <div class="payment-method-card">
                        <div class="payment-method-title"><span>🏦</span> Transfer Bank</div>
                        <div id="bankListContainer" class="bank-list">
                            <!-- diisi JS -->
                        </div>
                        <div class="add-bank-btn" id="addBankBtn">+ Tambah Rekening Bank</div>
                    </div>

                    <!-- Tunai -->
                    <div class="payment-method-card">
                        <div class="payment-method-title"><span>💰</span> Cash (Tunai)</div>
                        <div class="form-row"><label>Message/Instruction (optional)</label><textarea id="cashMessage" rows="2" placeholder="Contoh: Pembayaran tunai di kasir"></textarea></div>
                    </div>

                    <div class="payment-buttons">
                        <button class="btn-save" id="savePaymentBtn">Save Payment Settings</button>
                        <button class="btn-secondary" id="resetPaymentBtn">Reset to Default</button>
                    </div>
                    <div id="paymentMessage" class="info-message"></div>
                </div>

                <!-- BACKUP & RESTORE -->
                <div id="tab-backup" class="tab-content" style="display: none;">
                    <h2>Backup & Restore Data</h2>
                    <div class="sub">Simpan atau pulihkan data aplikasi</div>
                    <div class="backup-buttons">
                        <button class="btn-secondary" id="backupBtn">📥 Backup Data</button>
                        <button class="btn-secondary" id="restoreBtn">📤 Restore Data</button>
                    </div>
                    <div id="backupMessage" class="info-message"></div>
                </div>

                <!-- ABOUT -->
                <div id="tab-about" class="tab-content" style="display: none;">
                    <h2>Tentang Aplikasi</h2>
                    <div class="sub">Informasi versi dan dukungan</div>
                    <div class="about-text">
                        <p><strong>Aplikasi Kasir HEPI KOPI</strong></p>
                        <p>Versi 1.0.0 (2026)</p>
                        <p>Dikembangkan untuk memenuhi kebutuhan transaksi cepat dan manajemen stok, mendukung konsep Drink & Go.</p>
                        <p>© 2026 Hepi Kopi | Tim Pengembangan: Qolbiyatul Khoirul Hidayah, Ghaalii Putra Anandaa</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk tambah/edit bank -->
<div id="bankModal" class="bank-modal-overlay">
    <div class="bank-modal-container">
        <div class="bank-modal-header">
            <h3 id="bankModalTitle">Tambah Rekening Bank</h3>
            <button class="bank-modal-close" id="closeBankModalBtn">&times;</button>
        </div>
        <div class="bank-modal-body">
            <div class="form-row"><label>Nama Bank</label><input type="text" id="bankNameInput" placeholder="e.g., Bank Central Asia (BCA)"></div>
            <div class="form-row"><label>Nomor Rekening</label><input type="text" id="accountNumberInput" placeholder="123 456 7890"></div>
            <div class="form-row"><label>Nama Pemilik</label><input type="text" id="accountHolderInput" placeholder="HEPI KOPI"></div>
            <div class="form-row"><label>Informasi Tambahan (opsional)</label><textarea id="bankInfoInput" rows="2" placeholder="Contoh: Transfer ke rekening BCA a.n. HEPI KOPI"></textarea></div>
        </div>
        <div class="bank-modal-footer">
            <button class="btn-secondary" id="cancelBankBtn">Batal</button>
            <button class="btn-save" id="saveBankBtn">Simpan</button>
        </div>
    </div>
</div>

<script>
    (function() {
        // ========== TAB ==========
        const menuItems = document.querySelectorAll('.settings-menu-item');
        const tabContents = document.querySelectorAll('.tab-content');
        function switchTab(tabId) {
            tabContents.forEach(c => c.style.display = 'none');
            const active = document.getElementById(`tab-${tabId}`);
            if (active) active.style.display = 'block';
            menuItems.forEach(item => item.classList.remove('active'));
            const activeItem = Array.from(menuItems).find(item => item.getAttribute('data-tab') === tabId);
            if (activeItem) activeItem.classList.add('active');
        }
        menuItems.forEach(item => {
            item.addEventListener('click', () => switchTab(item.getAttribute('data-tab')));
        });
        // Default tab
        switchTab('organization');

        // ========== ORGANIZATION ==========
        function loadOrg() {
            const fields = ['businessName','email','phone','fax','address','country','city','postcode','state'];
            const defaults = {
                businessName: 'HEPI KOPI', email: 'info@hepi-kopi.com', phone: '08123456789', fax: '021-1234567',
                address: 'Jl. Contoh No. 123', country: 'Indonesia', city: 'Jakarta Selatan', postcode: '12345', state: 'DKI Jakarta'
            };
            fields.forEach(f => {
                const el = document.getElementById(f);
                if (el) {
                    const val = localStorage.getItem(f) || defaults[f];
                    el.value = val;
                }
            });
        }
        function showMessage(elId, msg, isError = false) {
            const el = document.getElementById(elId);
            if (el) {
                el.innerText = msg;
                el.style.color = isError ? '#D10101' : '#10B981';
                setTimeout(() => el.innerText = '', 3000);
            }
        }
        document.getElementById('saveOrgBtn')?.addEventListener('click', () => {
            const fields = ['businessName','email','phone','fax','address','country','city','postcode','state'];
            fields.forEach(f => {
                const el = document.getElementById(f);
                if (el) localStorage.setItem(f, el.value);
            });
            showMessage('orgMessage', 'Organization saved');
        });

        // ========== PAYMENT (BANK) ==========
        let banks = [];
        function generateId() { return Date.now() + '-' + Math.random().toString(36).substr(2, 6); }
        const defaultBanks = [
            { id: generateId(), bankName: 'Bank Central Asia (BCA)', accountNumber: '123 456 7890', accountHolder: 'HEPI KOPI', bankInfo: '' }
        ];

        function loadBanks() {
            const stored = localStorage.getItem('banks');
            if (stored) {
                banks = JSON.parse(stored);
            } else {
                // Migrate from old single bank data
                const oldBankName = localStorage.getItem('bankName');
                const oldAccountNumber = localStorage.getItem('accountNumber');
                const oldAccountHolder = localStorage.getItem('accountHolder');
                const oldBankInfo = localStorage.getItem('bankInfo');
                if (oldBankName || oldAccountNumber || oldAccountHolder) {
                    banks = [{
                        id: generateId(),
                        bankName: oldBankName || 'Bank Central Asia (BCA)',
                        accountNumber: oldAccountNumber || '123 456 7890',
                        accountHolder: oldAccountHolder || 'HEPI KOPI',
                        bankInfo: oldBankInfo || ''
                    }];
                    localStorage.removeItem('bankName');
                    localStorage.removeItem('accountNumber');
                    localStorage.removeItem('accountHolder');
                    localStorage.removeItem('bankInfo');
                    localStorage.setItem('banks', JSON.stringify(banks));
                } else {
                    banks = [...defaultBanks];
                    localStorage.setItem('banks', JSON.stringify(banks));
                }
            }
            renderBankList();
        }
        function saveBanks() {
            localStorage.setItem('banks', JSON.stringify(banks));
        }
        function renderBankList() {
            const container = document.getElementById('bankListContainer');
            if (!container) return;
            if (banks.length === 0) {
                container.innerHTML = '<div style="text-align:center; color:#9CA3AF; padding:20px;">Belum ada rekening bank. Klik "Tambah Rekening Bank"</div>';
                return;
            }
            let html = '';
            banks.forEach((bank, index) => {
                html += `
                    <div class="bank-item" data-id="${bank.id}" data-index="${index}">
                        <div class="bank-item-header">
                            <span class="bank-name-display">${escapeHtml(bank.bankName)}</span>
                            <div class="bank-actions">
                                <button class="edit-bank" data-id="${bank.id}" title="Edit">✏️</button>
                                <button class="delete-bank" data-id="${bank.id}" title="Hapus">🗑️</button>
                            </div>
                        </div>
                        <div class="bank-details">
                            <p><strong>No. Rekening:</strong> ${escapeHtml(bank.accountNumber)}</p>
                            <p><strong>Pemilik:</strong> ${escapeHtml(bank.accountHolder)}</p>
                            ${bank.bankInfo ? `<p><strong>Info:</strong> ${escapeHtml(bank.bankInfo)}</p>` : ''}
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
            attachBankEvents();
        }
        function attachBankEvents() {
            document.querySelectorAll('.edit-bank').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const id = btn.getAttribute('data-id');
                    openBankModal(id);
                });
            });
            document.querySelectorAll('.delete-bank').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const id = btn.getAttribute('data-id');
                    if (confirm('Hapus rekening bank ini?')) {
                        banks = banks.filter(b => b.id !== id);
                        saveBanks();
                        renderBankList();
                        showMessage('paymentMessage', 'Rekening bank dihapus');
                    }
                });
            });
        }

        // Modal
        const bankModal = document.getElementById('bankModal');
        const bankModalTitle = document.getElementById('bankModalTitle');
        const bankNameInput = document.getElementById('bankNameInput');
        const accountNumberInput = document.getElementById('accountNumberInput');
        const accountHolderInput = document.getElementById('accountHolderInput');
        const bankInfoInput = document.getElementById('bankInfoInput');
        let editingBankId = null;

        function openBankModal(id = null) {
            editingBankId = id;
            if (id) {
                bankModalTitle.innerText = 'Edit Rekening Bank';
                const bank = banks.find(b => b.id === id);
                if (bank) {
                    bankNameInput.value = bank.bankName;
                    accountNumberInput.value = bank.accountNumber;
                    accountHolderInput.value = bank.accountHolder;
                    bankInfoInput.value = bank.bankInfo || '';
                }
            } else {
                bankModalTitle.innerText = 'Tambah Rekening Bank';
                bankNameInput.value = '';
                accountNumberInput.value = '';
                accountHolderInput.value = '';
                bankInfoInput.value = '';
            }
            bankModal.classList.add('active');
        }
        function closeBankModal() {
            bankModal.classList.remove('active');
            editingBankId = null;
        }
        function saveBankFromModal() {
            const bankName = bankNameInput.value.trim();
            const accountNumber = accountNumberInput.value.trim();
            const accountHolder = accountHolderInput.value.trim();
            const bankInfo = bankInfoInput.value.trim();
            if (!bankName || !accountNumber || !accountHolder) {
                alert('Nama Bank, No. Rekening, dan Nama Pemilik wajib diisi');
                return;
            }
            if (editingBankId) {
                const index = banks.findIndex(b => b.id === editingBankId);
                if (index !== -1) {
                    banks[index] = { ...banks[index], bankName, accountNumber, accountHolder, bankInfo };
                }
            } else {
                banks.push({ id: generateId(), bankName, accountNumber, accountHolder, bankInfo });
            }
            saveBanks();
            renderBankList();
            closeBankModal();
            showMessage('paymentMessage', editingBankId ? 'Rekening bank diperbarui' : 'Rekening bank ditambahkan');
        }
        document.getElementById('addBankBtn')?.addEventListener('click', () => openBankModal());
        document.getElementById('saveBankBtn')?.addEventListener('click', saveBankFromModal);
        document.getElementById('cancelBankBtn')?.addEventListener('click', closeBankModal);
        document.getElementById('closeBankModalBtn')?.addEventListener('click', closeBankModal);
        bankModal?.addEventListener('click', (e) => { if (e.target === bankModal) closeBankModal(); });

        // Load payment settings
        function loadPaymentSettings() {
            const savedQris = localStorage.getItem('qrisImage');
            if (savedQris && document.getElementById('qrisImagePreview')) {
                document.getElementById('qrisImagePreview').src = savedQris;
            }
            const qrisDesc = localStorage.getItem('qrisDescription') || '';
            if (document.getElementById('qrisDescription')) document.getElementById('qrisDescription').value = qrisDesc;
            const cashMsg = localStorage.getItem('cashMessage') || '';
            if (document.getElementById('cashMessage')) document.getElementById('cashMessage').value = cashMsg;
        }
        function savePaymentSettings() {
            const qrisDesc = document.getElementById('qrisDescription')?.value || '';
            localStorage.setItem('qrisDescription', qrisDesc);
            const cashMsg = document.getElementById('cashMessage')?.value || '';
            localStorage.setItem('cashMessage', cashMsg);
            showMessage('paymentMessage', 'Payment settings saved');
        }
        function resetPaymentSettings() {
            localStorage.removeItem('qrisImage');
            localStorage.removeItem('qrisDescription');
            localStorage.removeItem('cashMessage');
            banks = [...defaultBanks];
            saveBanks();
            renderBankList();
            loadPaymentSettings();
            showMessage('paymentMessage', 'Reset to default');
        }
        document.getElementById('savePaymentBtn')?.addEventListener('click', savePaymentSettings);
        document.getElementById('resetPaymentBtn')?.addEventListener('click', resetPaymentSettings);

        // QRIS Upload
        const uploadQrisBtn = document.getElementById('uploadQrisBtn');
        const qrisFileInput = document.getElementById('qrisFileInput');
        if (uploadQrisBtn && qrisFileInput) {
            uploadQrisBtn.addEventListener('click', () => qrisFileInput.click());
            qrisFileInput.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file && (file.type === 'image/png' || file.type === 'image/jpeg')) {
                    const reader = new FileReader();
                    reader.onload = (ev) => {
                        document.getElementById('qrisImagePreview').src = ev.target.result;
                        localStorage.setItem('qrisImage', ev.target.result);
                        showMessage('paymentMessage', 'QRIS image uploaded');
                    };
                    reader.readAsDataURL(file);
                } else {
                    showMessage('paymentMessage', 'Please upload PNG or JPG image', true);
                }
            });
        }

        // ========== BACKUP ==========
        document.getElementById('backupBtn')?.addEventListener('click', () => {
            const data = {};
            for (let i = 0; i < localStorage.length; i++) {
                const key = localStorage.key(i);
                data[key] = localStorage.getItem(key);
            }
            const blob = new Blob([JSON.stringify(data, null, 2)], {type: 'application/json'});
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'hepi_kopi_backup.json';
            a.click();
            URL.revokeObjectURL(url);
            showMessage('backupMessage', 'Backup downloaded!');
        });
        document.getElementById('restoreBtn')?.addEventListener('click', () => {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = 'application/json';
            input.onchange = (e) => {
                const file = e.target.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = (ev) => {
                    try {
                        const data = JSON.parse(ev.target.result);
                        for (const key in data) {
                            localStorage.setItem(key, data[key]);
                        }
                        loadOrg();
                        loadBanks();
                        loadPaymentSettings();
                        showMessage('backupMessage', 'Restore successful!');
                    } catch (err) {
                        showMessage('backupMessage', 'Invalid backup file', true);
                    }
                };
                reader.readAsText(file);
            };
            input.click();
        });

        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>]/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;'})[m] || m);
        }

        // Initialize
        loadOrg();
        loadBanks();
        loadPaymentSettings();

        // Sidebar toggle
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        if (toggleBtn) toggleBtn.addEventListener('click', () => sidebar.classList.toggle('collapsed'));
    })();
</script>
@endsection
@extends('layouts.app')

@section('title', 'Kelola Karyawan - HEPI KOPI')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/karyawan.css') }}">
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

    <!-- MAIN CONTENT -->
    <div class="main-content" id="mainContent">
        <div class="top-bar">
            <div class="left-group">
                <div class="search-wrapper">
                    <img src="{{ asset('images/search.svg') }}" alt="search" class="search-icon">
                    <input type="text" id="searchInput" placeholder="Cari karyawan..." class="search-input">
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

        <div class="kelola-karyawan-container">
            <!-- SKELETON (muncul saat halaman dimuat) -->
            <div id="skeletonContainer">
                <div class="skeleton-header">
                    <div class="skeleton-title skeleton"></div>
                    <div class="skeleton-btn skeleton"></div>
                </div>
                <div class="skeleton-grid">
                    @for ($i = 0; $i < 6; $i++)
                    <div class="skeleton-card">
                        <div class="skeleton-more skeleton"></div>
                        <div class="skeleton-avatar skeleton"></div>
                        <div class="skeleton-name skeleton"></div>
                        <div class="skeleton-role skeleton"></div>
                        <div class="skeleton-footer">
                            <div class="skeleton-badge skeleton"></div>
                            <div class="skeleton-trash skeleton"></div>
                        </div>
                    </div>
                    @endfor
                </div>
            </div>

            <!-- KONTEN ASLI (awalnya disembunyikan) -->
            <div id="realContent" style="display: none;">
                <div class="page-header">
                    <h1>Kelola karyawan</h1>
                    <button class="btn-tambah" id="tambahKaryawanBtn">
                        <img src="{{ asset('images/plus.svg') }}" alt="Tambah"> Tambah karyawan
                    </button>
                </div>

                <div class="karyawan-grid">
                    @foreach($karyawan as $item)
                    <div class="karyawan-card" data-id="{{ $item->id }}" data-nama="{{ $item->nama }}" data-role="{{ $item->role }}">
                        <div class="card-header">
                            <button class="btn-more" data-id="{{ $item->id }}">
                                <img src="{{ asset('images/more.svg') }}" alt="more">
                            </button>
                        </div>
                        <div class="card-avatar">
                            <img src="{{ asset('images/'.$item->avatar) }}" class="avatar-img" onerror="this.src='{{ asset('images/default-avatar.png') }}'">
                        </div>
                        <div class="card-info">
                            <div class="karyawan-name">{{ $item->nama }}</div>
                            <div class="karyawan-role">{{ $item->role == 'owner' ? 'Owner' : 'Karyawan' }}</div>
                        </div>
                        <div class="card-footer">
                            <span class="status-badge">{{ ucfirst($item->status ?? 'Aktif') }}</span>
                            <button class="btn-delete" data-id="{{ $item->id }}">
                                <img src="{{ asset('images/trash.svg') }}" alt="hapus">
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL AKTIVITAS -->
<div id="activityModal" class="activity-modal">
    <div class="activity-modal-content">
        <div class="activity-modal-header">
            <h3 id="activityModalTitle">Aktivitas Karyawan</h3>
            <span class="activity-modal-close" id="activityModalClose">&times;</span>
        </div>
        <div id="activityContent">
            <div class="activity-loading">Memuat data...</div>
        </div>
    </div>
</div>

<script>
    (function() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        // ========== HILANGKAN SKELETON ==========
        window.addEventListener('load', function() {
            const skeleton = document.getElementById('skeletonContainer');
            const realContent = document.getElementById('realContent');
            if (skeleton && realContent) {
                setTimeout(() => {
                    skeleton.style.display = 'none';
                    realContent.style.display = 'block';
                }, 400);
            }
        });

        // ========== SIDEBAR TOGGLE ==========
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        if (toggleBtn) toggleBtn.addEventListener('click', () => sidebar.classList.toggle('collapsed'));

        // ========== SEARCH FILTER ==========
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase();
                document.querySelectorAll('#realContent .karyawan-card').forEach(card => {
                    const name = card.querySelector('.karyawan-name')?.innerText.toLowerCase();
                    card.style.display = name && name.includes(query) ? '' : 'none';
                });
            });
        }

        // ========== TAMBAH KARYAWAN ==========
        document.getElementById('tambahKaryawanBtn')?.addEventListener('click', () => {
            window.location.href = "{{ url(route('karyawan.create')) }}";
        });

        // ========== DELETE KARYAWAN ==========
        document.querySelectorAll('#realContent .btn-delete').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const id = this.dataset.id;
                const card = this.closest('.karyawan-card');
                const nama = card.dataset.nama;

                if (confirm(`Hapus karyawan "${nama}"?`)) {
                    fetch(`/kelola-karyawan/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert('Gagal menghapus karyawan');
                        }
                    })
                    .catch(() => {
                        alert('Terjadi kesalahan');
                    });
                }
            });
        });

        // ========== DROPDOWN MORE ==========
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.more-dropdown') && !e.target.closest('.btn-more')) {
                document.querySelectorAll('.more-dropdown').forEach(d => d.classList.remove('show'));
            }
        });

        document.querySelectorAll('#realContent .btn-more').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const id = this.dataset.id;
                const card = this.closest('.karyawan-card');
                const nama = card.dataset.nama;

                let dropdown = this.parentElement.querySelector('.more-dropdown');
                if (!dropdown) {
                    dropdown = document.createElement('div');
                    dropdown.className = 'more-dropdown';
                    dropdown.innerHTML = `
                        <div class="edit-option" data-id="${id}">
                            <span>Edit</span>
                            <img src="{{ asset('images/icon/edit.svg') }}" alt="Edit">
                        </div>
                        <div class="activity-option" data-id="${id}" data-nama="${nama}">
                            <span>Lihat Aktivitas</span>
                            <img src="{{ asset('images/icon/statistic.svg') }}" alt="Aktivitas">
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

        // ========== DROPDOWN HANDLER ==========
        document.addEventListener('click', function(e) {
            const target = e.target.closest('div[data-id]');
            if (!target) return;

            const id = target.dataset.id;
            const nama = target.dataset.nama || '';

            if (target.classList.contains('edit-option')) {
                window.location.href = `/kelola-karyawan/${id}/edit`;
            }

            if (target.classList.contains('activity-option')) {
                showActivityModal(id, nama);
            }
        });

        // ========== ACTIVITY MODAL ==========
        const activityModal = document.getElementById('activityModal');
        const activityModalClose = document.getElementById('activityModalClose');
        const activityContent = document.getElementById('activityContent');
        const activityModalTitle = document.getElementById('activityModalTitle');

        function getSkeletonHTML() {
            return `
                <div class="skeleton-stats">
                    <div class="skeleton-stat-card">
                        <div class="skeleton-line skeleton"></div>
                        <div class="skeleton-line-sm skeleton"></div>
                    </div>
                    <div class="skeleton-stat-card">
                        <div class="skeleton-line skeleton"></div>
                        <div class="skeleton-line-sm skeleton"></div>
                    </div>
                    <div class="skeleton-stat-card">
                        <div class="skeleton-line skeleton"></div>
                        <div class="skeleton-line-sm skeleton"></div>
                    </div>
                </div>
                <div class="skeleton-table-wrap">
                    <div class="skeleton-table-header">
                        <div class="skeleton-cell skeleton"></div>
                        <div class="skeleton-cell skeleton"></div>
                        <div class="skeleton-cell skeleton"></div>
                        <div class="skeleton-cell skeleton"></div>
                    </div>
                    ${Array.from({ length: 5 }, () => `
                        <div class="skeleton-row">
                            <div class="skeleton-cell skeleton"></div>
                            <div class="skeleton-cell skeleton"></div>
                            <div class="skeleton-cell skeleton"></div>
                            <div class="skeleton-cell skeleton"></div>
                        </div>
                    `).join('')}
                </div>
            `;
        }

        function showActivityModal(id, nama) {
            activityModalTitle.innerText = `📊 Aktivitas: ${nama || 'Karyawan'}`;
            activityContent.innerHTML = getSkeletonHTML();
            activityModal.classList.add('active');

            const startTime = Date.now();

            fetch(`/karyawan/${id}/aktivitas`, {
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.text().then(text => {
                        throw new Error(`HTTP ${response.status}: ${text}`);
                    });
                }
                return response.json();
            })
            .then(data => {
                const elapsed = Date.now() - startTime;
                const minDelay = 500;
                if (elapsed < minDelay) {
                    return new Promise(resolve => {
                        setTimeout(() => resolve(data), minDelay - elapsed);
                    });
                }
                return data;
            })
            .then(data => {
                if (data.error) {
                    activityContent.innerHTML = `<div class="activity-loading" style="color:red;">Error: ${data.error}</div>`;
                    return;
                }
                renderActivityContent(data);
            })
            .catch(err => {
                console.error('Fetch error:', err);
                activityContent.innerHTML = `<div class="activity-loading" style="color:red;">Gagal memuat data: ${err.message}</div>`;
            });
        }

        function renderActivityContent(data) {
            const stats = data.stats || {};
            const transactions = data.transactions || [];

            let html = `
                <div class="activity-stats">
                    <div class="activity-stat-card">
                        <div class="value">${stats.total_transaksi || 0}</div>
                        <div class="label">Total Transaksi</div>
                    </div>
                    <div class="activity-stat-card">
                        <div class="value">Rp ${(stats.total_pendapatan || 0).toLocaleString('id-ID')}</div>
                        <div class="label">Total Pendapatan</div>
                    </div>
                    <div class="activity-stat-card">
                        <div class="value">${stats.tanggal_terakhir || '-'}</div>
                        <div class="label">Terakhir Bertransaksi</div>
                    </div>
                </div>
                <table class="activity-table">
                    <thead>
                        <tr><th>Kode</th><th>Tanggal</th><th>Metode</th><th>Total</th></tr>
                    </thead>
                    <tbody>
            `;

            if (transactions.length === 0) {
                html += `<tr><td colspan="4" class="no-data">Belum ada transaksi untuk karyawan ini.</td></tr>`;
            } else {
                transactions.slice(0, 10).forEach(t => {
                    html += `
                        <tr>
                            <td>${t.kode_transaksi}</td>
                            <td>${t.tanggal}</td>
                            <td>${t.metode}</td>
                            <td>Rp ${(t.total || 0).toLocaleString('id-ID')}</td>
                        </tr>
                    `;
                });
            }

            html += `</tbody></table>`;
            if (transactions.length > 10) {
                html += `<div style="text-align:center;margin-top:12px;font-size:12px;color:#6B7280;">Menampilkan 10 dari ${transactions.length} transaksi</div>`;
            }

            activityContent.innerHTML = html;
        }

        activityModalClose.addEventListener('click', () => {
            activityModal.classList.remove('active');
        });

        activityModal.addEventListener('click', (e) => {
            if (e.target === activityModal) activityModal.classList.remove('active');
        });
    })();
</script>
@endsection

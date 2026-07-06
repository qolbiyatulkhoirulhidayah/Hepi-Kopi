@extends('layouts.app')

@section('title', 'Laporan Transaksi - HEPI KOPI')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/laporan-transaksi.css') }}">

<style>
    /* Pagination styling */
    .pagination-container {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-top: 20px;
        padding: 12px 0;
        flex-wrap: wrap;
    }

    .pagination-item {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid #E5E7EB;
        background: white;
        color: #1F2937;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.15s;
        padding: 0 8px;
        user-select: none;
    }

    .pagination-item:hover {
        background: #F3F4F6;
        border-color: #D1D5DB;
    }

    .pagination-item.active {
        background: #D10101;
        border-color: #D10101;
        color: white;
    }

    .pagination-item.disabled {
        opacity: 0.4;
        pointer-events: none;
        cursor: default;
    }

    .pagination-arrow {
        background: transparent;
        border: 1px solid #E5E7EB;
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.15s;
    }

    .pagination-arrow:hover:not(.disabled) {
        background: #F3F4F6;
        border-color: #D1D5DB;
    }

    .pagination-arrow img {
        width: 18px;
        height: 18px;
        display: block;
    }

    .pagination-ellipsis {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        color: #6B7280;
        font-size: 14px;
    }

    @media (max-width: 640px) {
        .pagination-item {
            min-width: 34px;
            height: 34px;
            font-size: 12px;
        }
        .pagination-arrow {
            width: 34px;
            height: 34px;
        }
        .pagination-arrow img {
            width: 16px;
            height: 16px;
        }
        .pagination-container {
            justify-content: center;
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
                <li><a href="{{ url('/kelola-menu') }}">Kelola menu</a></li>
                <li><a href="{{ url('/kelola-karyawan') }}">Kelola karyawan</a></li>
                <li><a href="{{ url('/laporan-transaksi') }}" class="active">Laporan transaksi</a></li>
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
                    <input type="text" id="searchTransaksi" placeholder="Cari transaksi..." class="search-input">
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

        <div class="laporan-container">
            <div class="page-header">
                <h1>Laporan Transaksi</h1>
            </div>

            <!-- FILTER -->
            <div class="filter-bar">
                <div class="filter-dropdown-container">
                    <button class="filter-btn" id="filterMetodeBtn">Metode Pembayaran ▼</button>
                    <div class="filter-dropdown-menu" id="filterMetodeMenu">
                        <div data-filter="metode" data-value="all">Semua</div>
                        <div data-filter="metode" data-value="Tunai">Tunai</div>
                        <div data-filter="metode" data-value="QRIS">QRIS</div>
                        <div data-filter="metode" data-value="Transfer">Transfer</div>
                    </div>
                </div>

                <div class="filter-dropdown-container">
                    <button class="filter-btn" id="filterUrutBtn">Urutkan ▼</button>
                    <div class="filter-dropdown-menu" id="filterUrutMenu">
                        <div data-filter="urut" data-value="terbaru">Terbaru (Tanggal)</div>
                        <div data-filter="urut" data-value="terlama">Terlama (Tanggal)</div>
                    </div>
                </div>

                <div class="filter-dropdown-container">
                    <button class="filter-btn" id="filterPeriodeBtn">Periode ▼</button>
                    <div class="filter-dropdown-menu" id="filterPeriodeMenu">
                        <div data-periode="minggu_ini">Minggu ini</div>
                        <div data-periode="minggu_lalu">Minggu lalu</div>
                        <div data-periode="bulan_ini">Bulan ini</div>
                        <div data-periode="bulan_lalu">Bulan lalu</div>
                        <div data-periode="custom">Custom</div>
                    </div>
                </div>

                <div id="customDateRange" style="display: none;" class="filter-date-range">
                    <input type="date" id="startDate" placeholder="Mulai">
                    <span>—</span>
                    <input type="date" id="endDate" placeholder="Selesai">
                </div>
            </div>

            <!-- STATS & CHARTS -->
            <div class="top-stats-row">
                <div class="stats-row">
                    <div class="stat-card">
                        <div class="stat-header"><h4>Pendapatan</h4><div class="stat-badge"><img src="{{ asset('images/arrow.svg') }}" class="stat-arrow"></div></div>
                        <div class="stat-body"><div class="stat-number" id="totalPendapatanStat">Rp 0</div></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-header"><h4>Total pembeli</h4><div class="stat-badge"><img src="{{ asset('images/arrow.svg') }}" class="stat-arrow"></div></div>
                        <div class="stat-body"><div class="stat-number" id="totalPembeliStat">0</div></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-header"><h4>Total pesanan</h4><div class="stat-badge"><img src="{{ asset('images/arrow.svg') }}" class="stat-arrow"></div></div>
                        <div class="stat-body"><div class="stat-number" id="totalPesananStat">0</div></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-header"><h4>Terlaris</h4><div class="stat-badge"><img src="{{ asset('images/arrow.svg') }}" class="stat-arrow"></div></div>
                        <div class="stat-body"><div class="stat-number" id="menuTerlaris">-</div></div>
                    </div>
                </div>

                <div class="charts-row">
                    <div class="chart-container">
                        <div class="chart-title">Pendapatan</div>
                        <div class="chart-wrapper">
                            <div class="y-axis"><span>1jt</span><span>500</span><span>250</span><span>50</span><span>0</span></div>
                            <div class="bar-chart" id="barChart"></div>
                        </div>
                    </div>

                    <!-- DONUT CARD -->
                    <div class="donut-container">
                        <div class="chart-title">Metode pembayaran</div>
                        <div class="donut-wrapper">
                            <div class="donut-chart">
                                <svg width="190" height="190" viewBox="0 0 190 190">
                                    <circle cx="95" cy="95" r="75" fill="none" stroke="#E5E5E5" stroke-width="28" />
                                    <circle id="qrisCircle" cx="95" cy="95" r="75" fill="none" stroke="#FF5B5B" stroke-width="28" stroke-linecap="round" transform="rotate(52 95 95)" />
                                    <circle id="cashCircle" cx="95" cy="95" r="75" fill="none" stroke="#7FA9D4" stroke-width="28" stroke-linecap="round" transform="rotate(52 95 95)" />
                                    <circle id="transferCircle" cx="95" cy="95" r="75" fill="none" stroke="#B46ADE" stroke-width="28" stroke-linecap="round" transform="rotate(52 95 95)" />
                                </svg>
                                <div class="donut-center">
                                    <span id="totalTransactionCount">0</span>
                                    <small>Transaksi</small>
                                </div>
                            </div>
                            <div class="donut-legend">
                                <div class="legend-item">
                                    <span><span class="legend-dot qris"></span> QRIS</span>
                                    <strong id="qrisPercent">0%</strong>
                                </div>
                                <div class="legend-item">
                                    <span><span class="legend-dot cash"></span> Tunai</span>
                                    <strong id="cashPercent">0%</strong>
                                </div>
                                <div class="legend-item">
                                    <span><span class="legend-dot transfer"></span> Transfer</span>
                                    <strong id="transferPercent">0%</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABEL -->
            <div class="table-section">
                <div class="table-header">
                    <h2>Daftar Transaksi</h2>
                    <a href="{{ url('/laporan-transaksi/export') }}" class="btn-download">Download Laporan</a>
                </div>
                <div class="table-container">
                    <table id="transaksiTable">
                        <thead>
                            <tr><th>Kode Transaksi</th><th>Kasir</th><th>Metode</th><th>Total</th><th>Tanggal</th><th>Jumlah Order</th><th>Aksi</th></tr>
                        </thead>
                        <tbody id="transaksiTableBody"></tbody>
                    </table>
                </div>
                <div class="pagination-container" id="paginationContainer"></div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DETAIL -->
<div id="detailModal" class="detail-modal">
    <div class="detail-modal-content">
        <div class="detail-modal-header"><h3>Detail Pesanan</h3><span id="closeModal" style="cursor:pointer;">&times;</span></div>
        <div id="detailContent"></div>
    </div>
</div>

<script>
    (function() {
        const transaksiData = @json($transaksis);

        const searchInput = document.getElementById('searchTransaksi');
        const tbody = document.getElementById('transaksiTableBody');
        const filterMetodeBtn = document.getElementById('filterMetodeBtn');
        const filterUrutBtn = document.getElementById('filterUrutBtn');
        const filterPeriodeBtn = document.getElementById('filterPeriodeBtn');
        const periodeMenu = document.getElementById('filterPeriodeMenu');
        const customDateRangeDiv = document.getElementById('customDateRange');
        const startDateInput = document.getElementById('startDate');
        const endDateInput = document.getElementById('endDate');
        const barChartContainer = document.getElementById('barChart');
        const paginationContainer = document.getElementById('paginationContainer');

        let filterMetode = 'all';
        let filterUrut = 'terbaru';
        let filterStartDate = null;
        let filterEndDate = null;
        let filterSearch = '';
        let currentPeriode = 'minggu_ini';

        const perPage = 30;
        let currentPage = 1;

        function formatYMD(date) {
            let d = new Date(date);
            let year = d.getFullYear();
            let month = String(d.getMonth() + 1).padStart(2, '0');
            let day = String(d.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        function getDayName(date) {
            const days = ['Ming', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
            return days[date.getDay()];
        }

        function getMonthName(month) {
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            return months[month - 1];
        }

        function getWeekStart(date) {
            let d = new Date(date);
            let day = d.getDay();
            let diff = (day === 0 ? 6 : day - 1);
            d.setDate(d.getDate() - diff);
            return d;
        }

        function formatWeekRange(weekStart, weekEnd) {
            let startDay = weekStart.getDate();
            let startMonth = weekStart.getMonth() + 1;
            let endDay = weekEnd.getDate();
            let endMonth = weekEnd.getMonth() + 1;
            if (startMonth === endMonth) {
                return `${startDay}-${endDay} ${getMonthName(startMonth)}`;
            } else {
                return `${startDay}/${startMonth} - ${endDay}/${endMonth}`;
            }
        }

        function formatCurrency(amount) {
            if (amount >= 1_000_000) return (amount / 1_000_000).toFixed(1) + 'jt';
            if (amount >= 1_000) return (amount / 1_000).toFixed(0) + 'k';
            return amount.toString();
        }

        function setDateRange(periode) {
            currentPeriode = periode;
            let today = new Date();
            let start, end;
            switch(periode) {
                case 'minggu_ini':
                    let day = today.getDay();
                    let diff = (day === 0 ? 6 : day - 1);
                    start = new Date(today);
                    start.setDate(today.getDate() - diff);
                    end = new Date(start);
                    end.setDate(start.getDate() + 6);
                    break;
                case 'minggu_lalu':
                    let lastWeekStart = new Date(today);
                    let lastWeekDay = today.getDay();
                    let lastDiff = (lastWeekDay === 0 ? 6 : lastWeekDay - 1);
                    lastWeekStart.setDate(today.getDate() - lastDiff - 7);
                    start = lastWeekStart;
                    end = new Date(start);
                    end.setDate(start.getDate() + 6);
                    break;
                case 'bulan_ini':
                    start = new Date(today.getFullYear(), today.getMonth(), 1);
                    end = new Date(today.getFullYear(), today.getMonth() + 1, 0);
                    break;
                case 'bulan_lalu':
                    start = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                    end = new Date(today.getFullYear(), today.getMonth(), 0);
                    break;
                default:
                    return;
            }
            filterStartDate = formatYMD(start);
            filterEndDate = formatYMD(end);
            if(startDateInput && endDateInput) {
                startDateInput.value = filterStartDate;
                endDateInput.value = filterEndDate;
            }
            currentPage = 1;
            renderTable();
        }

        if (filterPeriodeBtn && periodeMenu) {
            filterPeriodeBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                document.querySelectorAll('.filter-dropdown-menu.show').forEach(m => m.classList.remove('show'));
                periodeMenu.classList.toggle('show');
            });
            periodeMenu.querySelectorAll('div').forEach(item => {
                item.addEventListener('click', () => {
                    let periode = item.getAttribute('data-periode');
                    filterPeriodeBtn.innerText = item.innerText + ' ▼';
                    if (periode === 'custom') {
                        customDateRangeDiv.style.display = 'flex';
                        filterStartDate = null;
                        filterEndDate = null;
                        if(startDateInput) startDateInput.value = '';
                        if(endDateInput) endDateInput.value = '';
                        currentPage = 1;
                        renderTable();
                    } else {
                        customDateRangeDiv.style.display = 'none';
                        setDateRange(periode);
                    }
                    periodeMenu.classList.remove('show');
                });
            });
        }

        if(startDateInput && endDateInput) {
            const applyCustomRange = () => {
                if(startDateInput.value && endDateInput.value) {
                    filterStartDate = startDateInput.value;
                    filterEndDate = endDateInput.value;
                    currentPeriode = 'custom';
                    currentPage = 1;
                    renderTable();
                }
            };
            startDateInput.addEventListener('change', applyCustomRange);
            endDateInput.addEventListener('change', applyCustomRange);
        }

        function getFilteredData() {
            let data = [...transaksiData];
            if (filterMetode !== 'all') data = data.filter(t => t.metode === filterMetode);
            if (filterStartDate && filterEndDate) {
                data = data.filter(t => {
                    let tgl = t.tanggal.split(' ')[0];
                    return tgl >= filterStartDate && tgl <= filterEndDate;
                });
            }
            if (filterSearch) data = data.filter(t => t.id.toLowerCase().includes(filterSearch) || t.kasir.toLowerCase().includes(filterSearch));
            if (filterUrut === 'terbaru') data.sort((a,b) => new Date(b.tanggal) - new Date(a.tanggal));
            else data.sort((a,b) => new Date(a.tanggal) - new Date(b.tanggal));
            return data;
        }

        function renderPagination(totalItems) {
            const totalPages = Math.ceil(totalItems / perPage);
            if (totalPages <= 1) {
                paginationContainer.innerHTML = '';
                return;
            }

            let html = '';
            html += `<button class="pagination-arrow ${currentPage <= 1 ? 'disabled' : ''}" data-page="prev">
                <img src="{{ asset('images/icon/back.svg') }}" alt="Back">
            </button>`;

            const maxVisible = 7;
            let startPage = 1;
            let endPage = totalPages;

            if (totalPages > maxVisible) {
                const half = Math.floor(maxVisible / 2);
                if (currentPage <= half) {
                    startPage = 1;
                    endPage = maxVisible;
                } else if (currentPage + half >= totalPages) {
                    startPage = totalPages - maxVisible + 1;
                    endPage = totalPages;
                } else {
                    startPage = currentPage - half;
                    endPage = currentPage + half;
                }
            }

            if (startPage > 1) {
                html += `<button class="pagination-item" data-page="1">1</button>`;
                if (startPage > 2) {
                    html += `<span class="pagination-ellipsis">…</span>`;
                }
            }

            for (let i = startPage; i <= endPage; i++) {
                const active = i === currentPage ? 'active' : '';
                html += `<button class="pagination-item ${active}" data-page="${i}">${i}</button>`;
            }

            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    html += `<span class="pagination-ellipsis">…</span>`;
                }
                html += `<button class="pagination-item" data-page="${totalPages}">${totalPages}</button>`;
            }

            html += `<button class="pagination-arrow ${currentPage >= totalPages ? 'disabled' : ''}" data-page="next">
                <img src="{{ asset('images/icon/next.svg') }}" alt="Next">
            </button>`;

            paginationContainer.innerHTML = html;

            paginationContainer.querySelectorAll('[data-page]').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const page = this.dataset.page;
                    if (page === 'prev') {
                        if (currentPage > 1) currentPage--;
                        else return;
                    } else if (page === 'next') {
                        if (currentPage < totalPages) currentPage++;
                        else return;
                    } else {
                        currentPage = parseInt(page);
                    }
                    renderTable();
                });
            });
        }

        function getBestSellingMenu(transactions) {
            const menuCount = new Map();
            transactions.forEach(trx => {
                trx.details.forEach(detail => {
                    const menuName = detail.menu;
                    const qty = detail.jumlah;
                    menuCount.set(menuName, (menuCount.get(menuName) || 0) + qty);
                });
            });
            if (menuCount.size === 0) return '-';
            let bestMenu = null, maxQty = 0;
            for (let [menu, qty] of menuCount) {
                if (qty > maxQty) { maxQty = qty; bestMenu = menu; }
            }
            return bestMenu;
        }

        function renderBarChart(transactions) {
            if (!barChartContainer) return;

            let startDate, endDate;
            if (filterStartDate && filterEndDate) {
                startDate = new Date(filterStartDate);
                endDate = new Date(filterEndDate);
            } else {
                if (transactions.length === 0) {
                    barChartContainer.innerHTML = '<div style="text-align:center; width:100%;">Tidak ada data</div>';
                    return;
                }
                let minDate = new Date(Math.min(...transactions.map(t => new Date(t.tanggal))));
                let maxDate = new Date(Math.max(...transactions.map(t => new Date(t.tanggal))));
                startDate = minDate;
                endDate = maxDate;
            }

            const dailyMap = new Map();
            transactions.forEach(t => {
                const dateKey = t.tanggal.split(' ')[0];
                dailyMap.set(dateKey, (dailyMap.get(dateKey) || 0) + t.total);
            });

            let diffDays = Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24)) + 1;

            // CEK APAKAH FILTER MINGGU (minggu_ini atau minggu_lalu)
            const isWeekFilter = currentPeriode === 'minggu_ini' || currentPeriode === 'minggu_lalu';

            // JIKA FILTER MINGGU → PAKAI NAMA HARI
            if (isWeekFilter && diffDays <= 7) {
                let dateArray = [];
                let current = new Date(startDate);
                while (current <= endDate) {
                    dateArray.push(new Date(current));
                    current.setDate(current.getDate() + 1);
                }
                
                const barData = dateArray.map(date => ({
                    label: getDayName(date),
                    total: dailyMap.get(formatYMD(date)) || 0
                }));
                
                barChartContainer.innerHTML = '';
                const maxScale = 1000000;
                barData.forEach(item => {
                    let heightPercent = (item.total / maxScale) * 100;
                    if (heightPercent > 100) heightPercent = 100;
                    const barItem = document.createElement('div');
                    barItem.className = 'bar-item';
                    barItem.innerHTML = `
                        <div class="bar" style="height: ${heightPercent}%;"></div>
                        <div class="bar-label">${item.label}</div>
                        <div class="bar-label" style="font-size:10px">Rp ${formatCurrency(item.total)}</div>
                    `;
                    barChartContainer.appendChild(barItem);
                });
                return;
            }

            // JIKA DIFF DAYS <= 14 → PAKAI TANGGAL
            if (diffDays <= 14) {
                let dateArray = [];
                let current = new Date(startDate);
                while (current <= endDate) {
                    dateArray.push(formatYMD(current));
                    current.setDate(current.getDate() + 1);
                }
                const barData = dateArray.map(date => ({
                    label: `${new Date(date).getDate()}/${new Date(date).getMonth()+1}`,
                    total: dailyMap.get(date) || 0
                }));
                barChartContainer.innerHTML = '';
                const maxScale = 1000000;
                barData.forEach(item => {
                    let heightPercent = (item.total / maxScale) * 100;
                    if (heightPercent > 100) heightPercent = 100;
                    const barItem = document.createElement('div');
                    barItem.className = 'bar-item';
                    barItem.innerHTML = `
                        <div class="bar" style="height: ${heightPercent}%;"></div>
                        <div class="bar-label">${item.label}</div>
                        <div class="bar-label" style="font-size:10px">Rp ${formatCurrency(item.total)}</div>
                    `;
                    barChartContainer.appendChild(barItem);
                });
                return;
            }

            // LEBIH DARI 14 HARI → GROUP PER MINGGU
            let weeks = [];
            let weekStart = new Date(startDate);
            while (weekStart <= endDate) {
                let weekEnd = new Date(weekStart);
                weekEnd.setDate(weekStart.getDate() + 6);
                if (weekEnd > endDate) weekEnd = endDate;

                let weekTotal = 0;
                let d = new Date(weekStart);
                while (d <= weekEnd) {
                    let key = formatYMD(d);
                    weekTotal += dailyMap.get(key) || 0;
                    d.setDate(d.getDate() + 1);
                }
                weeks.push({
                    label: formatWeekRange(weekStart, weekEnd),
                    total: weekTotal
                });
                weekStart.setDate(weekStart.getDate() + 7);
            }

            barChartContainer.innerHTML = '';
            const maxScale = 1000000;
            weeks.forEach(item => {
                let heightPercent = (item.total / maxScale) * 100;
                if (heightPercent > 100) heightPercent = 100;
                const barItem = document.createElement('div');
                barItem.className = 'bar-item';
                barItem.innerHTML = `
                    <div class="bar" style="height: ${heightPercent}%;"></div>
                    <div class="bar-label">${item.label}</div>
                    <div class="bar-label" style="font-size:10px">Rp ${formatCurrency(item.total)}</div>
                `;
                barChartContainer.appendChild(barItem);
            });
        }

        function renderDonutChart(data) {
            const qris = data.filter(t => t.metode === 'QRIS').length;
            const cash = data.filter(t => t.metode === 'Tunai').length;
            const transfer = data.filter(t => t.metode === 'Transfer').length;
            const total = qris + cash + transfer;

            document.getElementById('totalTransactionCount').innerText = total;

            const radius = 75;
            const circumference = 2 * Math.PI * radius;
            const qrisCircle = document.getElementById('qrisCircle');
            const cashCircle = document.getElementById('cashCircle');
            const transferCircle = document.getElementById('transferCircle');
            const qrisPercentEl = document.getElementById('qrisPercent');
            const cashPercentEl = document.getElementById('cashPercent');
            const transferPercentEl = document.getElementById('transferPercent');
            const GAP = 12;

            if (total === 0) {
                qrisCircle.style.strokeDasharray = `0 ${circumference}`;
                cashCircle.style.strokeDasharray = `0 ${circumference}`;
                transferCircle.style.strokeDasharray = `0 ${circumference}`;
                qrisPercentEl.innerText = '0%';
                cashPercentEl.innerText = '0%';
                transferPercentEl.innerText = '0%';
                return;
            }

            const qrisPercent = qris / total;
            const cashPercent = cash / total;
            const transferPercent = transfer / total;

            qrisPercentEl.innerText = Math.round(qrisPercent * 100) + '%';
            cashPercentEl.innerText = Math.round(cashPercent * 100) + '%';
            transferPercentEl.innerText = Math.round(transferPercent * 100) + '%';

            const qrisLength = (circumference * qrisPercent) - GAP;
            const cashLength = (circumference * cashPercent) - GAP;
            const transferLength = (circumference * transferPercent) - GAP;

            qrisCircle.style.strokeDasharray = `${qrisLength} ${circumference}`;
            cashCircle.style.strokeDasharray = `${cashLength} ${circumference}`;
            transferCircle.style.strokeDasharray = `${transferLength} ${circumference}`;
            qrisCircle.style.strokeDashoffset = 0;
            cashCircle.style.strokeDashoffset = -(qrisLength + GAP);
            transferCircle.style.strokeDashoffset = -(qrisLength + cashLength + GAP * 2);
        }

        function updateStats(data) {
            const totalPendapatan = data.reduce((sum, t) => sum + t.total, 0);
            const totalPesanan = data.length;
            const uniquePembeli = new Set(data.map(t => t.id)).size;
            document.getElementById('totalPendapatanStat').innerText = 'Rp ' + totalPendapatan.toLocaleString('id-ID');
            document.getElementById('totalPesananStat').innerText = totalPesanan;
            document.getElementById('totalPembeliStat').innerText = uniquePembeli;
            document.getElementById('menuTerlaris').innerText = getBestSellingMenu(data);
            renderBarChart(data);
            renderDonutChart(data);
        }

        function renderTable() {
            const allData = getFilteredData();
            const totalItems = allData.length;
            const totalPages = Math.ceil(totalItems / perPage);

            if (currentPage > totalPages) currentPage = totalPages;
            if (currentPage < 1) currentPage = 1;

            const startIndex = (currentPage - 1) * perPage;
            const endIndex = Math.min(startIndex + perPage, totalItems);
            const pageData = allData.slice(startIndex, endIndex);

            tbody.innerHTML = '';
            pageData.forEach(trx => {
                const row = tbody.insertRow();
                row.insertCell(0).innerText = trx.id;
                row.insertCell(1).innerText = trx.kasir;
                row.insertCell(2).innerText = trx.metode;
                row.insertCell(3).innerText = 'Rp ' + trx.total.toLocaleString('id-ID');
                row.insertCell(4).innerText = trx.tanggal;
                row.insertCell(5).innerText = trx.jumlah_order;
                const btnCell = row.insertCell(6);
                const btn = document.createElement('button');
                btn.innerText = 'Show';
                btn.className = 'btn-show';
                btn.dataset.transaksi = JSON.stringify(trx);
                btn.onclick = function() {
                    showDetail(JSON.parse(this.dataset.transaksi));
                };
                btnCell.appendChild(btn);
            });

            updateStats(allData);
            renderPagination(totalItems);
        }

        function showDetail(transaksi) {
            const modal = document.getElementById('detailModal');
            const content = document.getElementById('detailContent');

            let html = `
                <table class="detail-table">
                    <thead>
                        <tr>
                            <th>ID Transaksi</th>
                            <th></th>
                            <th>Nama Menu</th>
                            <th>Jumlah</th>
                            <th>Kasir</th>
                            <th>Metode</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            transaksi.details.forEach(d => {
                const imgSrc = d.gambar_url || '{{ asset('images/default-product.png') }}';
                html += `
                    <tr>
                        <td>${transaksi.id}</td>
                        <td><img src="${imgSrc}" alt="${d.menu}" onerror="this.src='{{ asset('images/default-product.png') }}'"></td>
                        <td>${d.menu}</td>
                        <td>${d.jumlah}</td>
                        <td>${transaksi.kasir}</td>
                        <td>${transaksi.metode}</td>
                        <td>Rp ${d.subtotal.toLocaleString('id-ID')}</td>
                    </tr>
                `;
            });

            html += `</tbody></table>`;
            content.innerHTML = html;
            modal.style.display = 'flex';
        }

        document.getElementById('closeModal').onclick = () => document.getElementById('detailModal').style.display = 'none';
        window.onclick = (e) => { if (e.target === document.getElementById('detailModal')) document.getElementById('detailModal').style.display = 'none'; };

        function setupDropdown(btnId, menuId, callback) {
            const btn = document.getElementById(btnId);
            const menu = document.getElementById(menuId);
            if (!btn || !menu) return;
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                document.querySelectorAll('.filter-dropdown-menu.show').forEach(m => m.classList.remove('show'));
                menu.classList.toggle('show');
            });
            menu.querySelectorAll('div').forEach(item => {
                item.addEventListener('click', () => {
                    const val = item.getAttribute('data-value');
                    callback(val);
                    menu.classList.remove('show');
                    btn.innerText = item.innerText + ' ▼';
                });
            });
        }

        setupDropdown('filterMetodeBtn', 'filterMetodeMenu', (val) => {
            filterMetode = val;
            currentPage = 1;
            renderTable();
        });
        setupDropdown('filterUrutBtn', 'filterUrutMenu', (val) => {
            filterUrut = val;
            currentPage = 1;
            renderTable();
        });

        searchInput.addEventListener('input', () => {
            filterSearch = searchInput.value.toLowerCase();
            currentPage = 1;
            renderTable();
        });

        // INISIALISASI
        setDateRange('minggu_ini');

        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('splitToggle');
        if (toggleBtn) toggleBtn.addEventListener('click', () => sidebar.classList.toggle('collapsed'));

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.filter-dropdown-container')) {
                document.querySelectorAll('.filter-dropdown-menu.show').forEach(m => m.classList.remove('show'));
            }
        });
    })();
</script>
@endsection
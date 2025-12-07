<?php
require_once 'config.php';
include 'header.php';

// ============================================
// ✅ QUERY FINAL YANG OPTIMAL
// ============================================

// Master Data Counts
$query_kategori = "SELECT COUNT(*) as total FROM kategorin10004";
$query_penerbit = "SELECT COUNT(*) as total FROM penerbitn10004";
$query_buku = "SELECT COUNT(*) as total FROM bukun10004";
$query_pelanggan = "SELECT COUNT(*) as total FROM pelanggann10004";
$query_transaksi = "SELECT COUNT(*) as total FROM transaksin10004";
$query_detail = "SELECT COUNT(*) as total FROM detail_transaksin10004";

// ✅ STATISTIK PENJUALAN - Menggunakan tabel transaksin10004 karena sudah sync
$query_total_penjualan = "SELECT COALESCE(SUM(total_bayar), 0) as total 
                          FROM transaksin10004";

$query_buku_terjual = "SELECT COALESCE(SUM(qty), 0) as total 
                       FROM detail_transaksin10004";

$query_avg_transaksi = "SELECT COALESCE(AVG(total_bayar), 0) as rata 
                        FROM transaksin10004";

$query_pelanggan_aktif = "SELECT COUNT(DISTINCT id_pelanggan) as total 
                          FROM transaksin10004 
                          WHERE id_pelanggan IS NOT NULL";

// ============================================
// EKSEKUSI QUERY
// ============================================

$result_kategori = mysqli_query($conn, $query_kategori);
$result_penerbit = mysqli_query($conn, $query_penerbit);
$result_buku = mysqli_query($conn, $query_buku);
$result_pelanggan = mysqli_query($conn, $query_pelanggan);
$result_transaksi = mysqli_query($conn, $query_transaksi);
$result_detail = mysqli_query($conn, $query_detail);
$result_total = mysqli_query($conn, $query_total_penjualan);
$result_buku_terjual = mysqli_query($conn, $query_buku_terjual);
$result_avg = mysqli_query($conn, $query_avg_transaksi);
$result_pelanggan_aktif = mysqli_query($conn, $query_pelanggan_aktif);

// Ambil data
$kategori = mysqli_fetch_assoc($result_kategori);
$penerbit = mysqli_fetch_assoc($result_penerbit);
$buku = mysqli_fetch_assoc($result_buku);
$pelanggan = mysqli_fetch_assoc($result_pelanggan);
$transaksi = mysqli_fetch_assoc($result_transaksi);
$detail_transaksi = mysqli_fetch_assoc($result_detail);
$total_penjualan = mysqli_fetch_assoc($result_total);
$buku_terjual = mysqli_fetch_assoc($result_buku_terjual);
$avg_transaksi = mysqli_fetch_assoc($result_avg);
$pelanggan_aktif_data = mysqli_fetch_assoc($result_pelanggan_aktif);

// Format untuk tampilan
$total_penjualan_value = $total_penjualan['total'];
$total_buku_terjual = $buku_terjual['total'];
$rata_transaksi = $avg_transaksi['rata'] > 0 ? number_format($avg_transaksi['rata'], 0, ',', '.') : '0';

// ... lanjutkan dengan tampilan HTML/CSS yang sama
?>

<style>
    /* ============================================
       DASHBOARD SPECIFIC STYLES
       ============================================ */
    /* Dashboard Cards Grid */
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
        margin-bottom: 35px;
    }

    /* Stat Card Styles */
    .stat-card {
        background: linear-gradient(135deg, var(--white) 0%, #fefdfb 100%);
        border-radius: var(--border-radius-lg);
        box-shadow: var(--card-shadow);
        padding: 30px;
        transition: all var(--transition-speed) var(--transition-smooth);
        position: relative;
        overflow: hidden;
        border: 1px solid var(--pearl);
        height: 100%;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--marigold), var(--buff));
    }

    .stat-card:hover {
        transform: translateY(-10px);
        box-shadow: var(--hover-shadow);
        border-color: var(--buff);
    }

    .stat-card-content {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 20px;
    }

    .stat-card-icon {
        width: 70px;
        height: 70px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        color: white;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        position: relative;
        overflow: hidden;
    }

    .stat-card-icon::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.3), transparent);
    }

    .stat-card-icon-primary {
        background: linear-gradient(135deg, var(--marigold) 0%, var(--marigold-dark) 100%);
    }

    .stat-card-icon-success {
        background: linear-gradient(135deg, var(--police-blue) 0%, var(--police-blue-dark) 100%);
    }

    .stat-card-icon-info {
        background: linear-gradient(135deg, var(--buff) 0%, var(--marigold-light) 100%);
    }

    .stat-card-icon-warning {
        background: linear-gradient(135deg, var(--citrine-brown) 0%, var(--citrine-light) 100%);
    }

    .stat-card-icon-danger {
        background: linear-gradient(135deg, #dc3545 0%, #bd2130 100%);
    }

    .stat-card-icon-indigo {
        background: linear-gradient(135deg, #6610f2 0%, #4a08b5 100%);
    }

    .stat-card-numbers h3 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 8px;
        line-height: 1;
        background: linear-gradient(135deg, var(--police-blue-dark), var(--police-blue));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .stat-card-numbers p {
        color: var(--police-blue-light);
        font-size: 15px;
        margin-bottom: 0;
        font-weight: 500;
    }

    .stat-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid var(--pearl);
    }

    .stat-card-footer .btn {
        padding: 8px 20px;
        font-size: 14px;
    }

    /* Quick Stats Row */
    .quick-stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .quick-stat-card {
        background: linear-gradient(135deg, var(--white) 0%, #fefdfb 100%);
        border-radius: var(--border-radius-lg);
        padding: 25px;
        box-shadow: var(--card-shadow);
        border: 1px solid var(--pearl);
        transition: all var(--transition-speed) var(--transition-smooth);
    }

    .quick-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--hover-shadow);
        border-color: var(--buff);
    }

    .quick-stat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .quick-stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: white;
    }

    .quick-stat-icon-sales {
        background: linear-gradient(135deg, var(--marigold) 0%, var(--marigold-dark) 100%);
    }

    .quick-stat-icon-books {
        background: linear-gradient(135deg, var(--police-blue) 0%, var(--police-blue-dark) 100%);
    }

    .quick-stat-icon-avg {
        background: linear-gradient(135deg, var(--citrine-brown) 0%, var(--citrine-light) 100%);
    }

    .quick-stat-icon-tables {
        background: linear-gradient(135deg, #6f42c1 0%, #563d7c 100%);
    }

    .quick-stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--police-blue-dark);
        margin-bottom: 5px;
    }

    .quick-stat-label {
        color: var(--police-blue-light);
        font-size: 14px;
        font-weight: 500;
    }

    /* ============================================
       DASHBOARD LAPORAN SECTION
       ============================================ */
    .reports-section {
        margin-top: 40px;
    }
    
    .report-card {
        background: linear-gradient(135deg, var(--white) 0%, #fefdfb 100%);
        border-radius: var(--border-radius-lg);
        padding: 30px;
        box-shadow: var(--card-shadow);
        border: 2px solid transparent;
        transition: all var(--transition-speed) var(--transition-smooth);
        height: 100%;
        position: relative;
        overflow: hidden;
    }
    
    .report-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--marigold), var(--buff));
    }
    
    .report-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--hover-shadow);
        border-color: var(--buff);
    }
    
    .report-icon {
        width: 70px;
        height: 70px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        color: white;
        margin-bottom: 20px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }
    
    .report-icon-buku {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
    }
    
    .report-icon-kategori {
        background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
    }
    
    .report-icon-pelanggan {
        background: linear-gradient(135deg, #dc3545 0%, #bd2130 100%);
    }
    
    .report-icon-periode {
        background: linear-gradient(135deg, var(--marigold) 0%, var(--marigold-dark) 100%);
    }
    
    .report-content h4 {
        font-weight: 700;
        color: var(--police-blue-dark);
        margin-bottom: 10px;
        font-size: 1.4rem;
    }
    
    .report-content p {
        color: var(--police-blue-light);
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 20px;
    }
    
    .report-features {
        list-style: none;
        padding: 0;
        margin: 0 0 20px 0;
    }
    
    .report-features li {
        padding: 6px 0;
        border-bottom: 1px dashed var(--pearl);
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
    }
    
    .report-features li:last-child {
        border-bottom: none;
    }
    
    .report-features li i {
        color: var(--marigold);
        font-size: 12px;
    }
    
    .report-btn {
        width: 100%;
        padding: 12px;
        font-weight: 600;
        border-radius: var(--border-radius);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all var(--transition-speed) var(--transition-smooth);
    }

    /* Responsive Dashboard */
    @media (max-width: 1200px) {
        .dashboard-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        }
    }

    @media (max-width: 768px) {
        .dashboard-grid {
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .stat-card {
            padding: 25px 20px;
        }
        
        .stat-card-icon {
            width: 60px;
            height: 60px;
            font-size: 28px;
        }
        
        .stat-card-numbers h3 {
            font-size: 2rem;
        }
        
        .report-card {
            padding: 25px 20px;
        }
        
        .report-icon {
            width: 60px;
            height: 60px;
            font-size: 28px;
        }
        
        .report-content h4 {
            font-size: 1.3rem;
        }
    }

    @media (max-width: 576px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
        
        .quick-stats-row {
            grid-template-columns: 1fr;
        }
        
        .stat-card-icon {
            width: 55px;
            height: 55px;
            font-size: 24px;
        }
    }
</style>

<div class="row">
    <div class="col-md-12">
        <h2 class="page-title">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard Sistem Manajemen Toko Buku</span>
        </h2>
        <p class="lead text-muted">Selamat datang di sistem manajemen toko buku untuk UAS Implementasi Basis Data.</p>
    </div>
</div>

<!-- Statistic Cards Grid -->
<div class="dashboard-grid">
    <!-- Kategori -->
    <div class="stat-card">
        <div class="stat-card-content">
            <div class="stat-card-numbers">
                <h3><?php echo $kategori['total']; ?></h3>
                <p>Kategori Buku</p>
            </div>
            <div class="stat-card-icon stat-card-icon-primary">
                <i class="fas fa-tags"></i>
            </div>
        </div>
        <div class="stat-card-footer">
            <span class="badge bg-primary">Master Data</span>
            <a href="kategoriN10004.php" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-eye me-1"></i> Lihat
            </a>
        </div>
    </div>
    
    <!-- Penerbit -->
    <div class="stat-card">
        <div class="stat-card-content">
            <div class="stat-card-numbers">
                <h3><?php echo $penerbit['total']; ?></h3>
                <p>Penerbit</p>
            </div>
            <div class="stat-card-icon stat-card-icon-success">
                <i class="fas fa-building"></i>
            </div>
        </div>
        <div class="stat-card-footer">
            <span class="badge bg-success">Master Data</span>
            <a href="penerbitN10004.php" class="btn btn-outline-success btn-sm">
                <i class="fas fa-eye me-1"></i> Lihat
            </a>
        </div>
    </div>
    
    <!-- Buku -->
    <div class="stat-card">
        <div class="stat-card-content">
            <div class="stat-card-numbers">
                <h3><?php echo $buku['total']; ?></h3>
                <p>Buku</p>
            </div>
            <div class="stat-card-icon stat-card-icon-info">
                <i class="fas fa-book"></i>
            </div>
        </div>
        <div class="stat-card-footer">
            <span class="badge bg-info">Master Data</span>
            <a href="bukuN10004.php" class="btn btn-outline-info btn-sm">
                <i class="fas fa-eye me-1"></i> Lihat
            </a>
        </div>
    </div>
    
    <!-- Pelanggan -->
    <div class="stat-card">
        <div class="stat-card-content">
            <div class="stat-card-numbers">
                <h3><?php echo $pelanggan['total']; ?></h3>
                <p>Pelanggan</p>
            </div>
            <div class="stat-card-icon stat-card-icon-warning">
                <i class="fas fa-users"></i>
            </div>
        </div>
        <div class="stat-card-footer">
            <span class="badge bg-warning">Master Data</span>
            <a href="pelangganN10004.php" class="btn btn-outline-warning btn-sm">
                <i class="fas fa-eye me-1"></i> Lihat
            </a>
        </div>
    </div>
    
    <!-- Transaksi -->
    <div class="stat-card">
        <div class="stat-card-content">
            <div class="stat-card-numbers">
                <h3><?php echo $transaksi['total']; ?></h3>
                <p>Transaksi</p>
            </div>
            <div class="stat-card-icon stat-card-icon-danger">
                <i class="fas fa-shopping-cart"></i>
            </div>
        </div>
        <div class="stat-card-footer">
            <span class="badge bg-danger">Transaksi</span>
            <a href="transaksiN10004.php" class="btn btn-outline-danger btn-sm">
                <i class="fas fa-eye me-1"></i> Lihat
            </a>
        </div>
    </div>
    
    <!-- Detail Transaksi -->
    <div class="stat-card">
        <div class="stat-card-content">
            <div class="stat-card-numbers">
                <h3><?php echo $detail_transaksi['total']; ?></h3>
                <p>Detail Transaksi</p>
            </div>
            <div class="stat-card-icon stat-card-icon-indigo">
                <i class="fas fa-list-alt"></i>
            </div>
        </div>
        <div class="stat-card-footer">
            <span class="badge bg-indigo">Transaksi</span>
            <a href="detail_transaksiN10004.php" class="btn btn-outline-indigo btn-sm">
                <i class="fas fa-eye me-1"></i> Lihat
            </a>
        </div>
    </div>
</div>

<!-- Quick Stats Row -->
<div class="quick-stats-row">
    <!-- Total Penjualan -->
    <div class="quick-stat-card">
        <div class="quick-stat-header">
            <div>
                <div class="quick-stat-value">Rp <?php echo number_format($total_penjualan_value, 0, ',', '.'); ?></div>
                <div class="quick-stat-label">Total Penjualan</div>
            </div>
            <div class="quick-stat-icon quick-stat-icon-sales">
                <i class="fas fa-money-bill-wave"></i>
            </div>
        </div>
        <div class="mt-3">
            <small class="text-muted"><i class="fas fa-chart-line me-1"></i> Total pendapatan toko</small>
        </div>
    </div>
    
    <!-- Buku Terjual -->
    <div class="quick-stat-card">
        <div class="quick-stat-header">
            <div>
                <div class="quick-stat-value"><?php echo $total_buku_terjual; ?></div>
                <div class="quick-stat-label">Buku Terjual</div>
            </div>
            <div class="quick-stat-icon quick-stat-icon-books">
                <i class="fas fa-book-open"></i>
            </div>
        </div>
        <div class="mt-3">
            <small class="text-muted"><i class="fas fa-chart-bar me-1"></i> Total unit terjual</small>
        </div>
    </div>
    
    <!-- Pelanggan Aktif -->
    <div class="quick-stat-card">
        <div class="quick-stat-header">
            <div>
                <div class="quick-stat-value"><?php echo $pelanggan_aktif_data['total']; ?></div>
                <div class="quick-stat-label">Pelanggan Aktif</div>
            </div>
            <div class="quick-stat-icon quick-stat-icon-avg">
                <i class="fas fa-user-check"></i>
            </div>
        </div>
        <div class="mt-3">
            <small class="text-muted"><i class="fas fa-users me-1"></i> Pernah melakukan transaksi</small>
        </div>
    </div>
    
    <!-- Rata-rata Transaksi -->
    <div class="quick-stat-card">
        <div class="quick-stat-header">
            <div>
                <div class="quick-stat-value">Rp <?php echo $rata_transaksi; ?></div>
                <div class="quick-stat-label">Rata-rata Transaksi</div>
            </div>
            <div class="quick-stat-icon quick-stat-icon-tables">
                <i class="fas fa-chart-line"></i>
            </div>
        </div>
        <div class="mt-3">
            <small class="text-muted"><i class="fas fa-calculator me-1"></i> Rata-rata per transaksi</small>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- ✅ LAPORAN SECTION -->
<!-- ============================================ -->
<div class="reports-section">
    <div class="row mb-4">
        <div class="col-md-12">
            <h3 class="page-title">
                <i class="fas fa-chart-bar"></i>
                <span>Sistem Laporan Penjualan</span>
            </h3>
            <p class="lead text-muted">Akses cepat ke 4 jenis laporan penjualan dengan filter dan visualisasi data.</p>
        </div>
    </div>
    
    <div class="row">
        <!-- Laporan Per Buku -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="report-card">
                <div class="report-icon report-icon-buku">
                    <i class="fas fa-book"></i>
                </div>
                <div class="report-content">
                    <h4>Laporan Per Buku</h4>
                    <p>Analisis penjualan berdasarkan judul buku. Lihat buku terlaris dan kontribusi pendapatan.</p>
                    
                    <ul class="report-features">
                        <li><i class="fas fa-check"></i> Qty terjual per buku</li>
                        <li><i class="fas fa-check"></i> Total omzet per buku</li>
                        <li><i class="fas fa-check"></i> Persentase kontribusi</li>
                        <li><i class="fas fa-check"></i> Chart visualisasi</li>
                    </ul>
                    
                    <a href="laporan_bukuN10004.php" class="btn btn-primary report-btn">
                        <i class="fas fa-external-link-alt"></i> Buka Laporan
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Laporan Per Kategori -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="report-card">
                <div class="report-icon report-icon-kategori">
                    <i class="fas fa-tags"></i>
                </div>
                <div class="report-content">
                    <h4>Laporan Per Kategori</h4>
                    <p>Analisis penjualan berdasarkan kategori buku. Identifikasi kategori paling diminati.</p>
                    
                    <ul class="report-features">
                        <li><i class="fas fa-check"></i> Buku terjual per kategori</li>
                        <li><i class="fas fa-check"></i> Omzet per kategori</li>
                        <li><i class="fas fa-check"></i> Pie chart distribusi</li>
                        <li><i class="fas fa-check"></i> Jumlah transaksi</li>
                    </ul>
                    
                    <a href="laporan_kategoriN10004.php" class="btn btn-success report-btn">
                        <i class="fas fa-external-link-alt"></i> Buka Laporan
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Laporan Per Pelanggan -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="report-card">
                <div class="report-icon report-icon-pelanggan">
                    <i class="fas fa-users"></i>
                </div>
                <div class="report-content">
                    <h4>Laporan Per Pelanggan</h4>
                    <p>Analisis pembelian berdasarkan pelanggan. Identifikasi pelanggan setia dan big spender.</p>
                    
                    <ul class="report-features">
                        <li><i class="fas fa-check"></i> Jumlah transaksi</li>
                        <li><i class="fas fa-check"></i> Total belanja</li>
                        <li><i class="fas fa-check"></i> Ranking pelanggan</li>
                        <li><i class="fas fa-check"></i> Avatar & inisial</li>
                    </ul>
                    
                    <a href="laporan_pelangganN10004.php" class="btn btn-danger report-btn">
                        <i class="fas fa-external-link-alt"></i> Buka Laporan
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Laporan Per Periode -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="report-card">
                <div class="report-icon report-icon-periode">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="report-content">
                    <h4>Laporan Per Periode</h4>
                    <p>Analisis tren penjualan berdasarkan waktu. Tersedia pilihan hari, minggu, bulan, tahun.</p>
                    
                    <ul class="report-features">
                        <li><i class="fas fa-check"></i> Filter periode fleksibel</li>
                        <li><i class="fas fa-check"></i> Line chart trend</li>
                        <li><i class="fas fa-check"></i> Rata-rata transaksi</li>
                        <li><i class="fas fa-check"></i> Perbandingan periode</li>
                    </ul>
                    
                    <a href="laporan_periodeN10004.php" class="btn btn-warning report-btn">
                        <i class="fas fa-external-link-alt"></i> Buka Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
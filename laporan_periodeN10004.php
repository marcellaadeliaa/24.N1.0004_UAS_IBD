<?php
// laporan_periodeN10004.php - Laporan Penjualan Per Periode (FIXED ONLY_FULL_GROUP_BY)
// NIM: 24.N1.0004
// NAMA: Marcella Adelia Putri

require_once 'config.php';
include 'header.php';

// Parameter periode (hari/minggu/bulan/tahun)
$period_type = isset($_GET['period_type']) ? clean_input($_GET['period_type']) : 'hari';

// Filter tanggal OPSIONAL
$use_filter = isset($_GET['use_filter']) && $_GET['use_filter'] == '1';
$start_date = isset($_GET['start_date']) ? clean_input($_GET['start_date']) : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? clean_input($_GET['end_date']) : date('Y-m-t');

if ($use_filter) {
    if (!validateDate($start_date) || !validateDate($end_date)) {
        die("Format tanggal tidak valid");
    }
    if (strtotime($start_date) > strtotime($end_date)) {
        die("Tanggal mulai tidak boleh lebih besar dari tanggal akhir");
    }
}

function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

// Validasi period_type
$valid_periods = ['hari', 'minggu', 'bulan', 'tahun'];
if (!in_array($period_type, $valid_periods)) {
    $period_type = 'hari';
}

// --- FIX: Menggunakan MIN() untuk kolom SELECT agar kompatibel dengan ONLY_FULL_GROUP_BY ---
switch($period_type) {
    case 'hari':
        $group_by = "DATE(t.tgl_transaksi)";
        // Kita ambil tanggal MIN (awal) dalam grup tersebut untuk keperluan label & sorting
        $date_format = "DATE_FORMAT(MIN(t.tgl_transaksi), '%Y-%m-%d')"; 
        $label_format = "DATE_FORMAT(MIN(t.tgl_transaksi), '%d %b %Y')";
        $chart_label = "Per Hari";
        $default_title = "Laporan Harian (Semua Data)";
        break;
    case 'minggu':
        $group_by = "YEARWEEK(t.tgl_transaksi)";
        $date_format = "DATE_FORMAT(MIN(t.tgl_transaksi), '%Y-%u')";
        $label_format = "CONCAT('Minggu ', WEEK(MIN(t.tgl_transaksi)), ' - ', YEAR(MIN(t.tgl_transaksi)))";
        $chart_label = "Per Minggu";
        $default_title = "Laporan Mingguan (Semua Data)";
        break;
    case 'bulan':
        $group_by = "DATE_FORMAT(t.tgl_transaksi, '%Y-%m')";
        $date_format = "DATE_FORMAT(MIN(t.tgl_transaksi), '%Y-%m')";
        $label_format = "DATE_FORMAT(MIN(t.tgl_transaksi), '%M %Y')";
        $chart_label = "Per Bulan";
        $default_title = "Laporan Bulanan (Semua Data)";
        break;
    case 'tahun':
        $group_by = "YEAR(t.tgl_transaksi)";
        $date_format = "YEAR(MIN(t.tgl_transaksi))";
        $label_format = "YEAR(MIN(t.tgl_transaksi))";
        $chart_label = "Per Tahun";
        $default_title = "Laporan Tahunan (Semua Data)";
        break;
}

// BUILD QUERY DASAR
$query_where = "";

if ($use_filter) {
    $query_where = "WHERE DATE(t.tgl_transaksi) BETWEEN '$start_date' AND '$end_date'";
    $default_title = "Laporan " . $chart_label . " (" . date('d M Y', strtotime($start_date)) . " - " . date('d M Y', strtotime($end_date)) . ")";
}

// Query Utama
$query = "SELECT 
            $label_format as periode_label,
            $date_format as periode_value,
            COUNT(DISTINCT t.id_transaksi) as jumlah_transaksi,
            SUM(dt.qty) as total_buku_terjual,
            SUM(t.total_bayar) as total_omzet,
            AVG(t.total_bayar) as rata_rata_transaksi
          FROM transaksin10004 t
          JOIN detail_transaksin10004 dt ON t.id_transaksi = dt.id_transaksi";

if ($query_where) {
    $query .= " $query_where";
}

// --- FIX: ORDER BY menggunakan alias 'periode_value' yang sudah di-aggregate ---
$query .= " GROUP BY $group_by
            ORDER BY periode_value ASC";

$result = mysqli_query($conn, $query);

// Query Total Keseluruhan (Sama seperti sebelumnya)
$query_total = "SELECT 
                  COUNT(DISTINCT t.id_transaksi) as total_transaksi,
                  SUM(dt.qty) as total_buku_terjual,
                  SUM(t.total_bayar) as total_omzet,
                  AVG(t.total_bayar) as rata_rata_transaksi
                FROM transaksin10004 t
                JOIN detail_transaksin10004 dt ON t.id_transaksi = dt.id_transaksi";

if ($query_where) {
    $query_total .= " $query_where";
}

$result_total = mysqli_query($conn, $query_total);
$total = mysqli_fetch_assoc($result_total);

// Query Chart (Line Chart)
$limit_chart = 30;
$query_chart = "SELECT 
                  $label_format as periode_label,
                  SUM(t.total_bayar) as omzet_periode,
                  COUNT(DISTINCT t.id_transaksi) as transaksi_periode
                FROM transaksin10004 t";

if ($query_where) {
    $query_chart .= " $query_where";
}

// --- FIX: ORDER BY menggunakan MIN(t.tgl_transaksi) agar valid ---
$query_chart .= " GROUP BY $group_by
                  ORDER BY MIN(t.tgl_transaksi) DESC
                  LIMIT $limit_chart";

$result_chart = mysqli_query($conn, $query_chart);
$chart_labels = [];
$chart_omzet = [];
$chart_transaksi = [];

while ($row = mysqli_fetch_assoc($result_chart)) {
    array_unshift($chart_labels, $row['periode_label']);
    array_unshift($chart_omzet, $row['omzet_periode']);
    array_unshift($chart_transaksi, $row['transaksi_periode']);
}

if (empty($chart_labels)) {
    $chart_labels = ['Tidak ada data'];
    $chart_omzet = [0];
    $chart_transaksi = [0];
}

// Data untuk Bar Chart (Ambil dari query utama)
mysqli_data_seek($result, 0); 
$bar_labels = [];
$bar_omzet = [];
$limit_bar = 15;

$count = 0;
while ($row = mysqli_fetch_assoc($result)) {
    if ($count >= $limit_bar) break;
    $bar_labels[] = $row['periode_label'];
    $bar_omzet[] = $row['total_omzet'];
    $count++;
}

if (empty($bar_labels)) {
    $bar_labels = ['Tidak ada data'];
    $bar_omzet = [0];
}
?>

<style>
    /* Styling standar */
    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(46, 67, 101, 0.08);
        margin-bottom: 25px;
        background: linear-gradient(135deg, #ffffff 0%, #fefdfb 100%);
        border: 1px solid #EBDDC5;
    }
    .card-header {
        background: linear-gradient(135deg, #2E4365 0%, #1E2C42 100%);
        color: white;
        border-radius: 15px 15px 0 0 !important;
        padding: 15px 20px;
    }
    .page-title {
        color: #2E4365;
        font-weight: 700;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .table thead th {
        background-color: #f8f9fa;
        color: #ffffff;
        font-weight: 600;
        border-bottom: 2px solid #EBDDC5;
        white-space: nowrap;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(229, 157, 44, 0.08);
    }
    .badge-period {
        background: linear-gradient(135deg, #17a2b8 0%, #6fdaee 100%);
        color: white;
        font-weight: 600;
    }
    .filter-card {
        border-left: 4px solid #2E4365;
    }
    .summary-card {
        background: linear-gradient(135deg, #2E4365 0%, #3D567A 100%);
        color: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .summary-value {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 5px;
    }
    .summary-label {
        font-size: 0.9rem;
        opacity: 0.9;
    }
    .period-tabs {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .period-tab {
        padding: 8px 20px;
        border-radius: 20px;
        background: #f8f9fa;
        color: #6c757d;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        border: 1px solid #dee2e6;
    }
    .period-tab:hover {
        background: #e9ecef;
        color: #495057;
    }
    .period-tab.active {
        background: linear-gradient(135deg, #2E4365 0%, #3D567A 100%);
        color: white;
        border-color: #2E4365;
    }
    .filter-toggle {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 15px;
        background: #f8f9fa;
        border-radius: 10px;
        margin-bottom: 15px;
    }
    .trend-up { color: #28a745; }
    .trend-down { color: #dc3545; }
    .trend-neutral { color: #6c757d; }
    .info-badge {
        background: linear-gradient(135deg, #E59D2C 0%, #F3D58D 100%);
        color: #2E4365;
        padding: 5px 12px;
        border-radius: 15px;
        font-size: 0.85rem;
        font-weight: 600;
    }
</style>

<div class="row">
    <div class="col-md-12">
        <h2 class="page-title">
            <i class="fas fa-calendar-alt"></i>
            <span><?php echo $default_title; ?></span>
        </h2>
        <p class="lead text-muted">Analisis penjualan berdasarkan periode waktu</p>
    </div>
</div>

<!-- Period Tabs -->
<div class="row mb-3">
    <div class="col-lg-12">
        <div class="period-tabs">
            <a href="?period_type=hari<?php echo $use_filter ? '&use_filter=1&start_date='.$start_date.'&end_date='.$end_date : ''; ?>" 
               class="period-tab <?php echo $period_type == 'hari' ? 'active' : ''; ?>">
               <i class="fas fa-calendar-day me-1"></i> Per Hari
            </a>
            <a href="?period_type=minggu<?php echo $use_filter ? '&use_filter=1&start_date='.$start_date.'&end_date='.$end_date : ''; ?>" 
               class="period-tab <?php echo $period_type == 'minggu' ? 'active' : ''; ?>">
               <i class="fas fa-calendar-week me-1"></i> Per Minggu
            </a>
            <a href="?period_type=bulan<?php echo $use_filter ? '&use_filter=1&start_date='.$start_date.'&end_date='.$end_date : ''; ?>" 
               class="period-tab <?php echo $period_type == 'bulan' ? 'active' : ''; ?>">
               <i class="fas fa-calendar me-1"></i> Per Bulan
            </a>
            <a href="?period_type=tahun<?php echo $use_filter ? '&use_filter=1&start_date='.$start_date.'&end_date='.$end_date : ''; ?>" 
               class="period-tab <?php echo $period_type == 'tahun' ? 'active' : ''; ?>">
               <i class="fas fa-calendar-year me-1"></i> Per Tahun
            </a>
            
            <div style="flex-grow: 1;"></div>
            
            <div class="filter-toggle">
                <span class="me-2">Filter Tanggal:</span>
                <a href="?period_type=<?php echo $period_type; ?>&use_filter=0" 
                   class="btn btn-sm <?php echo !$use_filter ? 'btn-primary' : 'btn-outline-primary'; ?>">
                   <i class="fas fa-globe me-1"></i> Semua Data
                </a>
                <a href="?period_type=<?php echo $period_type; ?>&use_filter=1&start_date=<?php echo date('Y-m-01'); ?>&end_date=<?php echo date('Y-m-t'); ?>" 
                   class="btn btn-sm <?php echo $use_filter ? 'btn-primary' : 'btn-outline-primary'; ?>">
                   <i class="fas fa-filter me-1"></i> Dengan Filter
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Filter Form -->
<?php if ($use_filter): ?>
<div class="row mb-4">
    <div class="col-lg-12">
        <div class="card filter-card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filter Tanggal (Opsional)</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <input type="hidden" name="period_type" value="<?php echo $period_type; ?>">
                    <input type="hidden" name="use_filter" value="1">
                    <div class="col-md-3">
                        <label for="start_date" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" 
                               value="<?php echo $start_date; ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label for="end_date" class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" 
                               value="<?php echo $end_date; ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-1"></i> Terapkan Filter
                            </button>
                            <a href="?period_type=<?php echo $period_type; ?>&use_filter=0" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i> Hapus Filter
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="row mb-3">
    <div class="col-lg-12">
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            Menampilkan <strong>semua data</strong> yang tersedia dalam database. 
            Gunakan filter tanggal jika ingin membatasi periode tertentu.
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="summary-card">
            <div class="summary-value"><?php echo number_format($total['total_transaksi'] ?? 0, 0, ',', '.'); ?></div>
            <div class="summary-label">Total Transaksi</div>
            <small>
                <i class="fas fa-receipt me-1"></i> 
                <?php echo $use_filter ? 'Dalam periode filter' : 'Semua waktu'; ?>
            </small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="summary-card" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
            <div class="summary-value"><?php echo number_format($total['total_buku_terjual'] ?? 0, 0, ',', '.'); ?></div>
            <div class="summary-label">Buku Terjual</div>
            <small>
                <i class="fas fa-book me-1"></i> 
                <?php echo $use_filter ? 'Dalam periode filter' : 'Semua unit'; ?>
            </small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="summary-card" style="background: linear-gradient(135deg, #17a2b8 0%, #6fdaee 100%);">
            <div class="summary-value">Rp <?php echo number_format($total['rata_rata_transaksi'] ?? 0, 0, ',', '.'); ?></div>
            <div class="summary-label">Rata-rata Transaksi</div>
            <small>
                <i class="fas fa-calculator me-1"></i> 
                <?php echo $use_filter ? 'Per transaksi' : 'Rata-rata'; ?>
            </small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="summary-card" style="background: linear-gradient(135deg, #E59D2C 0%, #F3D58D 100%); color: #2E4365;">
            <div class="summary-value">Rp <?php echo number_format($total['total_omzet'] ?? 0, 0, ',', '.'); ?></div>
            <div class="summary-label">Total Omzet</div>
            <small>
                <i class="fas fa-money-bill-wave me-1"></i> 
                <?php echo $use_filter ? 'Pendapatan periode' : 'Total pendapatan'; ?>
            </small>
        </div>
    </div>
</div>

<!-- Line Chart Dashboard -->
<div class="row mb-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Trend Penjualan <?php echo $chart_label; ?></h5>
                <div>
                    <span class="info-badge">
                        <?php echo $use_filter ? 'Data Terfilter' : '30 Data Terbaru'; ?>
                    </span>
                </div>
            </div>
            <div class="card-body">
                <canvas id="lineChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Laporan Table -->
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-table me-2"></i>Detail Laporan <?php echo $chart_label; ?></h5>
                <div>
                    <span class="badge badge-period"><?php echo mysqli_num_rows($result); ?> Periode</span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="reportTablePeriode">
                        <thead>
                            <tr>
                                <th width="50" class="text-center">#</th>
                                <th>Periode</th>
                                <th width="120" class="text-center">Jumlah Transaksi</th>
                                <th width="120" class="text-center">Buku Terjual</th>
                                <th width="150" class="text-end">Total Omzet (Rp)</th>
                                <th width="150" class="text-end">Rata-rata Transaksi (Rp)</th>
                                <th width="100" class="text-center">Trend</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($result) > 0) {
                                mysqli_data_seek($result, 0);
                                $counter = 1;
                                $previous_omzet = null;
                                
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $trend_class = 'trend-neutral';
                                    $trend_icon = 'fa-minus';
                                    
                                    if ($previous_omzet !== null) {
                                        if ($row['total_omzet'] > $previous_omzet) {
                                            $trend_class = 'trend-up';
                                            $trend_icon = 'fa-arrow-up';
                                        } elseif ($row['total_omzet'] < $previous_omzet) {
                                            $trend_class = 'trend-down';
                                            $trend_icon = 'fa-arrow-down';
                                        }
                                    }
                                    $previous_omzet = $row['total_omzet'];
                                    
                                    echo "<tr>";
                                    echo "<td class='text-center'><span class='badge bg-primary'>" . $counter++ . "</span></td>";
                                    echo "<td><strong><i class='fas fa-calendar me-2'></i>" . htmlspecialchars($row['periode_label']) . "</strong></td>";
                                    echo "<td class='text-center'>" . number_format($row['jumlah_transaksi'], 0, ',', '.') . "</td>";
                                    echo "<td class='text-center'><span class='badge bg-info'>" . number_format($row['total_buku_terjual'], 0, ',', '.') . "</span></td>";
                                    echo "<td class='text-end'><strong class='text-success'>" . number_format($row['total_omzet'], 0, ',', '.') . "</strong></td>";
                                    echo "<td class='text-end'>" . number_format($row['rata_rata_transaksi'], 0, ',', '.') . "</td>";
                                    echo "<td class='text-center " . $trend_class . "'><i class='fas " . $trend_icon . "'></i></td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr>
                                        <td colspan='7' class='text-center py-4'>
                                            <i class='fas fa-calendar-times fa-2x text-muted mb-3'></i><br>
                                            <span class='text-muted'>Tidak ada data penjualan</span>
                                        </td>
                                      </tr>";
                            }
                            ?>
                        </tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                        <tfoot>
                            <tr class="table-dark">
                                <th colspan="2" class="text-end"><strong>TOTAL KESELURUHAN:</strong></th>
                                <th class="text-center"><strong><?php echo number_format($total['total_transaksi'] ?? 0, 0, ',', '.'); ?></strong></th>
                                <th class="text-center"><strong><?php echo number_format($total['total_buku_terjual'] ?? 0, 0, ',', '.'); ?></strong></th>
                                <th class="text-end"><strong>Rp <?php echo number_format($total['total_omzet'] ?? 0, 0, ',', '.'); ?></strong></th>
                                <th class="text-end"><strong>Rp <?php echo number_format($total['rata_rata_transaksi'] ?? 0, 0, ',', '.'); ?></strong></th>
                                <th class="text-center"><strong>-</strong></th>
                            </tr>
                        </tfoot>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i> 
                            <?php if ($use_filter): ?>
                                Periode Filter: <?php echo date('d M Y', strtotime($start_date)); ?> s/d <?php echo date('d M Y', strtotime($end_date)); ?>
                            <?php else: ?>
                                Menampilkan semua data yang tersedia
                            <?php endif; ?>
                            | Grouping: <?php echo ucfirst($period_type); ?>
                        </small>
                    </div>
                    <div class="col-md-6 text-end">
                        <button class="btn btn-outline-danger btn-export" onclick="exportToPDF()">
                            <i class="fas fa-file-pdf me-1"></i> Export PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bar Chart Perbandingan -->
<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Perbandingan Omzet <?php echo $chart_label; ?></h5>
            </div>
            <div class="card-body">
                <canvas id="barChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>

<script>
// Fungsi untuk export ke PDF
async function exportToPDF() {
    try {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({
            orientation: 'landscape',
            unit: 'mm',
            format: 'a4'
        });
        
        doc.setFontSize(16);
        doc.setFont('helvetica', 'bold');
        doc.text('LAPORAN PENJUALAN PER PERIODE', 105, 15, { align: 'center' });
        
        doc.setFontSize(11);
        doc.setFont('helvetica', 'normal');
        doc.text('Toko Buku UAS - 24.N1.0004 - Marcella Adelia Putri', 105, 22, { align: 'center' });
        
        doc.setFontSize(10);
        <?php if ($use_filter): ?>
        doc.text(`Periode Filter: <?php echo date('d F Y', strtotime($start_date)); ?> s/d <?php echo date('d F Y', strtotime($end_date)); ?>`, 105, 28, { align: 'center' });
        <?php else: ?>
        doc.text('Menampilkan semua data yang tersedia', 105, 28, { align: 'center' });
        <?php endif; ?>
        doc.text(`Grouping: <?php echo ucfirst($period_type); ?> | Tanggal Export: ${new Date().toLocaleDateString('id-ID')}`, 105, 33, { align: 'center' });
        
        const headers = [['No', 'Periode', 'Jumlah Transaksi', 'Buku Terjual', 'Total Omzet (Rp)', 'Rata-rata Transaksi (Rp)', 'Trend']];
        const table = document.getElementById('reportTablePeriode');
        const data = [];
        let counter = 1;
        
        table.querySelectorAll('tbody tr').forEach((row) => {
            const cols = row.querySelectorAll('td');
            if (cols.length > 0) {
                const periode = cols[1].innerText.trim().replace('📅 ', '');
                const transaksi = cols[2].innerText.trim();
                const buku = cols[3].innerText.trim();
                const omzet = cols[4].innerText.trim().replace('Rp', '').replace(/,/g, '').trim();
                const rataRata = cols[5].innerText.trim().replace('Rp', '').replace(/,/g, '').trim();
                const trend = cols[6].innerText.trim();
                
                data.push([counter.toString(), periode, transaksi, buku, omzet, rataRata, trend]);
                counter++;
            }
        });
        
        doc.autoTable({
            head: headers,
            body: data,
            startY: 45,
            theme: 'striped',
            headStyles: { 
                fillColor: [46, 67, 101],
                textColor: 255,
                fontStyle: 'bold',
                fontSize: 9
            },
            bodyStyles: { fontSize: 8 },
            columnStyles: {
                0: { cellWidth: 15, halign: 'center' },
                1: { cellWidth: 50 },
                2: { cellWidth: 25, halign: 'center' },
                3: { cellWidth: 25, halign: 'center' },
                4: { cellWidth: 40, halign: 'right' },
                5: { cellWidth: 35, halign: 'right' },
                6: { cellWidth: 20, halign: 'center' }
            },
            margin: { top: 45 }
        });
        
        const finalY = doc.lastAutoTable.finalY + 10;
        doc.setFontSize(10);
        doc.setFont('helvetica', 'bold');
        doc.text('TOTAL KESELURUHAN:', 20, finalY);
        doc.text('<?php echo number_format($total['total_transaksi'] ?? 0, 0, ',', '.'); ?>', 95, finalY, { align: 'center' });
        doc.text('<?php echo number_format($total['total_buku_terjual'] ?? 0, 0, ',', '.'); ?>', 135, finalY, { align: 'center' });
        doc.text('Rp <?php echo number_format($total['total_omzet'] ?? 0, 0, ',', '.'); ?>', 185, finalY, { align: 'right' });
        doc.text('Rp <?php echo number_format($total['rata_rata_transaksi'] ?? 0, 0, ',', '.'); ?>', 200, finalY, { align: 'right' });
        
        const filename = `Laporan_<?php echo ucfirst($period_type); ?>_<?php echo $use_filter ? 'Filter' : 'All'; ?>_<?php echo date('Ymd_His'); ?>.pdf`;
        doc.save(filename);
        
        alert('Export PDF berhasil! File telah didownload.');
        
    } catch (error) {
        console.error('Error generating PDF:', error);
        alert('Gagal membuat PDF. Silakan coba lagi.');
    }
}

// Init Charts
document.addEventListener('DOMContentLoaded', function() {
    // Line Chart
    const lineCtx = document.getElementById('lineChart').getContext('2d');
    new Chart(lineCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [
                {
                    label: 'Omzet (Rp)',
                    data: <?php echo json_encode($chart_omzet); ?>,
                    borderColor: 'rgba(229, 157, 44, 1)',
                    backgroundColor: 'rgba(229, 157, 44, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.3,
                    yAxisID: 'y'
                },
                {
                    label: 'Jumlah Transaksi',
                    data: <?php echo json_encode($chart_transaksi); ?>,
                    borderColor: 'rgba(46, 67, 101, 1)',
                    backgroundColor: 'rgba(46, 67, 101, 0.1)',
                    borderWidth: 2,
                    fill: false,
                    tension: 0.3,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { position: 'top' },
                title: { display: true, text: 'Trend Penjualan <?php echo $chart_label; ?>' },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            if (context.dataset.label.includes('Omzet')) {
                                return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            } else {
                                return context.parsed.y + ' transaksi';
                            }
                        }
                    }
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: { display: true, text: 'Omzet (Rp)' },
                    ticks: { callback: function(val) { return 'Rp ' + val.toLocaleString('id-ID'); } }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: { display: true, text: 'Jumlah Transaksi' },
                    grid: { drawOnChartArea: false }
                }
            }
        }
    });
    
    // Bar Chart
    const barCtx = document.getElementById('barChart').getContext('2d');
    new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($bar_labels); ?>,
            datasets: [{
                label: 'Total Omzet (Rp)',
                data: <?php echo json_encode($bar_omzet); ?>,
                backgroundColor: 'rgba(46, 67, 101, 0.8)',
                borderColor: 'rgba(46, 67, 101, 1)',
                borderWidth: 2,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { display: true, text: 'Perbandingan Omzet <?php echo $chart_label; ?>' },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: function(val) { return 'Rp ' + val.toLocaleString('id-ID'); } }
                },
                x: {
                    ticks: { maxRotation: <?php echo $period_type == 'hari' ? '45' : '0'; ?> }
                }
            }
        }
    });
});
</script>

<?php include 'footer.php'; ?>  
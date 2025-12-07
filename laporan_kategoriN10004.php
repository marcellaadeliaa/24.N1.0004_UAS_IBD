<?php
// laporan_kategoriN10004.php - Laporan Penjualan Per Kategori
// NIM: 24.N1.0004
// NAMA: Marcella Adelia Putri

require_once 'config.php';
include 'header.php';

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

// BUILD QUERY DASAR
$query_where = "";

// Tambahkan filter tanggal HANYA JIKA user memilih filter
if ($use_filter) {
    $query_where = "WHERE DATE(t.tgl_transaksi) BETWEEN '$start_date' AND '$end_date'";
}

// Query untuk laporan penjualan per kategori
$query = "SELECT 
            k.nama_kategori,
            SUM(dt.qty) as total_buku_terjual,
            SUM(dt.subtotal) as total_omzet,
            COUNT(DISTINCT t.id_transaksi) as jumlah_transaksi
          FROM detail_transaksin10004 dt
          JOIN transaksin10004 t ON dt.id_transaksi = t.id_transaksi
          JOIN bukun10004 b ON dt.id_buku = b.id_buku
          JOIN kategorin10004 k ON b.id_kategori = k.id_kategori";

if ($query_where) {
    $query .= " $query_where";
}

$query .= " GROUP BY k.id_kategori
            HAVING total_buku_terjual > 0 OR total_omzet > 0
            ORDER BY total_omzet DESC";

$result = mysqli_query($conn, $query);

// Query total keseluruhan
$query_total = "SELECT 
                  SUM(dt.qty) as total_buku_terjual,
                  SUM(dt.subtotal) as total_omzet,
                  COUNT(DISTINCT t.id_transaksi) as total_transaksi
                FROM detail_transaksin10004 dt
                JOIN transaksin10004 t ON dt.id_transaksi = t.id_transaksi
                JOIN bukun10004 b ON dt.id_buku = b.id_buku
                JOIN kategorin10004 k ON b.id_kategori = k.id_kategori";

if ($query_where) {
    $query_total .= " $query_where";
}

$result_total = mysqli_query($conn, $query_total);
$total = mysqli_fetch_assoc($result_total);
?>

<style>
    /* CSS tetap sama, hanya menghapus bagian yang berkaitan soft delete */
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
    
    .table thead th {
        background-color: #f8f9fa;
        color: #ffffffff;
        font-weight: 600;
        border-bottom: 2px solid #EBDDC5;
        white-space: nowrap;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(229, 157, 44, 0.08);
        transform: translateX(2px);
        transition: all 0.2s ease;
    }
    
    .badge-category {
        background: linear-gradient(135deg, #2E4365 0%, #3D567A 100%);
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
    
    /* Progress bar dengan teks di luar */
    .progress-container {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .progress {
        flex-grow: 1;
        height: 20px;
    }
    
    .progress-bar {
        background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
        border: 1px solid rgba(0,0,0,0.2);
    }
    
    .percentage-text {
        min-width: 50px;
        text-align: right;
        font-weight: bold;
        color: #dc3545;
    }
    
    .btn-export {
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .btn-export:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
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
            <i class="fas fa-tags"></i>
            <span>Laporan Penjualan Per Kategori</span>
        </h2>
        <p class="lead text-muted">Analisis penjualan berdasarkan kategori buku</p>
    </div>
</div>

<!-- Filter Toggle -->
<div class="row mb-3">
    <div class="col-lg-12">
        <div class="filter-toggle">
            <span class="me-2">Tampilkan:</span>
            <a href="?use_filter=0" 
               class="btn btn-sm <?php echo !$use_filter ? 'btn-primary' : 'btn-outline-primary'; ?>">
               <i class="fas fa-globe me-1"></i> Semua Data
            </a>
            <a href="?use_filter=1&start_date=<?php echo date('Y-m-01'); ?>&end_date=<?php echo date('Y-m-t'); ?>" 
               class="btn btn-sm <?php echo $use_filter ? 'btn-primary' : 'btn-outline-primary'; ?>">
               <i class="fas fa-filter me-1"></i> Dengan Filter Tanggal
            </a>
        </div>
    </div>
</div>

<!-- Filter Form (HANYA tampil jika use_filter = 1) -->
<?php if ($use_filter): ?>
<div class="row mb-4">
    <div class="col-lg-12">
        <div class="card filter-card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filter Tanggal (Opsional)</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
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
                            <a href="?use_filter=0" class="btn btn-outline-secondary">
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
            Menampilkan <strong>semua data penjualan kategori</strong> yang tersedia dalam database. 
            Gunakan filter tanggal jika ingin membatasi periode tertentu.
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="summary-card">
            <div class="summary-value"><?php echo number_format($total['total_transaksi'] ?? 0, 0, ',', '.'); ?></div>
            <div class="summary-label">Total Transaksi</div>
            <small>
                <i class="fas fa-receipt me-1"></i> 
                <?php echo $use_filter ? 'Dalam periode filter' : 'Semua waktu'; ?>
            </small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="summary-card" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
            <div class="summary-value"><?php echo number_format($total['total_buku_terjual'] ?? 0, 0, ',', '.'); ?></div>
            <div class="summary-label">Buku Terjual</div>
            <small>
                <i class="fas fa-book me-1"></i> 
                <?php echo $use_filter ? 'Dalam periode filter' : 'Semua unit'; ?>
            </small>
        </div>
    </div>
    <div class="col-md-4">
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

<!-- Laporan Table -->
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-table me-2"></i>Laporan Penjualan Per Kategori</h5>
                <div>
                    <span class="badge badge-category"><?php echo mysqli_num_rows($result); ?> Kategori</span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="reportTableKategori">
                        <thead>
                            <tr>
                                <th width="50" class="text-center">#</th>
                                <th>Kategori Buku</th>
                                <th width="120" class="text-center">Jumlah Transaksi</th>
                                <th width="120" class="text-center">Buku Terjual</th>
                                <th width="150" class="text-end">Total Omzet (Rp)</th>
                                <th width="150" class="text-center">Kontribusi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($result) > 0) {
                                $counter = 1;
                                $total_omzet = $total['total_omzet'] ?? 1;
                                
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $percentage = ($row['total_omzet'] / $total_omzet) * 100;
                                    
                                    echo "<tr>";
                                    echo "<td class='text-center'><span class='badge bg-primary'>" . $counter++ . "</span></td>";
                                    echo "<td><strong><i class='fas fa-tag me-2'></i>" . htmlspecialchars($row['nama_kategori']) . "</strong></td>";
                                    echo "<td class='text-center'>" . number_format($row['jumlah_transaksi'], 0, ',', '.') . "</td>";
                                    echo "<td class='text-center'><span class='badge bg-info'>" . number_format($row['total_buku_terjual'], 0, ',', '.') . "</span></td>";
                                    echo "<td class='text-end'><strong class='text-success'>" . number_format($row['total_omzet'], 0, ',', '.') . "</strong></td>";
                                    echo "<td class='text-center'>";
                                    echo "<div class='progress-container'>";
                                    echo "<div class='progress'>";
                                    echo "<div class='progress-bar' role='progressbar' style='width: " . number_format($percentage, 1) . "%;' 
                                          aria-valuenow='" . number_format($percentage, 1) . "' aria-valuemin='0' aria-valuemax='100'></div>";
                                    echo "</div>";
                                    echo "<div class='percentage-text'>" . number_format($percentage, 1) . "%</div>";
                                    echo "</div>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr>
                                        <td colspan='6' class='text-center py-4'>
                                            <i class='fas fa-tags fa-2x text-muted mb-3'></i><br>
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
                                <th class="text-center"><strong>100%</strong></th>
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
                            | Kolom "Kontribusi" menunjukkan persentase omzet per kategori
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

<!-- Chart Section -->
<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Grafik Penjualan Per Kategori</h5>
                <div>
                    <span class="info-badge">
                        <?php echo $use_filter ? 'Data Terfilter' : 'Distribusi Seluruh Data'; ?>
                    </span>
                </div>
            </div>
            <div class="card-body">
                <canvas id="categoryChart" height="300"></canvas>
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
        
        // Judul
        doc.setFontSize(16);
        doc.setFont('helvetica', 'bold');
        doc.text('LAPORAN PENJUALAN PER KATEGORI', 105, 15, { align: 'center' });
        
        // Subtitle
        doc.setFontSize(11);
        doc.setFont('helvetica', 'normal');
        doc.text('Toko Buku UAS - 24.N1.0004 - Marcella Adelia Putri', 105, 22, { align: 'center' });
        
        // Informasi periode
        doc.setFontSize(10);
        <?php if ($use_filter): ?>
        doc.text(`Periode Filter: <?php echo date('d F Y', strtotime($start_date)); ?> s/d <?php echo date('d F Y', strtotime($end_date)); ?>`, 105, 28, { align: 'center' });
        <?php else: ?>
        doc.text('Menampilkan semua data yang tersedia', 105, 28, { align: 'center' });
        <?php endif; ?>
        
        // Header tabel
        const headers = [['No', 'Kategori Buku', 'Jumlah Transaksi', 'Buku Terjual', 'Total Omzet (Rp)', 'Kontribusi']];
        
        // Data tabel
        const table = document.getElementById('reportTableKategori');
        const data = [];
        let counter = 1;
        
        table.querySelectorAll('tbody tr').forEach((row) => {
            const cols = row.querySelectorAll('td');
            if (cols.length > 0) {
                const kategori = cols[1].innerText.trim().replace('🏷️ ', '');
                const transaksi = cols[2].innerText.trim();
                const buku = cols[3].innerText.trim();
                const omzet = cols[4].innerText.trim().replace('Rp', '').replace(/,/g, '').trim();
                const kontribusi = cols[5].querySelector('.percentage-text')?.innerText.trim() || '0%';
                
                data.push([counter.toString(), kategori, transaksi, buku, omzet, kontribusi]);
                counter++;
            }
        });
        
        // Buat tabel
        doc.autoTable({
            head: headers,
            body: data,
            startY: 40,
            theme: 'striped',
            headStyles: { 
                fillColor: [46, 67, 101],
                textColor: 255,
                fontStyle: 'bold',
                fontSize: 9
            },
            bodyStyles: {
                fontSize: 8
            },
            columnStyles: {
                0: { cellWidth: 15, halign: 'center' },
                1: { cellWidth: 50 },
                2: { cellWidth: 30, halign: 'center' },
                3: { cellWidth: 25, halign: 'center' },
                4: { cellWidth: 40, halign: 'right' },
                5: { cellWidth: 25, halign: 'center' }
            },
            margin: { top: 40 }
        });
        
        // Footer dengan total
        const finalY = doc.lastAutoTable.finalY + 10;
        doc.setFontSize(10);
        doc.setFont('helvetica', 'bold');
        doc.text('TOTAL KESELURUHAN:', 20, finalY);
        doc.text('<?php echo number_format($total['total_transaksi'] ?? 0, 0, ',', '.'); ?>', 95, finalY, { align: 'center' });
        doc.text('<?php echo number_format($total['total_buku_terjual'] ?? 0, 0, ',', '.'); ?>', 135, finalY, { align: 'center' });
        doc.text('Rp <?php echo number_format($total['total_omzet'] ?? 0, 0, ',', '.'); ?>', 185, finalY, { align: 'right' });
        doc.text('100%', 200, finalY, { align: 'center' });
        
        // Save PDF
        const filename = `Laporan_Kategori_<?php echo $use_filter ? 'Filter' : 'All'; ?>_<?php echo date('Ymd_His'); ?>.pdf`;
        doc.save(filename);
        
        // Tampilkan notifikasi
        alert('Export PDF berhasil! File telah didownload.');
        
    } catch (error) {
        console.error('Error generating PDF:', error);
        alert('Gagal membuat PDF. Silakan coba lagi.');
    }
}

// Fungsi untuk membuat chart
document.addEventListener('DOMContentLoaded', function() {
    <?php
    // Data untuk chart
    $chart_query = "SELECT k.nama_kategori, SUM(dt.subtotal) as omzet 
                    FROM detail_transaksin10004 dt
                    JOIN transaksin10004 t ON dt.id_transaksi = t.id_transaksi
                    JOIN bukun10004 b ON dt.id_buku = b.id_buku
                    JOIN kategorin10004 k ON b.id_kategori = k.id_kategori";
    
    if ($query_where) {
        $chart_query .= " $query_where";
    }
    
    $chart_query .= " GROUP BY k.id_kategori
                    HAVING omzet > 0
                    ORDER BY omzet DESC";
    
    $chart_result = mysqli_query($conn, $chart_query);
    $labels = [];
    $data = [];
    $colors = [
        'rgba(229, 157, 44, 0.8)',    // Marigold
        'rgba(46, 67, 101, 0.8)',     // Police Blue
        'rgba(243, 213, 141, 0.8)',   // Buff
        'rgba(235, 221, 197, 0.8)',   // Pearl
        'rgba(138, 59, 8, 0.8)',      // Citrine Brown
        'rgba(40, 167, 69, 0.8)',     // Green
        'rgba(220, 53, 69, 0.8)',     // Red
        'rgba(108, 117, 125, 0.8)',   // Gray
    ];
    
    while ($chart_row = mysqli_fetch_assoc($chart_result)) {
        $labels[] = $chart_row['nama_kategori'];
        $data[] = $chart_row['omzet'];
    }
    
    // Jika tidak ada data
    if (empty($labels)) {
        $labels = ['Tidak ada data'];
        $data = [0];
        $colors = ['rgba(200, 200, 200, 0.8)'];
    }
    ?>
    
    const ctx = document.getElementById('categoryChart').getContext('2d');
    const categoryChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [{
                data: <?php echo json_encode($data); ?>,
                backgroundColor: <?php echo json_encode(array_slice($colors, 0, count($labels))); ?>,
                borderColor: 'rgba(255, 255, 255, 0.8)',
                borderWidth: 2,
                hoverOffset: 15
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        font: {
                            size: 11,
                            family: 'Inter, sans-serif'
                        },
                        color: '#2E4365'
                    }
                },
                title: {
                    display: true,
                    text: 'Distribusi Penjualan Berdasarkan Kategori',
                    font: {
                        size: 16,
                        family: 'Poppins, sans-serif',
                        weight: 'bold'
                    },
                    color: '#2E4365',
                    padding: 20
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': Rp ' + context.parsed.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
});
</script>

<?php include 'footer.php'; ?>
<?php
// laporan_pelangganN10004.php - Laporan Penjualan Per Pelanggan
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

// Query untuk laporan penjualan per pelanggan
$query = "SELECT 
            p.nama,
            COUNT(DISTINCT t.id_transaksi) as jumlah_transaksi,
            SUM(t.total_bayar) as total_belanja
          FROM pelanggann10004 p
          JOIN transaksin10004 t ON p.id_pelanggan = t.id_pelanggan";

if ($query_where) {
    $query .= " $query_where";
}

$query .= " GROUP BY p.id_pelanggan
          HAVING jumlah_transaksi > 0 
          ORDER BY total_belanja DESC, jumlah_transaksi DESC";

$result = mysqli_query($conn, $query);

// Query total keseluruhan
$query_total = "SELECT 
                  COUNT(DISTINCT t.id_pelanggan) as total_pelanggan_aktif,
                  COUNT(DISTINCT t.id_transaksi) as total_transaksi,
                  SUM(t.total_bayar) as total_belanja
                FROM transaksin10004 t
                JOIN pelanggann10004 p ON t.id_pelanggan = p.id_pelanggan";

if ($query_where) {
    $query_total .= " $query_where";
}

$result_total = mysqli_query($conn, $query_total);
$total = mysqli_fetch_assoc($result_total);
?>

<style>
    /* CSS tetap sama */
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
    
    .badge-customer {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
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
    
    /* Progress bar untuk ranking */
    .progress-container {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .progress {
        flex-grow: 1;
        height: 20px;
        background-color: #f1f1f1;
        border-radius: 10px;
        overflow: hidden;
    }
    
    .progress-bar {
        background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
        height: 100%;
        transition: width 0.5s ease;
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
    
    /* Customer avatar */
    .customer-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2E4365 0%, #3D567A 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 16px;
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
            <i class="fas fa-users"></i>
            <span>Laporan Penjualan Per Pelanggan</span>
        </h2>
        <p class="lead text-muted">Menampilkan siapa pelanggan yang paling banyak membeli</p>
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
            Menampilkan <strong>semua data penjualan pelanggan</strong> yang tersedia dalam database. 
            Gunakan filter tanggal jika ingin membatasi periode tertentu.
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="summary-card">
            <div class="summary-value"><?php echo number_format($total['total_pelanggan_aktif'] ?? 0, 0, ',', '.'); ?></div>
            <div class="summary-label">Pelanggan Aktif</div>
            <small>
                <i class="fas fa-user-check me-1"></i> 
                <?php echo $use_filter ? 'Dalam periode filter' : 'Semua waktu'; ?>
            </small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="summary-card" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
            <div class="summary-value"><?php echo number_format($total['total_transaksi'] ?? 0, 0, ',', '.'); ?></div>
            <div class="summary-label">Total Transaksi</div>
            <small>
                <i class="fas fa-shopping-cart me-1"></i> 
                <?php echo $use_filter ? 'Dalam periode filter' : 'Semua transaksi'; ?>
            </small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="summary-card" style="background: linear-gradient(135deg, #E59D2C 0%, #F3D58D 100%); color: #2E4365;">
            <div class="summary-value">Rp <?php echo number_format($total['total_belanja'] ?? 0, 0, ',', '.'); ?></div>
            <div class="summary-label">Total Belanja</div>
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
                <h5 class="mb-0"><i class="fas fa-table me-2"></i>Laporan Penjualan Per Pelanggan</h5>
                <div>
                    <span class="badge badge-customer"><?php echo mysqli_num_rows($result); ?> Pelanggan</span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="reportTablePelanggan">
                        <thead>
                            <tr>
                                <th width="50" class="text-center">#</th>
                                <th width="70" class="text-center">Avatar</th>
                                <th>Nama Pelanggan</th>
                                <th width="150" class="text-center">Jumlah Transaksi</th>
                                <th width="200" class="text-end">Total Belanja (Rp)</th>
                                <th width="150" class="text-center">Kontribusi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($result) > 0) {
                                $counter = 1;
                                $total_belanja_all = $total['total_belanja'] ?? 1;
                                
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $percentage = ($row['total_belanja'] / $total_belanja_all) * 100;
                                    $initials = getInitials($row['nama']);
                                    
                                    echo "<tr>";
                                    echo "<td class='text-center'><span class='badge bg-primary'>" . $counter++ . "</span></td>";
                                    echo "<td class='text-center'><div class='customer-avatar'>" . $initials . "</div></td>";
                                    echo "<td><strong>" . htmlspecialchars($row['nama']) . "</strong></td>";
                                    echo "<td class='text-center'><span class='badge bg-info'>" . number_format($row['jumlah_transaksi'], 0, ',', '.') . "</span></td>";
                                    echo "<td class='text-end'><strong class='text-success'>" . number_format($row['total_belanja'], 0, ',', '.') . "</strong></td>";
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
                                            <i class='fas fa-users fa-2x text-muted mb-3'></i><br>
                                            <span class='text-muted'>Tidak ada data penjualan</span>
                                        </td>
                                      </tr>";
                            }
                            
                            // Fungsi untuk mendapatkan inisial nama
                            function getInitials($name) {
                                $words = explode(' ', $name);
                                $initials = '';
                                $count = 0;
                                foreach ($words as $word) {
                                    if ($count < 2) {
                                        $initials .= strtoupper(substr($word, 0, 1));
                                        $count++;
                                    }
                                }
                                return $initials;
                            }
                            ?>
                        </tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                        <tfoot>
                            <tr class="table-dark">
                                <th colspan="3" class="text-end"><strong>TOTAL KESELURUHAN:</strong></th>
                                <th class="text-center"><strong><?php echo number_format($total['total_transaksi'] ?? 0, 0, ',', '.'); ?></strong></th>
                                <th class="text-end"><strong>Rp <?php echo number_format($total['total_belanja'] ?? 0, 0, ',', '.'); ?></strong></th>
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
                            | Kolom "Kontribusi" menunjukkan persentase total belanja per pelanggan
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
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Grafik Penjualan per Pelanggan</h5>
            </div>
            <div class="card-body">
                <canvas id="customerChart" height="300"></canvas>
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
        doc.text('LAPORAN PENJUALAN PER PELANGGAN', 105, 15, { align: 'center' });
        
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
        doc.text(`Tanggal Export: ${new Date().toLocaleDateString('id-ID')}`, 105, 33, { align: 'center' });
        
        // Header tabel
        const headers = [['No', 'Nama Pelanggan', 'Jumlah Transaksi', 'Total Belanja (Rp)', 'Kontribusi']];
        
        // Data tabel
        const table = document.getElementById('reportTablePelanggan');
        const data = [];
        let counter = 1;
        
        table.querySelectorAll('tbody tr').forEach((row) => {
            const cols = row.querySelectorAll('td');
            if (cols.length > 0) {
                const nama = cols[2].innerText.trim();
                const transaksi = cols[3].innerText.trim();
                const belanja = cols[4].innerText.trim().replace('Rp', '').replace(/,/g, '').trim();
                const kontribusi = cols[5].querySelector('.percentage-text')?.innerText.trim() || '0%';
                
                data.push([counter.toString(), nama, transaksi, belanja, kontribusi]);
                counter++;
            }
        });
        
        // Buat tabel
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
            bodyStyles: {
                fontSize: 8
            },
            columnStyles: {
                0: { cellWidth: 15, halign: 'center' },
                1: { cellWidth: 70 },
                2: { cellWidth: 35, halign: 'center' },
                3: { cellWidth: 45, halign: 'right' },
                4: { cellWidth: 30, halign: 'center' }
            },
            margin: { top: 45 }
        });
        
        // Footer dengan total
        const finalY = doc.lastAutoTable.finalY + 10;
        doc.setFontSize(10);
        doc.setFont('helvetica', 'bold');
        doc.text('TOTAL KESELURUHAN:', 20, finalY);
        doc.text('<?php echo number_format($total['total_transaksi'] ?? 0, 0, ',', '.'); ?>', 120, finalY, { align: 'center' });
        doc.text('Rp <?php echo number_format($total['total_belanja'] ?? 0, 0, ',', '.'); ?>', 175, finalY, { align: 'right' });
        doc.text('100%', 200, finalY, { align: 'center' });
        
        // Save PDF
        const filename = `Laporan_Pelanggan_<?php echo $use_filter ? 'Filter' : 'All'; ?>_<?php echo date('Ymd_His'); ?>.pdf`;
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
    // Data untuk chart pelanggan
    $chart_query = "SELECT p.nama, SUM(t.total_bayar) as total_belanja
                    FROM pelanggann10004 p
                    JOIN transaksin10004 t ON p.id_pelanggan = t.id_pelanggan";
    
    if ($query_where) {
        $chart_query .= " $query_where";
    }
    
    $chart_query .= " GROUP BY p.id_pelanggan
                    HAVING total_belanja > 0
                    ORDER BY total_belanja DESC
                    LIMIT 10";
    
    $chart_result = mysqli_query($conn, $chart_query);
    $labels = [];
    $data = [];
    
    while ($chart_row = mysqli_fetch_assoc($chart_result)) {
        $labels[] = getShortName($chart_row['nama']);
        $data[] = $chart_row['total_belanja'];
    }
    
    // Jika tidak ada data
    if (empty($labels)) {
        $labels = ['Tidak ada data'];
        $data = [0];
    }
    
    function getShortName($name) {
        $words = explode(' ', $name);
        if (count($words) > 2) {
            return $words[0] . ' ' . substr($words[1], 0, 1) . '.';
        }
        return $name;
    }
    ?>
    
    const ctx = document.getElementById('customerChart').getContext('2d');
    const customerChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [{
                label: 'Total Belanja (Rp)',
                data: <?php echo json_encode($data); ?>,
                backgroundColor: 'rgba(46, 67, 101, 0.8)',
                borderColor: 'rgba(46, 67, 101, 1)',
                borderWidth: 2,
                borderRadius: 8,
                hoverBackgroundColor: 'rgba(229, 157, 44, 0.8)'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: {
                            size: 12,
                            family: 'Poppins, sans-serif'
                        },
                        color: '#2E4365'
                    }
                },
                title: {
                    display: true,
                    text: 'Grafik Penjualan per Pelanggan',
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
                            return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        },
                        font: {
                            family: 'Inter, sans-serif'
                        }
                    },
                    grid: {
                        color: 'rgba(235, 221, 197, 0.3)'
                    }
                },
                x: {
                    ticks: {
                        font: {
                            family: 'Inter, sans-serif',
                            size: 11
                        }
                    },
                    grid: {
                        color: 'rgba(235, 221, 197, 0.3)'
                    }
                }
            }
        }
    });
});
</script>

<?php include 'footer.php'; ?>
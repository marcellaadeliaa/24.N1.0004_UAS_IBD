<?php
// transaksiN10004.php - CRUD Transaksi dengan Delete Permanen
// NIM: 24.N1.0004
// NAMA: Marcella Adelia Putri

require_once 'config.php';
include 'header.php';

$edit_data = null;

// ============================================
// ✅ FUNGSI BARU: Validasi Total Transaksi
// ============================================
function validateTransactionTotal($conn, $id_transaksi, $input_total) {
    // Hitung total sebenarnya dari detail
    $query = "SELECT COALESCE(SUM(subtotal), 0) as actual_total 
              FROM detail_transaksin10004 
              WHERE id_transaksi = $id_transaksi";
    $result = mysqli_query($conn, $query);
    $actual_total = mysqli_fetch_assoc($result)['actual_total'];
    
    // Toleransi kecil untuk rounding
    if (abs($input_total - $actual_total) > 100) {
        return [
            'valid' => false,
            'actual_total' => $actual_total,
            'difference' => $input_total - $actual_total
        ];
    }
    
    return ['valid' => true, 'actual_total' => $actual_total];
}

// ============================================
// CREATE - TAMBAH TRANSAKSI
// ============================================
if (isset($_POST['tambah'])) {
    $tgl_transaksi = clean_input($_POST['tgl_transaksi']);
    $id_pelanggan = clean_input($_POST['id_pelanggan']);
    $total_bayar = clean_input($_POST['total_bayar']);
    $metode_bayar = clean_input($_POST['metode_bayar']);
    $keterangan = clean_input($_POST['keterangan']);
    
    // Jika total bayar 0, set ke NULL untuk transaksi tanpa detail
    if ($total_bayar == 0) {
        $total_bayar = '0';
    }
    
    $query = "INSERT INTO transaksin10004 (tgl_transaksi, id_pelanggan, total_bayar, metode_bayar, keterangan) 
              VALUES ('$tgl_transaksi', '$id_pelanggan', '$total_bayar', '$metode_bayar', '$keterangan')";
    
    if (mysqli_query($conn, $query)) {
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                <i class='fas fa-check-circle me-2'></i> Data transaksi berhasil ditambahkan!
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// ============================================
// UPDATE - EDIT TRANSAKSI
// ============================================
if (isset($_POST['update'])) {
    $id_transaksi = clean_input($_POST['id_transaksi']);
    $tgl_transaksi = clean_input($_POST['tgl_transaksi']);
    $id_pelanggan = clean_input($_POST['id_pelanggan']);
    $total_bayar = clean_input($_POST['total_bayar']);
    $metode_bayar = clean_input($_POST['metode_bayar']);
    $keterangan = clean_input($_POST['keterangan']);
    
    // ✅ VALIDASI: Cek apakah total_bayar sesuai dengan detail
    $validation = validateTransactionTotal($conn, $id_transaksi, $total_bayar);
    
    if (!$validation['valid']) {
        echo "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
                <i class='fas fa-exclamation-triangle me-2'></i> 
                <strong>PERINGATAN:</strong> Total bayar (Rp " . number_format($total_bayar, 0, ',', '.') . ") 
                tidak sesuai dengan total detail (Rp " . number_format($validation['actual_total'], 0, ',', '.') . ").
                Selisih: Rp " . number_format($validation['difference'], 0, ',', '.') . "<br>
                <small>Disarankan untuk mengedit detail transaksi terlebih dahulu.</small>
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    }
    
    // Mulai transaction
    mysqli_begin_transaction($conn);
    
    try {
        $query = "UPDATE transaksin10004 SET 
                  tgl_transaksi='$tgl_transaksi', 
                  id_pelanggan='$id_pelanggan', 
                  total_bayar='$total_bayar', 
                  metode_bayar='$metode_bayar', 
                  keterangan='$keterangan' 
                  WHERE id_transaksi='$id_transaksi'";
        
        if (!mysqli_query($conn, $query)) {
            throw new Exception("Gagal update transaksi: " . mysqli_error($conn));
        }
        
        // Commit transaction
        mysqli_commit($conn);
        
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                <i class='fas fa-check-circle me-2'></i> Data transaksi berhasil diupdate!
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
        $edit_data = null;
        
    } catch (Exception $e) {
        // Rollback jika ada error
        mysqli_rollback($conn);
        echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}

// ============================================
// DELETE - HAPUS TRANSAKSI
// ============================================
if (isset($_GET['hapus'])) {
    $id_transaksi = clean_input($_GET['hapus']);
    
    // Cek ketergantungan di detail transaksi
    $cek_query = "SELECT COUNT(*) as total FROM detail_transaksin10004 WHERE id_transaksi='$id_transaksi'";
    $cek_result = mysqli_query($conn, $cek_query);
    $cek_data = mysqli_fetch_assoc($cek_result);
    
    // Mulai transaction
    mysqli_begin_transaction($conn);
    
    try {
        if ($cek_data['total'] > 0) {
            // 1. ✅ HAPUS DETAIL DULU (CASCADE)
            $delete_detail_query = "DELETE FROM detail_transaksin10004 WHERE id_transaksi='$id_transaksi'";
            if (!mysqli_query($conn, $delete_detail_query)) {
                throw new Exception("Gagal hapus detail transaksi: " . mysqli_error($conn));
            }
        }
        
        // 2. Hapus transaksi
        $query = "DELETE FROM transaksin10004 WHERE id_transaksi='$id_transaksi'";
        
        if (!mysqli_query($conn, $query)) {
            throw new Exception("Gagal hapus transaksi: " . mysqli_error($conn));
        }
        
        // Commit transaction
        mysqli_commit($conn);
        
        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                <i class='fas fa-times-circle me-2'></i> Data transaksi beserta detail berhasil dihapus permanen!
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
        
    } catch (Exception $e) {
        // Rollback jika ada error
        mysqli_rollback($conn);
        echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}

// ============================================
// READ untuk edit
// ============================================
if (isset($_GET['edit']) && !isset($_POST['update'])) {
    $id_transaksi = clean_input($_GET['edit']);
    $query = "SELECT * FROM transaksin10004 WHERE id_transaksi='$id_transaksi'";
    $result = mysqli_query($conn, $query);
    $edit_data = mysqli_fetch_assoc($result);
}

// Ambil data pelanggan untuk dropdown
$query_pelanggan = "SELECT * FROM pelanggann10004 ORDER BY nama";
$result_pelanggan = mysqli_query($conn, $query_pelanggan);
?>


<style>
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
        color: #ffffffff;
        font-weight: 600;
        border-bottom: 2px solid #EBDDC5;
        white-space: nowrap;
        font-size: 0.9rem;
    }
    .table td {
        font-size: 0.9rem;
        vertical-align: middle;
    }
    .alert {
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        border: none;
        border-left: 5px solid;
        margin-bottom: 20px;
    }
</style>

<div class="row">
    <div class="col-md-12">
        <h2 class="page-title">
            <i class="fas fa-shopping-cart"></i>
            <span>Manajemen Data Transaksi</span>
        </h2>
        <p class="lead text-muted">Form CRUD untuk data transaksi</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-<?php echo isset($edit_data) ? 'edit' : 'plus'; ?> me-2"></i><?php echo isset($edit_data) ? 'Edit Data Transaksi' : 'Tambah Data Transaksi'; ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <?php if (isset($edit_data)): ?>
                        <input type="hidden" name="id_transaksi" value="<?php echo $edit_data['id_transaksi']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="tgl_transaksi" class="form-label">Tanggal Transaksi <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" id="tgl_transaksi" name="tgl_transaksi" 
                               value="<?php echo isset($edit_data) ? date('Y-m-d\TH:i', strtotime($edit_data['tgl_transaksi'])) : date('Y-m-d\TH:i'); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="id_pelanggan" class="form-label">Pelanggan <span class="text-danger">*</span></label>
                        <select class="form-select" id="id_pelanggan" name="id_pelanggan" required>
                            <option value="">- Pilih Pelanggan -</option>
                            <?php
                            if (mysqli_num_rows($result_pelanggan) > 0) {
                                mysqli_data_seek($result_pelanggan, 0);
                                while ($row = mysqli_fetch_assoc($result_pelanggan)) {
                                    $selected = (isset($edit_data) && $edit_data['id_pelanggan'] == $row['id_pelanggan']) ? 'selected' : '';
                                    echo "<option value='" . $row['id_pelanggan'] . "' $selected>" . $row['nama'] . " (" . $row['id_pelanggan'] . ")</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="total_bayar" class="form-label">Total Bayar (Rp) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="total_bayar" name="total_bayar" 
                               min="0" step="1000" 
                               value="<?php echo isset($edit_data) ? $edit_data['total_bayar'] : ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="metode_bayar" class="form-label">Metode Bayar <span class="text-danger">*</span></label>
                        <select class="form-select" id="metode_bayar" name="metode_bayar" required>
                            <option value="">- Pilih Metode -</option>
                            <option value="TUNAI" <?php echo (isset($edit_data) && $edit_data['metode_bayar'] == 'TUNAI') ? 'selected' : ''; ?>>TUNAI</option>
                            <option value="TRANSFER" <?php echo (isset($edit_data) && $edit_data['metode_bayar'] == 'TRANSFER') ? 'selected' : ''; ?>>TRANSFER</option>
                            <option value="QRIS" <?php echo (isset($edit_data) && $edit_data['metode_bayar'] == 'QRIS') ? 'selected' : ''; ?>>QRIS</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="2" placeholder="Catatan transaksi..."><?php echo isset($edit_data) ? htmlspecialchars($edit_data['keterangan']) : ''; ?></textarea>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" name="<?php echo isset($edit_data) ? 'update' : 'tambah'; ?>" 
                                class="btn btn-primary">
                            <i class="fas fa-<?php echo isset($edit_data) ? 'save' : 'plus'; ?> me-1"></i>
                            <?php echo isset($edit_data) ? 'Update Data' : 'Simpan Data'; ?>
                        </button>
                        
                        <?php if (isset($edit_data)): ?>
                            <a href="transaksiN10004.php" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>Batal
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-7 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Transaksi</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" width="50">id_transaksi</th>
                                <th>tgl_transaksi</th>
                                <th class="text-center">id_pelanggan</th>
                                <th class="text-end">total_bayar</th>
                                <th>metode_bayar</th>
                                <th>keterangan</th>
                                <th class="text-center" width="120">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT t.*, p.nama as nama_pelanggan 
                                     FROM transaksin10004 t
                                     LEFT JOIN pelanggann10004 p ON t.id_pelanggan = p.id_pelanggan
                                     ORDER BY t.id_transaksi ASC";
                            $result = mysqli_query($conn, $query);
                            
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<td class='text-center'>" . $row['id_transaksi'] . "</td>";
                                    echo "<td>" . $row['tgl_transaksi'] . "</td>";
                                    echo "<td class='text-center' title='" . htmlspecialchars($row['nama_pelanggan']) . "'>" . $row['id_pelanggan'] . "</td>";
                                    echo "<td class='text-end'>" . number_format($row['total_bayar'], 0, ',', '.') . "</td>";
                                    echo "<td>" . $row['metode_bayar'] . "</td>";
                                    echo "<td>" . htmlspecialchars($row['keterangan']) . "</td>";
                                    echo "<td class='text-center'>
                                            <div class='btn-group btn-group-sm' role='group'>
                                                <a href='transaksiN10004.php?edit=" . $row['id_transaksi'] . "' 
                                                   class='btn btn-warning' title='Edit'>
                                                   <i class='fas fa-edit'></i>
                                                </a>
                                                <a href='transaksiN10004.php?hapus=" . $row['id_transaksi'] . "' 
                                                   class='btn btn-danger' 
                                                   onclick=\"return confirm('Hapus permanen transaksi ID " . $row['id_transaksi'] . "?')\"
                                                   title='Hapus'>
                                                   <i class='fas fa-trash'></i>
                                                </a>
                                            </div>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr>
                                        <td colspan='7' class='text-center py-4'>
                                            <i class='fas fa-shopping-cart fa-2x text-muted mb-3'></i><br>
                                            <span class='text-muted'>Belum ada data transaksi</span>
                                        </td>
                                      </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
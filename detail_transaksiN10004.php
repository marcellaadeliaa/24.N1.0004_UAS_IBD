<?php
// detail_transaksiN10004.php - CRUD Detail Transaksi dengan Delete Permanen
// NIM: 24.N1.0004
// NAMA: Marcella Adelia Putri

require_once 'config.php';
include 'header.php';

$edit_data = null;

// ============================================
// ✅ FUNGSI BARU: Update Total Transaksi
// ============================================
function updateTransactionTotal($conn, $id_transaksi) {
    // Hitung ulang total dari semua detail transaksi ini
    $query = "SELECT COALESCE(SUM(subtotal), 0) as new_total 
              FROM detail_transaksin10004 
              WHERE id_transaksi = $id_transaksi";
    $result = mysqli_query($conn, $query);
    $new_total = mysqli_fetch_assoc($result)['new_total'];
    
    // Update total_bayar di tabel transaksi
    $update_query = "UPDATE transaksin10004 
                    SET total_bayar = '$new_total'
                    WHERE id_transaksi = $id_transaksi";
    
    return mysqli_query($conn, $update_query);
}

// ============================================
// CREATE - TAMBAH DETAIL
// ============================================
if (isset($_POST['tambah'])) {
    $id_transaksi = clean_input($_POST['id_transaksi']);
    $id_buku = clean_input($_POST['id_buku']);
    $qty = clean_input($_POST['qty']);
    $harga_satuan = clean_input($_POST['harga_satuan']);
    $subtotal = clean_input($_POST['subtotal']);
    
    // Mulai transaction
    mysqli_begin_transaction($conn);
    
    try {
        // 1. Insert detail transaksi
        $query = "INSERT INTO detail_transaksiN10004 (id_transaksi, id_buku, qty, harga_satuan, subtotal) 
                  VALUES ('$id_transaksi', '$id_buku', '$qty', '$harga_satuan', '$subtotal')";
        
        if (!mysqli_query($conn, $query)) {
            throw new Exception("Gagal insert detail: " . mysqli_error($conn));
        }
        
        // 2. ✅ UPDATE TOTAL TRANSAKSI
        if (!updateTransactionTotal($conn, $id_transaksi)) {
            throw new Exception("Gagal update total transaksi: " . mysqli_error($conn));
        }
        
        // Commit transaction
        mysqli_commit($conn);
        
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                <i class='fas fa-check-circle me-2'></i> Data detail transaksi berhasil ditambahkan! Total transaksi telah diperbarui.
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
        
    } catch (Exception $e) {
        // Rollback jika ada error
        mysqli_rollback($conn);
        echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}

// ============================================
// UPDATE - EDIT DETAIL
// ============================================
if (isset($_POST['update'])) {
    $id_detail = clean_input($_POST['id_detail']);
    $id_transaksi = clean_input($_POST['id_transaksi']);
    $id_buku = clean_input($_POST['id_buku']);
    $qty = clean_input($_POST['qty']);
    $harga_satuan = clean_input($_POST['harga_satuan']);
    $subtotal = clean_input($_POST['subtotal']);
    
    // Mulai transaction
    mysqli_begin_transaction($conn);
    
    try {
        // 1. Update detail transaksi
        $query = "UPDATE detail_transaksiN10004 SET 
                  id_transaksi='$id_transaksi', 
                  id_buku='$id_buku', 
                  qty='$qty', 
                  harga_satuan='$harga_satuan', 
                  subtotal='$subtotal' 
                  WHERE id_detail='$id_detail'";
        
        if (!mysqli_query($conn, $query)) {
            throw new Exception("Gagal update detail: " . mysqli_error($conn));
        }
        
        // 2. ✅ UPDATE TOTAL TRANSAKSI
        if (!updateTransactionTotal($conn, $id_transaksi)) {
            throw new Exception("Gagal update total transaksi: " . mysqli_error($conn));
        }
        
        // Commit transaction
        mysqli_commit($conn);
        
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                <i class='fas fa-check-circle me-2'></i> Data detail transaksi berhasil diupdate! Total transaksi telah diperbarui.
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
// DELETE - HAPUS DETAIL
// ============================================
if (isset($_GET['hapus'])) {
    $id_detail = clean_input($_GET['hapus']);
    
    // Dapatkan id_transaksi sebelum menghapus
    $query_get = "SELECT id_transaksi FROM detail_transaksiN10004 WHERE id_detail='$id_detail'";
    $result_get = mysqli_query($conn, $query_get);
    $data_get = mysqli_fetch_assoc($result_get);
    $id_transaksi = $data_get['id_transaksi'];
    
    // Mulai transaction
    mysqli_begin_transaction($conn);
    
    try {
        // 1. Hapus detail transaksi
        $query = "DELETE FROM detail_transaksiN10004 WHERE id_detail='$id_detail'";
        
        if (!mysqli_query($conn, $query)) {
            throw new Exception("Gagal hapus detail: " . mysqli_error($conn));
        }
        
        // 2. ✅ UPDATE TOTAL TRANSAKSI
        if (!updateTransactionTotal($conn, $id_transaksi)) {
            throw new Exception("Gagal update total transaksi: " . mysqli_error($conn));
        }
        
        // Commit transaction
        mysqli_commit($conn);
        
        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                <i class='fas fa-times-circle me-2'></i> Data detail transaksi berhasil dihapus! Total transaksi telah diperbarui.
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
    $id_detail = clean_input($_GET['edit']);
    $query = "SELECT * FROM detail_transaksiN10004 WHERE id_detail='$id_detail'";
    $result = mysqli_query($conn, $query);
    $edit_data = mysqli_fetch_assoc($result);
}

// Ambil data transaksi untuk dropdown
$query_transaksi = "SELECT * FROM transaksiN10004 ORDER BY id_transaksi DESC";
$result_transaksi = mysqli_query($conn, $query_transaksi);

// Ambil data buku untuk dropdown
$query_buku = "SELECT * FROM bukuN10004 ORDER BY judul";
$result_buku = mysqli_query($conn, $query_buku);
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
            <i class="fas fa-list-check"></i>
            <span>Manajemen Detail Transaksi</span>
        </h2>
        <p class="lead text-muted">Form CRUD untuk detail transaksi</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-<?php echo isset($edit_data) ? 'edit' : 'plus'; ?> me-2"></i><?php echo isset($edit_data) ? 'Edit Detail Transaksi' : 'Tambah Detail Transaksi'; ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <?php if (isset($edit_data)): ?>
                        <input type="hidden" name="id_detail" value="<?php echo $edit_data['id_detail']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="id_transaksi" class="form-label">Transaksi <span class="text-danger">*</span></label>
                        <select class="form-select" id="id_transaksi" name="id_transaksi" required>
                            <option value="">- Pilih Transaksi -</option>
                            <?php
                            if (mysqli_num_rows($result_transaksi) > 0) {
                                mysqli_data_seek($result_transaksi, 0);
                                while ($row = mysqli_fetch_assoc($result_transaksi)) {
                                    $selected = (isset($edit_data) && $edit_data['id_transaksi'] == $row['id_transaksi']) ? 'selected' : '';
                                    echo "<option value='" . $row['id_transaksi'] . "' $selected>#" . $row['id_transaksi'] . " - " . date('d/m/Y', strtotime($row['tgl_transaksi'])) . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="id_buku" class="form-label">Buku <span class="text-danger">*</span></label>
                        <select class="form-select" id="id_buku" name="id_buku" required>
                            <option value="">- Pilih Buku -</option>
                            <?php
                            if (mysqli_num_rows($result_buku) > 0) {
                                mysqli_data_seek($result_buku, 0);
                                while ($row = mysqli_fetch_assoc($result_buku)) {
                                    $selected = (isset($edit_data) && $edit_data['id_buku'] == $row['id_buku']) ? 'selected' : '';
                                    $harga = isset($edit_data) ? $edit_data['harga_satuan'] : $row['harga'];
                                    echo "<option value='" . $row['id_buku'] . "' data-harga='" . $harga . "' $selected>" . $row['judul'] . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="qty" class="form-label">Qty <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="qty" name="qty" 
                                   min="1" 
                                   value="<?php echo isset($edit_data) ? $edit_data['qty'] : '1'; ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="harga_satuan" class="form-label">Harga <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="harga_satuan" name="harga_satuan" 
                                   min="0" step="1000" 
                                   value="<?php echo isset($edit_data) ? $edit_data['harga_satuan'] : ''; ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="subtotal" class="form-label">Subtotal <span class="text-danger">*</span></label>
                        <input type="number" class="form-control bg-light" id="subtotal" name="subtotal" 
                               min="0" step="1000" readonly
                               value="<?php echo isset($edit_data) ? $edit_data['subtotal'] : ''; ?>" required>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" name="<?php echo isset($edit_data) ? 'update' : 'tambah'; ?>" 
                                class="btn btn-primary">
                            <i class="fas fa-<?php echo isset($edit_data) ? 'save' : 'plus'; ?> me-1"></i>
                            <?php echo isset($edit_data) ? 'Update Data' : 'Simpan Data'; ?>
                        </button>
                        
                        <?php if (isset($edit_data)): ?>
                            <a href="detail_transaksiN10004.php" class="btn btn-outline-secondary">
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
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Detail Transaksi</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" width="50">id_detail</th>
                                <th class="text-center">id_transaksi</th>
                                <th class="text-center">id_buku</th>
                                <th class="text-center">qty</th>
                                <th class="text-end">harga_satuan</th>
                                <th class="text-end">subtotal</th>
                                <th class="text-center" width="120">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT d.*, t.tgl_transaksi, b.judul 
                                     FROM detail_transaksiN10004 d
                                     LEFT JOIN transaksiN10004 t ON d.id_transaksi = t.id_transaksi
                                     LEFT JOIN bukuN10004 b ON d.id_buku = b.id_buku
                                     ORDER BY d.id_detail ASC";
                            $result = mysqli_query($conn, $query);
                            
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<td class='text-center'>" . $row['id_detail'] . "</td>";
                                    $tgl = date('d/m/Y', strtotime($row['tgl_transaksi']));
                                    echo "<td class='text-center' title='Tgl: $tgl'>" . $row['id_transaksi'] . "</td>";
                                    echo "<td class='text-center' title='" . htmlspecialchars($row['judul']) . "'>" . $row['id_buku'] . "</td>";
                                    echo "<td class='text-center'>" . $row['qty'] . "</td>";
                                    echo "<td class='text-end'>" . number_format($row['harga_satuan'], 0, ',', '') . "</td>";
                                    echo "<td class='text-end'>" . number_format($row['subtotal'], 0, ',', '') . "</td>";
                                    echo "<td class='text-center'>
                                            <div class='btn-group btn-group-sm' role='group'>
                                                <a href='detail_transaksiN10004.php?edit=" . $row['id_detail'] . "' 
                                                   class='btn btn-warning' title='Edit'>
                                                   <i class='fas fa-edit'></i>
                                                </a>
                                                <a href='detail_transaksiN10004.php?hapus=" . $row['id_detail'] . "' 
                                                   class='btn btn-danger' 
                                                   onclick=\"return confirm('Hapus permanen detail ID " . $row['id_detail'] . "?')\"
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
                                            <i class='fas fa-list-check fa-2x text-muted mb-3'></i><br>
                                            <span class='text-muted'>Belum ada data detail transaksi</span>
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

<script>
// Logic otomatis mengisi harga dan subtotal
document.addEventListener('DOMContentLoaded', function() {
    const bukuSelect = document.getElementById('id_buku');
    const qtyInput = document.getElementById('qty');
    const hargaInput = document.getElementById('harga_satuan');
    const subtotalInput = document.getElementById('subtotal');
    
    // Saat buku dipilih, otomatis isi harga satuan
    bukuSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const harga = selectedOption.getAttribute('data-harga');
        
        if (harga) {
            hargaInput.value = harga;
            calculateSubtotal();
        }
    });
    
    // Hitung subtotal saat qty atau harga berubah
    qtyInput.addEventListener('input', calculateSubtotal);
    hargaInput.addEventListener('input', calculateSubtotal);
    
    function calculateSubtotal() {
        const qty = parseFloat(qtyInput.value) || 0;
        const harga = parseFloat(hargaInput.value) || 0;
        const subtotal = qty * harga;
        subtotalInput.value = subtotal;
    }
    
    // Inisialisasi perhitungan pertama kali
    calculateSubtotal();
});
</script>

<?php include 'footer.php'; ?>
<?php
// pelangganN10004.php - CRUD Pelanggan dengan Delete Permanen
// NIM: 24.N1.0004
// NAMA: Marcella Adelia Putri

require_once 'config.php';
include 'header.php';

// CREATE
if (isset($_POST['tambah'])) {
    $nama = clean_input($_POST['nama']);
    $alamat = clean_input($_POST['alamat']);
    $telepon = clean_input($_POST['telepon']);
    $email = clean_input($_POST['email']);
    
    $query = "INSERT INTO pelanggann10004 (nama, alamat, telepon, email) 
              VALUES ('$nama', '$alamat', '$telepon', '$email')";
    
    if (mysqli_query($conn, $query)) {
        echo "<div class='alert alert-success'>Data pelanggan berhasil ditambahkan!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// UPDATE
if (isset($_POST['update'])) {
    $id_pelanggan = clean_input($_POST['id_pelanggan']);
    $nama = clean_input($_POST['nama']);
    $alamat = clean_input($_POST['alamat']);
    $telepon = clean_input($_POST['telepon']);
    $email = clean_input($_POST['email']);
    
    $query = "UPDATE pelanggann10004 
              SET nama='$nama', 
                  alamat='$alamat', 
                  telepon='$telepon',
                  email='$email'
              WHERE id_pelanggan='$id_pelanggan'";
    
    if (mysqli_query($conn, $query)) {
        echo "<div class='alert alert-success'>Data pelanggan berhasil diupdate!</div>";
        $edit_data = null;
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// DELETE PERMANEN
if (isset($_GET['hapus'])) {
    $id_pelanggan = clean_input($_GET['hapus']);
    
    // Cek apakah pelanggan digunakan di transaksi
    $cek_query = "SELECT COUNT(*) as total FROM transaksin10004 WHERE id_pelanggan='$id_pelanggan'";
    $cek_result = mysqli_query($conn, $cek_query);
    $cek_data = mysqli_fetch_assoc($cek_result);
    
    if ($cek_data['total'] > 0) {
        echo "<div class='alert alert-danger'>Pelanggan tidak dapat dihapus karena masih memiliki transaksi!</div>";
    } else {
        $query = "DELETE FROM pelanggann10004 WHERE id_pelanggan='$id_pelanggan'";
        
        if (mysqli_query($conn, $query)) {
            echo "<div class='alert alert-danger'>Data pelanggan berhasil dihapus permanen!</div>";
        } else {
            echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}

// READ untuk edit
if (isset($_GET['edit']) && !isset($_POST['update'])) {
    $id_pelanggan = clean_input($_GET['edit']);
    $query = "SELECT * FROM pelanggann10004 WHERE id_pelanggan='$id_pelanggan'";
    $result = mysqli_query($conn, $query);
    $edit_data = mysqli_fetch_assoc($result);
}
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
</style>

<div class="row">
    <div class="col-md-12">
        <h2 class="page-title">
            <i class="fas fa-users"></i>
            <span>Manajemen Data Pelanggan</span>
        </h2>
        <p class="lead text-muted">Form CRUD untuk data pelanggan</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-<?php echo isset($edit_data) ? 'edit' : 'plus'; ?> me-2"></i><?php echo isset($edit_data) ? 'Edit Data Pelanggan' : 'Tambah Data Pelanggan'; ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <?php if (isset($edit_data)): ?>
                        <input type="hidden" name="id_pelanggan" value="<?php echo $edit_data['id_pelanggan']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="nama" class="form-label">
                            <i class="fas fa-user"></i>
                            <span>Nama Pelanggan <span class="text-danger">*</span></span>
                        </label>
                        <input type="text" class="form-control" id="nama" name="nama" 
                               value="<?php echo isset($edit_data) ? htmlspecialchars($edit_data['nama']) : ''; ?>" 
                               required placeholder="Contoh: Budi Santoso"
                               autofocus>
                        <div class="form-text">Masukkan nama lengkap pelanggan</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="alamat" class="form-label">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Alamat</span>
                        </label>
                        <textarea class="form-control" id="alamat" name="alamat" 
                                  rows="2" placeholder="Alamat lengkap pelanggan"><?php echo isset($edit_data) ? htmlspecialchars($edit_data['alamat']) : ''; ?></textarea>
                        <div class="form-text">Masukkan alamat pelanggan (opsional)</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="telepon" class="form-label">
                            <i class="fas fa-phone"></i>
                            <span>Telepon</span>
                        </label>
                        <input type="text" class="form-control" id="telepon" name="telepon" 
                               value="<?php echo isset($edit_data) ? htmlspecialchars($edit_data['telepon']) : ''; ?>" 
                               placeholder="Contoh: 081234567890">
                        <div class="form-text">Masukkan nomor telepon pelanggan (opsional)</div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i>
                            <span>Email</span>
                        </label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo isset($edit_data) ? htmlspecialchars($edit_data['email']) : ''; ?>" 
                               placeholder="Contoh: budi@email.com">
                        <div class="form-text">Masukkan alamat email pelanggan (opsional)</div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" name="<?php echo isset($edit_data) ? 'update' : 'tambah'; ?>" 
                                class="btn btn-primary">
                            <i class="fas fa-<?php echo isset($edit_data) ? 'save' : 'plus'; ?> me-1"></i>
                            <?php echo isset($edit_data) ? 'Update Data' : 'Simpan Data'; ?>
                        </button>
                        
                        <?php if (isset($edit_data)): ?>
                            <a href="pelangganN10004.php" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>Batal
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Pelanggan</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="70">ID</th>
                                <th>Nama Pelanggan</th>
                                <th>Alamat</th>
                                <th>Telepon</th>
                                <th>Email</th>
                                <th width="140" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT * FROM pelanggann10004 ORDER BY id_pelanggan";
                            $result = mysqli_query($conn, $query);
                            
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<td><span class='badge bg-primary'>" . $row['id_pelanggan'] . "</span></td>";
                                    echo "<td><i class='fas fa-user me-2 text-muted'></i>" . htmlspecialchars($row['nama']) . "</td>";
                                    echo "<td><small>" . ($row['alamat'] ? htmlspecialchars($row['alamat']) : '-') . "</small></td>";
                                    echo "<td><small>" . ($row['telepon'] ? htmlspecialchars($row['telepon']) : '-') . "</small></td>";
                                    echo "<td><small>" . ($row['email'] ? htmlspecialchars($row['email']) : '-') . "</small></td>";
                                    echo "<td class='text-center'>
                                            <div class='btn-group btn-group-sm' role='group'>
                                                <a href='pelangganN10004.php?edit=" . $row['id_pelanggan'] . "' 
                                                   class='btn btn-warning' title='Edit'>
                                                   <i class='fas fa-edit'></i>
                                                </a>
                                                <a href='pelangganN10004.php?hapus=" . $row['id_pelanggan'] . "' 
                                                   class='btn btn-danger' 
                                                   onclick=\"return confirm('Hapus permanen pelanggan \\\"" . htmlspecialchars($row['nama']) . "\\\"?')\"
                                                   title='Hapus'>
                                                   <i class='fas fa-trash'></i>
                                                </a>
                                            </div>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr>
                                        <td colspan='6' class='text-center py-4'>
                                            <i class='fas fa-inbox fa-2x text-muted mb-3'></i><br>
                                            <span class='text-muted'>Belum ada data pelanggan</span>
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
<?php
// penerbitN10004.php - CRUD Penerbit dengan Delete Permanen
// NIM: 24.N1.0004
// NAMA: Marcella Adelia Putri

require_once 'config.php';
include 'header.php';

// CREATE
if (isset($_POST['tambah'])) {
    $nama_penerbit = clean_input($_POST['nama_penerbit']);
    $alamat = clean_input($_POST['alamat']);
    $telepon = clean_input($_POST['telepon']);
    
    $query = "INSERT INTO penerbitn10004 (nama_penerbit, alamat, telepon) 
              VALUES ('$nama_penerbit', '$alamat', '$telepon')";
    
    if (mysqli_query($conn, $query)) {
        echo "<div class='alert alert-success'>Data penerbit berhasil ditambahkan!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// UPDATE
if (isset($_POST['update'])) {
    $id_penerbit = clean_input($_POST['id_penerbit']);
    $nama_penerbit = clean_input($_POST['nama_penerbit']);
    $alamat = clean_input($_POST['alamat']);
    $telepon = clean_input($_POST['telepon']);
    
    $query = "UPDATE penerbitn10004 
              SET nama_penerbit='$nama_penerbit', 
                  alamat='$alamat', 
                  telepon='$telepon' 
              WHERE id_penerbit='$id_penerbit'";
    
    if (mysqli_query($conn, $query)) {
        echo "<div class='alert alert-success'>Data penerbit berhasil diupdate!</div>";
        $edit_data = null;
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// DELETE PERMANEN
if (isset($_GET['hapus'])) {
    $id_penerbit = clean_input($_GET['hapus']);
    
    // Cek apakah penerbit digunakan di buku
    $cek_query = "SELECT COUNT(*) as total FROM bukun10004 WHERE id_penerbit='$id_penerbit'";
    $cek_result = mysqli_query($conn, $cek_query);
    $cek_data = mysqli_fetch_assoc($cek_result);
    
    if ($cek_data['total'] > 0) {
        echo "<div class='alert alert-danger'>Penerbit tidak dapat dihapus karena masih digunakan di data buku!</div>";
    } else {
        $query = "DELETE FROM penerbitn10004 WHERE id_penerbit='$id_penerbit'";
        
        if (mysqli_query($conn, $query)) {
            echo "<div class='alert alert-danger'>Data penerbit berhasil dihapus permanen!</div>";
        } else {
            echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}

// READ untuk edit
if (isset($_GET['edit']) && !isset($_POST['update'])) {
    $id_penerbit = clean_input($_GET['edit']);
    $query = "SELECT * FROM penerbitn10004 WHERE id_penerbit='$id_penerbit'";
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
            <i class="fas fa-building"></i>
            <span>Manajemen Data Penerbit</span>
        </h2>
        <p class="lead text-muted">Form CRUD untuk data penerbit buku</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-<?php echo isset($edit_data) ? 'edit' : 'plus'; ?> me-2"></i><?php echo isset($edit_data) ? 'Edit Data Penerbit' : 'Tambah Data Penerbit'; ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <?php if (isset($edit_data)): ?>
                        <input type="hidden" name="id_penerbit" value="<?php echo $edit_data['id_penerbit']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="nama_penerbit" class="form-label">
                            <i class="fas fa-building"></i>
                            <span>Nama Penerbit <span class="text-danger">*</span></span>
                        </label>
                        <input type="text" class="form-control" id="nama_penerbit" name="nama_penerbit" 
                               value="<?php echo isset($edit_data) ? htmlspecialchars($edit_data['nama_penerbit']) : ''; ?>" 
                               required placeholder="Contoh: Gramedia, Erlangga, Mizan"
                               autofocus>
                        <div class="form-text">Masukkan nama penerbit buku</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="alamat" class="form-label">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Alamat</span>
                        </label>
                        <textarea class="form-control" id="alamat" name="alamat" 
                                  rows="2" placeholder="Alamat lengkap penerbit"><?php echo isset($edit_data) ? htmlspecialchars($edit_data['alamat']) : ''; ?></textarea>
                        <div class="form-text">Masukkan alamat penerbit (opsional)</div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="telepon" class="form-label">
                            <i class="fas fa-phone"></i>
                            <span>Telepon</span>
                        </label>
                        <input type="text" class="form-control" id="telepon" name="telepon" 
                               value="<?php echo isset($edit_data) ? htmlspecialchars($edit_data['telepon']) : ''; ?>" 
                               placeholder="Contoh: 021-1234567">
                        <div class="form-text">Masukkan nomor telepon penerbit (opsional)</div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" name="<?php echo isset($edit_data) ? 'update' : 'tambah'; ?>" 
                                class="btn btn-primary">
                            <i class="fas fa-<?php echo isset($edit_data) ? 'save' : 'plus'; ?> me-1"></i>
                            <?php echo isset($edit_data) ? 'Update Data' : 'Simpan Data'; ?>
                        </button>
                        
                        <?php if (isset($edit_data)): ?>
                            <a href="penerbitN10004.php" class="btn btn-outline-secondary">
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
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Penerbit</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="70">ID</th>
                                <th>Nama Penerbit</th>
                                <th>Alamat</th>
                                <th>Telepon</th>
                                <th width="140" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT * FROM penerbitn10004 ORDER BY id_penerbit";
                            $result = mysqli_query($conn, $query);
                            
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<td><span class='badge bg-primary'>" . $row['id_penerbit'] . "</span></td>";
                                    echo "<td><i class='fas fa-building me-2 text-muted'></i>" . htmlspecialchars($row['nama_penerbit']) . "</td>";
                                    echo "<td><small>" . ($row['alamat'] ? htmlspecialchars($row['alamat']) : '-') . "</small></td>";
                                    echo "<td><small>" . ($row['telepon'] ? htmlspecialchars($row['telepon']) : '-') . "</small></td>";
                                    echo "<td class='text-center'>
                                            <div class='btn-group btn-group-sm' role='group'>
                                                <a href='penerbitN10004.php?edit=" . $row['id_penerbit'] . "' 
                                                   class='btn btn-warning' title='Edit'>
                                                   <i class='fas fa-edit'></i>
                                                </a>
                                                <a href='penerbitN10004.php?hapus=" . $row['id_penerbit'] . "' 
                                                   class='btn btn-danger' 
                                                   onclick=\"return confirm('Hapus permanen penerbit \\\"" . htmlspecialchars($row['nama_penerbit']) . "\\\"?')\"
                                                   title='Hapus'>
                                                   <i class='fas fa-trash'></i>
                                                </a>
                                            </div>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr>
                                        <td colspan='5' class='text-center py-4'>
                                            <i class='fas fa-inbox fa-2x text-muted mb-3'></i><br>
                                            <span class='text-muted'>Belum ada data penerbit</span>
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
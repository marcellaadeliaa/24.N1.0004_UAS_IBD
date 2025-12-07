<?php
// kategoriN10004.php - CRUD Kategori dengan Delete Permanen
// NIM: 24.N1.0004
// NAMA: Marcella Adelia Putri

require_once 'config.php';
include 'header.php';

// CREATE
if (isset($_POST['tambah'])) {
    $nama_kategori = clean_input($_POST['nama_kategori']);
    
    $query = "INSERT INTO kategoriN10004 (nama_kategori) VALUES ('$nama_kategori')";
    
    if (mysqli_query($conn, $query)) {
        echo "<div class='alert alert-success'>Data kategori berhasil ditambahkan!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// UPDATE
if (isset($_POST['update'])) {
    $id_kategori = clean_input($_POST['id_kategori']);
    $nama_kategori = clean_input($_POST['nama_kategori']);
    
    $query = "UPDATE kategoriN10004 SET nama_kategori='$nama_kategori' WHERE id_kategori='$id_kategori'";
    
    if (mysqli_query($conn, $query)) {
        echo "<div class='alert alert-success'>Data kategori berhasil diupdate!</div>";
        $edit_data = null;
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// DELETE PERMANEN
if (isset($_GET['hapus'])) {
    $id_kategori = clean_input($_GET['hapus']);
    
    // Cek apakah kategori digunakan di buku
    $cek_query = "SELECT COUNT(*) as total FROM bukun10004 WHERE id_kategori='$id_kategori'";
    $cek_result = mysqli_query($conn, $cek_query);
    $cek_data = mysqli_fetch_assoc($cek_result);
    
    if ($cek_data['total'] > 0) {
        echo "<div class='alert alert-danger'>Kategori tidak dapat dihapus karena masih digunakan di data buku!</div>";
    } else {
        $query = "DELETE FROM kategoriN10004 WHERE id_kategori='$id_kategori'";
        
        if (mysqli_query($conn, $query)) {
            echo "<div class='alert alert-danger'>Data kategori berhasil dihapus permanen!</div>";
        } else {
            echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}

// READ untuk edit
if (isset($_GET['edit']) && !isset($_POST['update'])) {
    $id_kategori = clean_input($_GET['edit']);
    $query = "SELECT * FROM kategoriN10004 WHERE id_kategori='$id_kategori'";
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
            <i class="fas fa-tags"></i>
            <span>Manajemen Data Kategori</span>
        </h2>
        <p class="lead text-muted">Form CRUD untuk data kategori buku</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-<?php echo isset($edit_data) ? 'edit' : 'plus'; ?> me-2"></i><?php echo isset($edit_data) ? 'Edit Data Kategori' : 'Tambah Data Kategori'; ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <?php if (isset($edit_data)): ?>
                        <input type="hidden" name="id_kategori" value="<?php echo $edit_data['id_kategori']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-4">
                        <label for="nama_kategori" class="form-label">
                            <i class="fas fa-tag"></i>
                            <span>Nama Kategori <span class="text-danger">*</span></span>
                        </label>
                        <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" 
                               value="<?php echo isset($edit_data) ? htmlspecialchars($edit_data['nama_kategori']) : ''; ?>" 
                               required placeholder="Contoh: Novel, Komik, Pendidikan"
                               autofocus>
                        <div class="form-text">Masukkan nama kategori buku</div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" name="<?php echo isset($edit_data) ? 'update' : 'tambah'; ?>" 
                                class="btn btn-primary">
                            <i class="fas fa-<?php echo isset($edit_data) ? 'save' : 'plus'; ?> me-1"></i>
                            <?php echo isset($edit_data) ? 'Update Data' : 'Simpan Data'; ?>
                        </button>
                        
                        <?php if (isset($edit_data)): ?>
                            <a href="kategoriN10004.php" class="btn btn-outline-secondary">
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
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Kategori</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="70">ID</th>
                                <th>Nama Kategori</th>
                                <th width="140" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT * FROM kategoriN10004 ORDER BY id_kategori";
                            $result = mysqli_query($conn, $query);
                            
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<td><span class='badge bg-primary'>" . $row['id_kategori'] . "</span></td>";
                                    echo "<td><i class='fas fa-tag me-2 text-muted'></i>" . htmlspecialchars($row['nama_kategori']) . "</td>";
                                    echo "<td class='text-center'>
                                            <div class='btn-group btn-group-sm' role='group'>
                                                <a href='kategoriN10004.php?edit=" . $row['id_kategori'] . "' 
                                                   class='btn btn-warning' title='Edit'>
                                                   <i class='fas fa-edit'></i>
                                                </a>
                                                <a href='kategoriN10004.php?hapus=" . $row['id_kategori'] . "' 
                                                   class='btn btn-danger' 
                                                   onclick=\"return confirm('Hapus permanen kategori \\\"" . htmlspecialchars($row['nama_kategori']) . "\\\"?')\"
                                                   title='Hapus'>
                                                   <i class='fas fa-trash'></i>
                                                </a>
                                            </div>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr>
                                        <td colspan='3' class='text-center py-4'>
                                            <i class='fas fa-inbox fa-2x text-muted mb-3'></i><br>
                                            <span class='text-muted'>Belum ada data kategori</span>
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
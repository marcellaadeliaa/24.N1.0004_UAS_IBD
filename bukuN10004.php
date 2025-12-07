<?php
// bukuN10004.php - CRUD Buku dengan Delete Permanen
// NIM: 24.N1.0004
// NAMA: Marcella Adelia Putri

require_once 'config.php';
include 'header.php';

$edit_data = null;

// CREATE
if (isset($_POST['tambah'])) {
    $isbn = clean_input($_POST['isbn']);
    $judul = clean_input($_POST['judul']);
    $id_kategori = clean_input($_POST['id_kategori']);
    $id_penerbit = clean_input($_POST['id_penerbit']);
    $penulis = clean_input($_POST['penulis']);
    $tahun_terbit = clean_input($_POST['tahun_terbit']);
    $harga = clean_input($_POST['harga']);
    $stok = clean_input($_POST['stok']);
    
    $query = "INSERT INTO bukun10004 (isbn, judul, id_kategori, id_penerbit, penulis, tahun_terbit, harga, stok) 
              VALUES ('$isbn', '$judul', '$id_kategori', '$id_penerbit', '$penulis', '$tahun_terbit', '$harga', '$stok')";
    
    if (mysqli_query($conn, $query)) {
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                <i class='fas fa-check-circle me-2'></i> Data buku berhasil ditambahkan!
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// UPDATE
if (isset($_POST['update'])) {
    $id_buku = clean_input($_POST['id_buku']);
    $isbn = clean_input($_POST['isbn']);
    $judul = clean_input($_POST['judul']);
    $id_kategori = clean_input($_POST['id_kategori']);
    $id_penerbit = clean_input($_POST['id_penerbit']);
    $penulis = clean_input($_POST['penulis']);
    $tahun_terbit = clean_input($_POST['tahun_terbit']);
    $harga = clean_input($_POST['harga']);
    $stok = clean_input($_POST['stok']);
    
    $query = "UPDATE bukun10004 SET 
              isbn='$isbn', 
              judul='$judul', 
              id_kategori='$id_kategori', 
              id_penerbit='$id_penerbit', 
              penulis='$penulis', 
              tahun_terbit='$tahun_terbit', 
              harga='$harga', 
              stok='$stok',
              updated_at=NOW()
              WHERE id_buku='$id_buku'";
    
    if (mysqli_query($conn, $query)) {
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                <i class='fas fa-check-circle me-2'></i> Data buku berhasil diupdate!
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
        $edit_data = null;
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// DELETE PERMANEN
if (isset($_GET['hapus'])) {
    $id_buku = clean_input($_GET['hapus']);
    
    // Cek apakah buku digunakan di detail transaksi
    $cek_query = "SELECT COUNT(*) as total FROM detail_transaksin10004 WHERE id_buku='$id_buku'";
    $cek_result = mysqli_query($conn, $cek_query);
    $cek_data = mysqli_fetch_assoc($cek_result);
    
    if ($cek_data['total'] > 0) {
        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                <i class='fas fa-exclamation-triangle me-2'></i> <strong>GAGAL:</strong> Buku tidak dapat dihapus karena sudah ada riwayat transaksi!
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    } else {
        $query = "DELETE FROM bukun10004 WHERE id_buku='$id_buku'";
        
        if (mysqli_query($conn, $query)) {
            echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                    <i class='fas fa-times-circle me-2'></i> Data buku berhasil dihapus permanen!
                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                  </div>";
        } else {
            echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}

// READ untuk edit
if (isset($_GET['edit']) && !isset($_POST['update'])) {
    $id_buku = clean_input($_GET['edit']);
    $query = "SELECT * FROM bukun10004 WHERE id_buku='$id_buku'";
    $result = mysqli_query($conn, $query);
    $edit_data = mysqli_fetch_assoc($result);
}

// Load Dropdown Data
$query_kategori = "SELECT * FROM kategorin10004 ORDER BY nama_kategori";
$result_kategori = mysqli_query($conn, $query_kategori);

$query_penerbit = "SELECT * FROM penerbitn10004 ORDER BY nama_penerbit";
$result_penerbit = mysqli_query($conn, $query_penerbit);
?>

<style>
    /* Styling standar agar sama dengan penerbitN10004.php */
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
    /* Animasi Alert */
    .alert {
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        border: none;
        border-left: 5px solid;
        margin-bottom: 20px;
    }
    /* Warna stok rendah */
    .stok-rendah {
        color: #dc3545;
        font-weight: bold;
    }
</style>

<div class="row">
    <div class="col-md-12">
        <h2 class="page-title">
            <i class="fas fa-book"></i>
            <span>Manajemen Data Buku</span>
        </h2>
        <p class="lead text-muted">Form CRUD untuk data buku</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-<?php echo isset($edit_data) ? 'edit' : 'plus'; ?> me-2"></i><?php echo isset($edit_data) ? 'Edit Data Buku' : 'Tambah Data Buku'; ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <?php if (isset($edit_data)): ?>
                        <input type="hidden" name="id_buku" value="<?php echo $edit_data['id_buku']; ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="isbn" class="form-label">ISBN</label>
                            <input type="text" class="form-control" id="isbn" name="isbn" 
                                   value="<?php echo isset($edit_data) ? htmlspecialchars($edit_data['isbn']) : ''; ?>" 
                                   placeholder="Contoh: 978-">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                            <input type="number" class="form-control" id="tahun_terbit" name="tahun_terbit" 
                                min="1900" max="<?php echo date('Y'); ?>" 
                                value="<?php echo isset($edit_data) ? $edit_data['tahun_terbit'] : ''; ?>" 
                                placeholder="Tahun">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="judul" name="judul" 
                               value="<?php echo isset($edit_data) ? htmlspecialchars($edit_data['judul']) : ''; ?>" 
                               required placeholder="Contoh: Laskar Pelangi">
                    </div>
                    
                    <div class="mb-3">
                        <label for="penulis" class="form-label">Penulis</label>
                        <input type="text" class="form-control" id="penulis" name="penulis" 
                               value="<?php echo isset($edit_data) ? htmlspecialchars($edit_data['penulis']) : ''; ?>" 
                               placeholder="Contoh: Andrea Hirata">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="id_kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select" id="id_kategori" name="id_kategori" required>
                                <option value="">- Pilih Kategori -</option>
                                <?php
                                if (mysqli_num_rows($result_kategori) > 0) {
                                    mysqli_data_seek($result_kategori, 0);
                                    while ($row = mysqli_fetch_assoc($result_kategori)) {
                                        $selected = (isset($edit_data) && $edit_data['id_kategori'] == $row['id_kategori']) ? 'selected' : '';
                                        echo "<option value='" . $row['id_kategori'] . "' $selected>" . $row['nama_kategori'] . "</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="id_penerbit" class="form-label">Penerbit <span class="text-danger">*</span></label>
                            <select class="form-select" id="id_penerbit" name="id_penerbit" required>
                                <option value="">- Pilih Penerbit -</option>
                                <?php
                                if (mysqli_num_rows($result_penerbit) > 0) {
                                    mysqli_data_seek($result_penerbit, 0);
                                    while ($row = mysqli_fetch_assoc($result_penerbit)) {
                                        $selected = (isset($edit_data) && $edit_data['id_penerbit'] == $row['id_penerbit']) ? 'selected' : '';
                                        echo "<option value='" . $row['id_penerbit'] . "' $selected>" . $row['nama_penerbit'] . "</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label">Harga <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="harga" name="harga" 
                                       min="0" step="100" required
                                       value="<?php echo isset($edit_data) ? $edit_data['harga'] : ''; ?>" 
                                       placeholder="Contoh: 75000">
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="stok" class="form-label">Stok</label>
                            <input type="number" class="form-control" id="stok" name="stok" 
                                   min="0"
                                   value="<?php echo isset($edit_data) ? max(0, $edit_data['stok']) : '0'; ?>">
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" name="<?php echo isset($edit_data) ? 'update' : 'tambah'; ?>" 
                                class="btn btn-primary">
                            <i class="fas fa-<?php echo isset($edit_data) ? 'save' : 'plus'; ?> me-1"></i>
                            <?php echo isset($edit_data) ? 'Update Data' : 'Simpan Data'; ?>
                        </button>
                        
                        <?php if (isset($edit_data)): ?>
                            <a href="bukuN10004.php" class="btn btn-outline-secondary">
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
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Buku</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" width="50">id_buku</th>
                                <th>isbn</th>
                                <th>judul</th>
                                <th class="text-center">id_kategori</th>
                                <th class="text-center">id_penerbit</th>
                                <th>penulis</th>
                                <th class="text-center">tahun_terbit</th>
                                <th>harga</th>
                                <th class="text-center">stok</th>
                                <th class="text-center" width="120">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT b.*, k.nama_kategori, p.nama_penerbit 
                                     FROM bukun10004 b
                                     LEFT JOIN kategorin10004 k ON b.id_kategori = k.id_kategori
                                     LEFT JOIN penerbitn10004 p ON b.id_penerbit = p.id_penerbit
                                     ORDER BY b.id_buku ASC";
                            $result = mysqli_query($conn, $query);
                            
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $stok_class = '';
                                    if ($row['stok'] < 5 && $row['stok'] >= 0) {
                                        $stok_class = 'stok-rendah';
                                    }
                                    
                                    echo "<tr>";
                                    echo "<td class='text-center'>" . $row['id_buku'] . "</td>";
                                    echo "<td>" . ($row['isbn'] ? htmlspecialchars($row['isbn']) : '-') . "</td>";
                                    echo "<td>" . htmlspecialchars($row['judul']) . "</td>";
                                    echo "<td class='text-center' title='" . htmlspecialchars($row['nama_kategori']) . "'>" . $row['id_kategori'] . "</td>";
                                    echo "<td class='text-center' title='" . htmlspecialchars($row['nama_penerbit']) . "'>" . $row['id_penerbit'] . "</td>";
                                    echo "<td>" . ($row['penulis'] ? htmlspecialchars($row['penulis']) : '-') . "</td>";
                                    echo "<td class='text-center'>" . ($row['tahun_terbit'] ?: '-') . "</td>";
                                    echo "<td>" . number_format($row['harga'], 0, ',', '.') . "</td>";
                                    echo "<td class='text-center $stok_class'>" . $row['stok'] . "</td>";
                                    echo "<td class='text-center'>
                                            <div class='btn-group btn-group-sm' role='group'>
                                                <a href='bukuN10004.php?edit=" . $row['id_buku'] . "' 
                                                   class='btn btn-warning' title='Edit'>
                                                   <i class='fas fa-edit'></i>
                                                </a>
                                                <a href='bukuN10004.php?hapus=" . $row['id_buku'] . "' 
                                                   class='btn btn-danger' 
                                                   onclick=\"return confirm('Hapus permanen buku \\\"" . htmlspecialchars($row['judul']) . "\\\"?')\"
                                                   title='Hapus'>
                                                   <i class='fas fa-trash'></i>
                                                </a>
                                            </div>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr>
                                        <td colspan='10' class='text-center py-4'>
                                            <i class='fas fa-book fa-2x text-muted mb-3'></i><br>
                                            <span class='text-muted'>Belum ada data buku</span>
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
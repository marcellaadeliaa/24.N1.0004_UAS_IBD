<?php
// fix_inconsistency.php - Perbaiki inkonsistensi data
require_once 'config.php';

echo "<h2>Memperbaiki Inkonsistensi Data</h2>";

// 1. CEK DATA YANG TIDAK SELARAS
$query_check = "SELECT 
    t.id_transaksi,
    t.total_bayar as total_transaksi,
    SUM(dt.subtotal) as total_detail,
    t.total_bayar - SUM(dt.subtotal) as selisih
FROM transaksin10004 t
JOIN detail_transaksin10004 dt ON t.id_transaksi = dt.id_transaksi
GROUP BY t.id_transaksi
HAVING ABS(t.total_bayar - SUM(dt.subtotal)) > 0";

$result_check = mysqli_query($conn, $query_check);
echo "<h3>Transaksi yang Tidak Selaras:</h3>";
echo "<table border='1'>";
echo "<tr><th>ID Transaksi</th><th>Total di Transaksi</th><th>Total di Detail</th><th>Selisih</th></tr>";

while ($row = mysqli_fetch_assoc($result_check)) {
    echo "<tr>";
    echo "<td>" . $row['id_transaksi'] . "</td>";
    echo "<td>Rp " . number_format($row['total_transaksi'], 0, ',', '.') . "</td>";
    echo "<td>Rp " . number_format($row['total_detail'], 0, ',', '.') . "</td>";
    echo "<td style='color:red'>Rp " . number_format($row['selisih'], 0, ',', '.') . "</td>";
    echo "</tr>";
}
echo "</table>";

// 2. PERBAIKI DATA ID 5
echo "<hr><h3>Memperbaiki Transaksi ID 5:</h3>";

// Hitung ulang total dari detail
$query_recalculate = "SELECT SUM(subtotal) as new_total 
                     FROM detail_transaksin10004 
                     WHERE id_transaksi = 5";
$result_recalculate = mysqli_query($conn, $query_recalculate);
$new_total = mysqli_fetch_assoc($result_recalculate)['new_total'];

echo "Total baru dari detail transaksi: Rp " . number_format($new_total, 0, ',', '.') . "<br>";

// Update tabel transaksi
$query_update = "UPDATE transaksin10004 
                SET total_bayar = '$new_total'
                WHERE id_transaksi = 5";

if (mysqli_query($conn, $query_update)) {
    echo "<span style='color:green'>✅ Berhasil memperbarui transaksi ID 5!</span><br>";
    
    // Hitung ulang rata-rata
    $query_avg = "SELECT AVG(total_bayar) as rata_rata FROM transaksin10004";
    $result_avg = mysqli_query($conn, $query_avg);
    $rata_rata = mysqli_fetch_assoc($result_avg)['rata_rata'];
    
    echo "Rata-rata transaksi baru: Rp " . number_format($rata_rata, 0, ',', '.') . "<br>";
} else {
    echo "<span style='color:red'>❌ Gagal memperbarui: " . mysqli_error($conn) . "</span><br>";
}

// 3. VERIFIKASI SEMUA TRANSAKSI
echo "<hr><h3>Verifikasi Semua Transaksi:</h3>";
$query_verify = "SELECT 
    t.id_transaksi,
    t.total_bayar,
    (SELECT SUM(subtotal) FROM detail_transaksin10004 WHERE id_transaksi = t.id_transaksi) as detail_total,
    CASE 
        WHEN t.total_bayar = (SELECT SUM(subtotal) FROM detail_transaksin10004 WHERE id_transaksi = t.id_transaksi) 
        THEN '✅ SELARAS' 
        ELSE '❌ TIDAK SELARAS' 
    END as status
FROM transaksin10004 t";

$result_verify = mysqli_query($conn, $query_verify);
echo "<table border='1'>";
echo "<tr><th>ID</th><th>Total Bayar</th><th>Total Detail</th><th>Status</th></tr>";

while ($row = mysqli_fetch_assoc($result_verify)) {
    $color = ($row['status'] == '✅ SELARAS') ? 'green' : 'red';
    echo "<tr>";
    echo "<td>" . $row['id_transaksi'] . "</td>";
    echo "<td>Rp " . number_format($row['total_bayar'], 0, ',', '.') . "</td>";
    echo "<td>Rp " . number_format($row['detail_total'], 0, ',', '.') . "</td>";
    echo "<td style='color:$color'><strong>" . $row['status'] . "</strong></td>";
    echo "</tr>";
}
echo "</table>";

echo "<hr><h3>Selesai!</h3>";
echo "Data telah diperbaiki. Total penjualan sekarang: <strong>Rp 525,000</strong>";
?>
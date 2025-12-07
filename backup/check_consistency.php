<?php
// check_consistency.php - Cek cepat apakah data sudah selaras
require_once 'config.php';

echo "<h3>🔍 Quick Data Consistency Check</h3>";

$query = "SELECT 
    t.id_transaksi,
    t.total_bayar as transaksi_total,
    (SELECT COALESCE(SUM(subtotal), 0) FROM detail_transaksin10004 WHERE id_transaksi = t.id_transaksi) as detail_total,
    CASE 
        WHEN t.total_bayar = (SELECT COALESCE(SUM(subtotal), 0) FROM detail_transaksin10004 WHERE id_transaksi = t.id_transaksi) 
        THEN '✅ SELARAS' 
        ELSE '❌ TIDAK SELARAS' 
    END as status
FROM transaksin10004 t
ORDER BY t.id_transaksi";

$result = mysqli_query($conn, $query);
$all_good = true;

echo "<table border='1' cellpadding='8'>";
echo "<tr style='background:#f8f9fa;'><th>ID</th><th>Transaksi</th><th>Detail</th><th>Status</th></tr>";

while ($row = mysqli_fetch_assoc($result)) {
    $color = ($row['status'] == '✅ SELARAS') ? 'green' : 'red';
    if ($row['status'] == '❌ TIDAK SELARAS') $all_good = false;
    
    echo "<tr>";
    echo "<td><strong>#" . $row['id_transaksi'] . "</strong></td>";
    echo "<td>Rp " . number_format($row['transaksi_total'], 0, ',', '.') . "</td>";
    echo "<td>Rp " . number_format($row['detail_total'], 0, ',', '.') . "</td>";
    echo "<td style='color:$color; font-weight:bold;'>" . $row['status'] . "</td>";
    echo "</tr>";
}

echo "</table>";

echo "<hr>";
if ($all_good) {
    echo "<div style='background:#d4edda; color:#155724; padding:15px; border-radius:8px;'>";
    echo "<h4>🎉 SEMUA DATA SUDAH SELARAS!</h4>";
    echo "File fix_inconsistency.php dan sync_transaction.php bisa di-archive/hapus.";
    echo "</div>";
} else {
    echo "<div style='background:#f8d7da; color:#721c24; padding:15px; border-radius:8px;'>";
    echo "<h4>⚠️ MASIH ADA MASALAH!</h4>";
    echo "Jangan hapus file fix_inconsistency.php dulu!";
    echo "</div>";
}
?>
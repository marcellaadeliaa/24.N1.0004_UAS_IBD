<?php
// function_sync.php
function syncTransactionTotal($conn, $transaction_id) {
    // Hitung total dari detail
    $query = "SELECT SUM(subtotal) as new_total 
              FROM detail_transaksin10004 
              WHERE id_transaksi = $transaction_id";
    $result = mysqli_query($conn, $query);
    $new_total = mysqli_fetch_assoc($result)['new_total'];
    
    // Update transaksi
    $update_query = "UPDATE transaksin10004 
                    SET total_bayar = '$new_total'
                    WHERE id_transaksi = $transaction_id";
    
    return mysqli_query($conn, $update_query);
}

// Gunakan fungsi ini setiap kali edit detail transaksi
// syncTransactionTotal($conn, 5);
?>
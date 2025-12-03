<?php
include 'config.php';

if (isset($_POST['submit'])) {
    $anggota_id = $_POST['anggota_id'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];
    
    // Ambil data buku yang dipilih
    $buku_data = [];
    if (isset($_POST['buku'])) {
        foreach ($_POST['buku'] as $buku_id => $data) {
            if (isset($data['pilih']) && $data['jumlah'] > 0) {
                $buku_data[] = [
                    'id' => $buku_id,
                    'jumlah' => $data['jumlah']
                ];
            }
        }
    }
    
    // Jika ada buku yang dipilih
    if (!empty($buku_data)) {
        // Insert peminjaman
        $sql = "INSERT INTO peminjaman (anggota_id, tanggal_pinjam, tanggal_kembali) 
                VALUES ('$anggota_id', '$tanggal_pinjam', '$tanggal_kembali')";
        mysqli_query($conn, $sql);
        $peminjaman_id = mysqli_insert_id($conn);
        
        // Insert detail peminjaman
        foreach ($buku_data as $buku) {
            $buku_id = $buku['id'];
            $jumlah = $buku['jumlah'];
            
            // Insert detail
            $sql = "INSERT INTO detail_peminjaman (peminjaman_id, buku_id, jumlah) 
                    VALUES ('$peminjaman_id', '$buku_id', '$jumlah')";      
            mysqli_query($conn, $sql);
            // Update stok
            $sql = "UPDATE buku SET stok = stok - $jumlah WHERE id = $buku_id";
            mysqli_query($conn, $sql);  
        }
        echo "Peminjaman berhasil! ID: $peminjaman_id<br>";
    } else {
        echo "Pilih minimal 1 buku!<br>";
    }
}
?>
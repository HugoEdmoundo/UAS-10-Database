<?php
include 'config.php';

// Proses peminjaman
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

<form method="POST">
    <h3>Peminjaman Buku</h3>
    
    <div>
        <label>Anggota:</label>
        <select name="anggota_id" required>
            <option value="">Pilih Anggota</option>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM anggota");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='{$row['id']}'>{$row['nama']}</option>";
            }
            ?>
        </select>
    </div>
    
    <div>
        <label>Tanggal Pinjam:</label>
        <input type="date" name="tanggal_pinjam" value="<?php echo date('Y-m-d'); ?>" required>
    </div>
    
    <div>
        <label>Tanggal Kembali:</label>
        <input type="date" name="tanggal_kembali" value="<?php echo date('Y-m-d', strtotime('+7 days')); ?>" required>
    </div>
    
    <h4>Pilih Buku:</h4>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0");
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<div>";
            echo "<input type='checkbox' name='buku[{$row['id']}][pilih]' value='1'> ";
            echo "{$row['judul']} (Stok: {$row['stok']}) ";
            echo "Jumlah: <input type='number' name='buku[{$row['id']}][jumlah]' min='1' max='{$row['stok']}' value='1' style='width: 50px;'>";
            echo "</div>";
        }
    } else {
        echo "Tidak ada buku yang tersedia";
    }
    ?>
    
    <br>
    <button type="submit" name="submit">Simpan Peminjaman</button>
</form>

<?php
$sql = "SELECT 
            d.peminjaman_id,
            b.judul,
            d.jumlah,
            a.nama as anggota_nama
        FROM detail_peminjaman d
        JOIN buku b ON d.buku_id = b.id
        JOIN peminjaman p ON d.peminjaman_id = p.id
        JOIN anggota a ON p.anggota_id = a.id
        ORDER BY d.peminjaman_id DESC";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='8' cellspacing='0'>
            <tr>
                <th>Peminjaman ID</th>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Jumlah</th>
            </tr>";
    
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['peminjaman_id']}</td>
                <td>{$row['anggota_nama']}</td>
                <td>{$row['judul']}</td>
                <td>{$row['jumlah']}</td>
              </tr>";
    }
    
    echo "</table>";
} else {
    echo "<p>Belum ada detail peminjaman</p>";
}
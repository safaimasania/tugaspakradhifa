<?php
include 'config.php';

$id = $_GET['id'];
$message = "";
$message_type = "";

// Ambil data yang akan diedit
$sql = "SELECT * FROM kue WHERE id = $id";
$result = mysqli_query($conn, $sql);
$kue = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    
    $sql_update = "UPDATE kue SET 
                    nama = '$nama',
                    harga = '$harga',
                    kategori = '$kategori',
                    deskripsi = '$deskripsi',
                    stok = '$stok'
                  WHERE id = $id";
    
    if (mysqli_query($conn, $sql_update)) {
        $message = "Data kue berhasil diperbarui!";
        $message_type = "success";
        
        // Update data yang ditampilkan
        $kue['nama'] = $nama;
        $kue['harga'] = $harga;
        $kue['kategori'] = $kategori;
        $kue['deskripsi'] = $deskripsi;
        $kue['stok'] = $stok;
    } else {
        $message = "Error: " . mysqli_error($conn);
        $message_type = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kue - Cake Delight</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🎂 Cake Delight</h1>
            <p>Edit Data Kue</p>
        </header>

        <div class="card">
            <h2 style="color: #d81b60; margin-bottom: 20px;">✏️ Edit Kue: <?php echo htmlspecialchars($kue['nama']); ?></h2>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="nama">Nama Kue:</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($kue['nama']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="harga">Harga (Rp):</label>
                    <input type="number" class="form-control" id="harga" name="harga" value="<?php echo $kue['harga']; ?>" required min="0">
                </div>
                
                <div class="form-group">
                    <label for="kategori">Kategori:</label>
                    <select class="form-control" id="kategori" name="kategori" required>
                        <option value="Kue Ulang Tahun" <?php echo $kue['kategori'] == 'Kue Ulang Tahun' ? 'selected' : ''; ?>>Kue Ulang Tahun</option>
                        <option value="Kue Tart" <?php echo $kue['kategori'] == 'Kue Tart' ? 'selected' : ''; ?>>Kue Tart</option>
                        <option value="Kue Kering" <?php echo $kue['kategori'] == 'Kue Kering' ? 'selected' : ''; ?>>Kue Kering</option>
                        <option value="Pastry" <?php echo $kue['kategori'] == 'Pastry' ? 'selected' : ''; ?>>Pastry</option>
                        <option value="Cupcake" <?php echo $kue['kategori'] == 'Cupcake' ? 'selected' : ''; ?>>Cupcake</option>
                        <option value="Kue Tradisional" <?php echo $kue['kategori'] == 'Kue Tradisional' ? 'selected' : ''; ?>>Kue Tradisional</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="stok">Stok (pcs):</label>
                    <input type="number" class="form-control" id="stok" name="stok" value="<?php echo $kue['stok']; ?>" required min="0">
                </div>
                
                <div class="form-group">
                    <label for="deskripsi">Deskripsi:</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required><?php echo htmlspecialchars($kue['deskripsi']); ?></textarea>
                </div>
                
                <div class="mt-3" style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-success">💾 Simpan Perubahan</button>
                    <a href="index.php" class="btn btn-warning">← Kembali ke Daftar</a>
                </div>
            </form>
        </div>
        
        <footer>
            <p>Dibuat dengan ❤️ untuk tugas PHP & MySQL - Toko Kue Cake Delight</p>
        </footer>
    </div>
</body>
</html>

<?php mysqli_close($conn); ?>
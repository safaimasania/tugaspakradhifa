<?php
include 'config.php';

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    
    $sql = "INSERT INTO kue (nama, harga, kategori, deskripsi, stok) 
            VALUES ('$nama', '$harga', '$kategori', '$deskripsi', '$stok')";
    
    if (mysqli_query($conn, $sql)) {
        $message = "Kue baru berhasil ditambahkan!";
        $message_type = "success";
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
    <title>Tambah Kue - Cake Delight</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🎂 Cake Delight</h1>
            <p>Tambahkan Kue Baru ke Katalog</p>
        </header>

        <div class="card">
            <h2 style="color: #d81b60; margin-bottom: 20px;">➕ Tambah Kue Baru</h2>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="nama">Nama Kue:</label>
                    <input type="text" class="form-control" id="nama" name="nama" required placeholder="Contoh: Black Forest">
                </div>
                
                <div class="form-group">
                    <label for="harga">Harga (Rp):</label>
                    <input type="number" class="form-control" id="harga" name="harga" required min="0" placeholder="Contoh: 120000">
                </div>
                
                <div class="form-group">
                    <label for="kategori">Kategori:</label>
                    <select class="form-control" id="kategori" name="kategori" required>
                        <option value="">Pilih Kategori</option>
                        <option value="Kue Ulang Tahun">Kue Ulang Tahun</option>
                        <option value="Kue Tart">Kue Tart</option>
                        <option value="Kue Kering">Kue Kering</option>
                        <option value="Pastry">Pastry</option>
                        <option value="Cupcake">Cupcake</option>
                        <option value="Kue Tradisional">Kue Tradisional</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="stok">Stok (pcs):</label>
                    <input type="number" class="form-control" id="stok" name="stok" required min="0" placeholder="Contoh: 15">
                </div>
                
                <div class="form-group">
                    <label for="deskripsi">Deskripsi:</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required placeholder="Deskripsi lengkap tentang kue..."></textarea>
                </div>
                
                <div class="mt-3" style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-success">💾 Simpan Kue</button>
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
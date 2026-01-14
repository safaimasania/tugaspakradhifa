<?php
include 'config.php';

// Handle delete action
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM kue WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        $message = "Data kue berhasil dihapus!";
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
    <title>Toko Kue Cake Delight</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🎂 Cake Delight</h1>
            <p>Manajemen Toko Kue - CRUD dengan PHP & MySQL</p>
        </header>

        <?php if (isset($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="color: #d81b60;">📋 Daftar Kue</h2>
                <a href="tambah.php" class="btn btn-primary">+ Tambah Kue Baru</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kue</th>
                        <th>Harga</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM kue ORDER BY tanggal_ditambahkan DESC";
                    $result = mysqli_query($conn, $sql);
                    
                    if (mysqli_num_rows($result) > 0) {
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['nama']); ?></strong></td>
                        <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td><span style="background: #f3e5f5; padding: 5px 10px; border-radius: 20px;"><?php echo $row['kategori']; ?></span></td>
                        <td>
                            <span style="background: <?php echo $row['stok'] > 10 ? '#c8e6c9' : '#ffecb3'; ?>; padding: 5px 10px; border-radius: 20px; font-weight: bold;">
                                <?php echo $row['stok']; ?> pcs
                            </span>
                        </td>
                        <td><?php echo substr($row['deskripsi'], 0, 50) . '...'; ?></td>
                        <td class="actions">
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">✏️ Edit</a>
                            <a href="index.php?hapus=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?')">🗑️ Hapus</a>
                        </td>
                    </tr>
                    <?php
                        }
                    } else {
                    ?>
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data kue. Silakan tambah data baru.</td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            
            <div style="margin-top: 20px; padding: 15px; background: #f3e5f5; border-radius: 10px;">
                <h3 style="color: #7b1fa2;">📊 Total Kue: <?php echo mysqli_num_rows($result); ?> jenis</h3>
            </div>
        </div>
        
        <footer>
            <p>Dibuat dengan ❤️ untuk tugas PHP & MySQL - Toko Kue Cake Delight</p>
            <p>© 2023 - Sistem CRUD Sederhana</p>
        </footer>
    </div>
</body>
</html>

<?php mysqli_close($conn); ?>
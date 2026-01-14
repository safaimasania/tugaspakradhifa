<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Hapus data
    $sql = "DELETE FROM kue WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?message=Data berhasil dihapus&type=success");
    } else {
        header("Location: index.php?message=Error: " . urlencode(mysqli_error($conn)) . "&type=danger");
    }
} else {
    header("Location: index.php");
}
?>
<?php
include '../config/koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'")
);

if (isset($_POST['update'])) {
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    mysqli_query($conn, "UPDATE produk SET 
        nama='$nama',
        harga='$harga',
        stok='$stok'
        WHERE id='$id'
    ");

    header("Location: produk.php");
}
?>

<h2>Edit Produk</h2>

<form method="post">
    <input type="text" name="nama" value="<?= $data['nama']; ?>" required>
    <input type="number" name="harga" value="<?= $data['harga']; ?>" required>
    <input type="number" name="stok" value="<?= $data['stok']; ?>" required>
    <button type="submit" name="update">Update</button>
</form>

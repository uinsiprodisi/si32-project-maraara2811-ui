<?php
include '../includes/header.php';
include '../config/koneksi.php';

if(isset($_POST['simpan'])){
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    mysqli_query($conn,
        "INSERT INTO produk (nama, harga, stok)
         VALUES ('$nama','$harga','$stok')"
    );

    header("Location: produk.php");
    exit;
}
?>

<h3>Tambah Produk</h3>

<form method="post">
    <input type="text" name="nama" placeholder="Nama Produk" required>
    <input type="number" name="harga" placeholder="Harga" required>
    <input type="number" name="stok" placeholder="Stok" required>

    <button type="submit" name="simpan">Simpan</button>
    <a href="produk.php" class="button">Kembali</a>
</form>

<?php
include '../includes/footer.php';
?>

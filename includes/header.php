<<<<<<< HEAD
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Shopedia</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h2>Shopedia</h2>
    <nav>
        <a href="home.php">Home</a>
        <a href="produk.php">Produk</a>

        <?php if(isset($_SESSION['login'])){ ?>
            <a href="../auth/logout.php">Logout</a>
        <?php } ?>
    </nav>
</header>

<main>
=======
<body>
    <header>
        <h1>Praktikum CSS Gabungan</h1>
    </header>

    <nav>
        <ul>
            <li><a href="halaman1.html">Halaman 1</a></li>
            <li><a href="halaman2.html">Halaman 2</a></li>
            <li><a href="halaman3.html">Halaman 3</a></li>
            <li><a href="halaman4.html">Halaman 4</a></li>
        </ul>
    </nav>
>>>>>>> bdf53f7e5d3195c378ab5b922cd392f69c053476

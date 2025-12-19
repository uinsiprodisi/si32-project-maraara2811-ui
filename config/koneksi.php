<?php

$servername = "localhost";
<<<<<<< HEAD
$database = "uinsi_nim";
=======
$database = "uinsi_2441919019";
>>>>>>> bdf53f7e5d3195c378ab5b922cd392f69c053476
$username = "root";
$password = "";

// Create connection

<<<<<<< HEAD
$conn = mysqli_connect("localhost","root","","shopedia");

if(!$conn){ die("Koneksi gagal"); }
=======
$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection

if (!$conn) {

    die("Connection failed: " . mysqli_connect_error());

}

>>>>>>> bdf53f7e5d3195c378ab5b922cd392f69c053476
?>
<?php
$conn = mysqli_connect("localhost","root","","tugas1");

if(!$conn){
    die("Koneksi gagal");
}

session_start();
?>
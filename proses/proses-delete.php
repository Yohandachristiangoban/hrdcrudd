<?php

// Memasukkan file class-karyawan.php untuk mengakses class Karyawan
include_once '../config/class-karyawan.php';
// Membuat objek dari class Karyawan
$karyawan = new Karyawan();
// Mengambil id karyawan dari parameter GET
$id = $_GET['id'];
// Memanggil method deleteKaryawan untuk menghapus data karyawan berdasarkan id
$delete = $karyawan->deleteKaryawan($id);
// Mengecek apakah proses delete berhasil atau tidak - true/false
if($delete){
    // Jika berhasil, redirect ke halaman data-list.php dengan status deletesuccess
    header("Location: ../data-list.php?status=deletesuccess");
} else {
    // Jika gagal, redirect ke halaman data-list.php dengan status deletefailed
    header("Location: ../data-list.php?status=deletefailed");
}

?>
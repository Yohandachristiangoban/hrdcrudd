<?php

// Memasukkan file class-karyawan.php untuk mengakses class Karyawan
include '../config/class-karyawan.php';
// Membuat objek dari class Karyawan
$karyawan = new Karyawan();
// Mengambil data karyawan dari form input menggunakan metode POST dan menyimpannya dalam array
$dataKaryawan = [
    'nim' => $_POST['nim'],
    'nama' => $_POST['nama'],
    'departemen' => $_POST['departemen'],
    'alamat' => $_POST['alamat'],
    'id_kota' => $_POST['id_kota'],
    'email' => $_POST['email'],
    'no_telp' => $_POST['no_telp'],
    'status' => $_POST['status']
];
// Memanggil method inputKaryawan untuk memasukkan data karyawan dengan parameter array $dataKaryawan
$input = $karyawan->inputKaryawan($dataKaryawan);
// Mengecek apakah proses input berhasil atau tidak - true/false
if($input){
    // Jika berhasil, redirect ke halaman data-list.php dengan status inputsuccess
    header("Location: ../data-list.php?status=inputsuccess");
} else {
    // Jika gagal, redirect ke halaman data-input.php dengan status failed
    header("Location: ../data-input.php?status=failed");
}

?>
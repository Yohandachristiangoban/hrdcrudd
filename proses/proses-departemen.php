<?php

// Memasukkan file class-master.php untuk mengakses class MasterData
include '../config/class-master.php';
// Membuat objek dari class MasterData
$master = new MasterData();
// Mengecek aksi yang dilakukan berdasarkan parameter GET 'aksi'
if($_GET['aksi'] == 'inputdepartemen'){
    // Mengambil data departemen dari form input menggunakan metode POST dan menyimpannya dalam array
    $dataDepartemen = [
        'kode' => $_POST['kode'],
        'nama' => $_POST['nama']
    ];
    // Memanggil method inputDepartemen untuk memasukkan data departemen dengan parameter array $dataDepartemen
    $input = $master->inputDepartemen($dataDepartemen);
    if($input){
        // Jika berhasil, redirect ke halaman master-departemen-list.php dengan status inputsuccess
        header("Location: ../master-departemen-list.php?status=inputsuccess");
    } else {
        // Jika gagal, redirect ke halaman master-departemen-input.php dengan status failed
        header("Location: ../master-departemen-input.php?status=failed");
    }
} elseif($_GET['aksi'] == 'updatedepartemen'){
    // Mengambil data departemen dari form edit menggunakan metode POST dan menyimpannya dalam array
    $dataDepartemen = [
        'id' => $_POST['id'],
        'kode' => $_POST['kode'],
        'nama' => $_POST['nama']
    ];
    // Memanggil method updateDepartemen untuk mengupdate data departemen dengan parameter array $dataDepartemen
    $update = $master->updateDepartemen($dataDepartemen);
    if($update){
        // Jika berhasil, redirect ke halaman master-departemen-list.php dengan status editsuccess
        header("Location: ../master-departemen-list.php?status=editsuccess");
    } else {
        // Jika gagal, redirect ke halaman master-departemen-edit.php dengan status failed dan membawa id departemen
        header("Location: ../master-departemen-edit.php?id=".$dataDepartemen['id']."&status=failed");
    }
} elseif($_GET['aksi'] == 'deletedepartemen'){
    // Mengambil id departemen dari parameter GET
    $id = $_GET['id'];
    // Memanggil method deleteDepartemen untuk menghapus data departemen berdasarkan id
    $delete = $master->deleteDepartemen($id);
    if($delete){
        // Jika berhasil, redirect ke halaman master-departemen-list.php dengan status deletesuccess
        header("Location: ../master-departemen-list.php?status=deletesuccess");
    } else {
        // Jika gagal, redirect ke halaman master-departemen-list.php dengan status deletefailed
        header("Location: ../master-departemen-list.php?status=deletefailed");
    }
}

?>
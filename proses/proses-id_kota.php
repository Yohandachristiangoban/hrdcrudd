<?php

// Memasukkan file class-master.php untuk mengakses class MasterData
include '../config/class-master.php';
// Membuat objek dari class MasterData
$master = new MasterData();
// Mengecek aksi yang dilakukan berdasarkan parameter GET 'aksi'
if($_GET['aksi'] == 'inputid_kota'){
    // Mengambil data id_kota dari form input menggunakan metode POST dan menyimpannya dalam array
    $dataKota = [
        'nama' => $_POST['nama']
    ];
    // Memanggil method inputKota untuk memasukkan data id_kota dengan parameter array $dataKota
    $input = $master->inputKota($dataKota);
    if($input){
        header("Location: ../master-id_kota-list.php?status=inputsuccess");
    } else {
        header("Location: ../master-id_kota-input.php?status=failed");
    }
} elseif($_GET['aksi'] == 'updateid_kota'){
    // Mengambil data id_kota dari form edit menggunakan metode POST dan menyimpannya dalam array
    $dataKota = [
        'id' => $_POST['id'],
        'nama' => $_POST['nama']
    ];
    // Memanggil method updateKota untuk mengupdate data id_kota dengan parameter array $dataKota
    $update = $master->updateKota($dataKota);
    if($update){
        header("Location: ../master-id_kota-list.php?status=editsuccess");
    } else {
        header("Location: ../master-id_kota-edit.php?id=".$dataKota['id']."&status=failed");
    }
} elseif($_GET['aksi'] == 'deleteid_kota'){
    // Mengambil id id_kota dari parameter GET
    $id = $_GET['id'];
    // Memanggil method deleteKota untuk menghapus data id_kota berdasarkan id
    $delete = $master->deleteKota($id);
    if($delete){
        header("Location: ../master-id_kota-list.php?status=deletesuccess");
    } else {
        header("Location: ../master-id_kota-list.php?status=deletefailed");
    }
}

?>
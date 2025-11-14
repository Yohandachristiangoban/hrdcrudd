<?php 

include_once 'config/class-master.php';
include_once 'config/class-karyawan.php';
$master = new MasterData();
$karyawan = new Karyawan();
// Mengambil daftar program studi, id_kota, dan status karyawan
$departemenList = $master->getDepartemen();
// Mengambil daftar id_kota
$id_kotaList = $master->getKota();
// Mengambil daftar status karyawan
$statusList = $master->getStatus();
// Mengambil data karyawan yang akan diedit berdasarkan id dari parameter GET
$dataKaryawan = $karyawan->getUpdateKaryawan($_GET['id']);
if(isset($_GET['status'])){
    if($_GET['status'] == 'failed'){
        echo "<script>alert('Gagal mengubah data karyawan. Silakan coba lagi.');</script>";
    }
}
?>
<!doctype html>
<html lang="en">
	<head>
		<?php include 'template/header.php'; ?>
	</head>

	<body class="layout-fixed fixed-header fixed-footer sidebar-expand-lg sidebar-open bg-body-tertiary">

		<div class="app-wrapper">

			<?php include 'template/navbar.php'; ?>

			<?php include 'template/sidebar.php'; ?>

			<main class="app-main">

				<div class="app-content-header">
					<div class="container-fluid">
						<div class="row">
							<div class="col-sm-6">
								<h3 class="mb-0">Edit Karyawan</h3>
							</div>
							<div class="col-sm-6">
								<ol class="breadcrumb float-sm-end">
									<li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
									<li class="breadcrumb-item active" aria-current="page">Edit Data</li>
								</ol>
							</div>
						</div>
					</div>
				</div>

				<div class="app-content">
					<div class="container-fluid">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<h3 class="card-title">Formulir Karyawan</h3>
										<div class="card-tools">
											<button type="button" class="btn btn-tool" data-lte-toggle="card-collapse" title="Collapse">
												<i data-lte-icon="expand" class="bi bi-plus-lg"></i>
												<i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
											</button>
											<button type="button" class="btn btn-tool" data-lte-toggle="card-remove" title="Remove">
												<i class="bi bi-x-lg"></i>
											</button>
										</div>
									</div>
                                    <form action="proses/proses-edit.php" method="POST">
									    <div class="card-body">
                                            <input type="hidden" name="id" value="<?php echo $dataKaryawan['id']; ?>">
                                            <div class="mb-3">
                                                <label for="nim" class="form-label">Nomor Induk Karyawan (NIM)</label>
                                                <input type="number" class="form-control" id="nim" name="nim" placeholder="Masukkan NIM Karyawan" value="<?php echo $dataKaryawan['nim']; ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="nama" class="form-label">Nama Lengkap</label>
                                                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan Nama Lengkap Karyawan" value="<?php echo $dataKaryawan['nama']; ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="departemen" class="form-label">Program Studi</label>
                                                <select class="form-select" id="departemen" name="departemen" required>
                                                    <option value="" selected disabled>Pilih Program Studi</option>
                                                    <?php 
                                                    // Iterasi daftar program studi dan menandai yang sesuai dengan data karyawan yang dipilih
                                                    foreach ($departemenList as $departemen){
                                                        // Menginisialisasi variabel kosong untuk menandai opsi yang dipilih
                                                        $selectedDepartemen = "";
                                                        // Mengecek apakah program studi saat ini sesuai dengan data karyawan
                                                        if($dataKaryawan['departemen'] == $departemen['id']){
                                                            // Jika sesuai, tandai sebagai opsi yang dipilih
                                                            $selectedDepartemen = "selected";
                                                        }
                                                        // Menampilkan opsi program studi dengan penanda yang sesuai
                                                        echo '<option value="'.$departemen['id'].'" '.$selectedDepartemen.'>'.$departemen['nama'].'</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="alamat" class="form-label">Alamat</label>
                                                <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Masukkan Alamat Lengkap Sesuai KTP" required><?php echo $dataKaryawan['alamat']; ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label for="id_kota" class="form-label">Kota</label>
                                                <select class="form-select" id="id_kota" name="id_kota" required>
                                                    <option value="" selected disabled>Pilih Kota</option>
                                                    <?php
                                                    // Iterasi daftar id_kota dan menandai yang sesuai dengan data karyawan yang dipilih
                                                    foreach ($id_kotaList as $id_kota){
                                                        // Menginisialisasi variabel kosong untuk menandai opsi yang dipilih
                                                        $selectedKota = "";
                                                        // Mengecek apakah id_kota saat ini sesuai dengan data karyawan
                                                        if($dataKaryawan['id_kota'] == $id_kota['id']){
                                                            // Jika sesuai, tandai sebagai opsi yang dipilih
                                                            $selectedKota = "selected";
                                                        }
                                                        // Menampilkan opsi id_kota dengan penanda yang sesuai
                                                        echo '<option value="'.$id_kota['id'].'" '.$selectedKota.'>'.$id_kota['nama'].'</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="email" class="form-label">Email</label>
                                                <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan Email Valid dan Benar" value="<?php echo $dataKaryawan['email']; ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="no_telp" class="form-label">Nomor Telepon</label>
                                                <input type="tel" class="form-control" id="no_telp" name="no_telp" placeholder="Masukkan Nomor Telpon/HP" value="<?php echo $dataKaryawan['no_telp']; ?>" pattern="[0-9+\-\s()]{6,20}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="status" class="form-label">Status</label>
                                                <select class="form-select" id="status" name="status" required>
                                                    <option value="" selected disabled>Pilih Status</option>
                                                    <?php 
                                                    // Iterasi daftar status karyawan dan menandai yang sesuai dengan data karyawan yang dipilih
                                                    foreach ($statusList as $status){
                                                        // Menginisialisasi variabel kosong untuk menandai opsi yang dipilih
                                                        $selectedStatus = "";
                                                        // Mengecek apakah status saat ini sesuai dengan data karyawan
                                                        if($dataKaryawan['status'] == $status['id']){
                                                            // Jika sesuai, tandai sebagai opsi yang dipilih
                                                            $selectedStatus = "selected";
                                                        }
                                                        // Menampilkan opsi status dengan penanda yang sesuai
                                                        echo '<option value="'.$status['id'].'" '.$selectedStatus.'>'.$status['nama'].'</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
									    <div class="card-footer">
                                            <button type="button" class="btn btn-danger me-2 float-start" onclick="window.location.href='data-list.php'">Batal</button>
                                            <button type="submit" class="btn btn-warning float-end">Update Data</button>
                                        </div>
                                    </form>
								</div>
							</div>
						</div>
					</div>
				</div>

			</main>

			<?php include 'template/footer.php'; ?>

		</div>
		
		<?php include 'template/script.php'; ?>

	</body>
</html>
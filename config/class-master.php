<?php

// Memasukkan file konfigurasi database
include_once 'db-config.php';

class MasterData extends Database {

    // Method untuk mendapatkan daftar program studi
    public function getDepartemen(){
        $query = "SELECT * FROM tb_departemen";
        $result = $this->conn->query($query);
        $departemen = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $departemen[] = [
                    'id' => $row['kode_departemen'],
                    'nama' => $row['nama_departemen']
                ];
            }
        }
        return $departemen;
    }

    // Method untuk mendapatkan daftar id_kota
    public function getKota(){
        $query = "SELECT * FROM tb_kota";
        $result = $this->conn->query($query);
        $id_kota = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $id_kota[] = [
                    'id' => $row['id_kota'],
                    'nama' => $row['nama_kota']
                ];
            }
        }
        return $id_kota;
    }

    // Method untuk mendapatkan daftar status karyawan menggunakan array statis
    public function getStatus(){
        return [
            ['id' => 1, 'nama' => 'Aktif'],
            ['id' => 2, 'nama' => 'Tidak Aktif'],
            ['id' => 3, 'nama' => 'Cuti'],
            ['id' => 4, 'nama' => 'Lulus']
        ];
    }

    // Method untuk input data program studi
    public function inputDepartemen($data){
        $kodeDepartemen = $data['kode'];
        $namaDepartemen = $data['nama'];
        $query = "INSERT INTO tb_departemen (kode_departemen, nama_departemen) VALUES (?, ?)";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("ss", $kodeDepartemen, $namaDepartemen);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Method untuk mendapatkan data program studi berdasarkan kode
    public function getUpdateDepartemen($id){
        $query = "SELECT * FROM tb_departemen WHERE kode_departemen = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $departemen = null;
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            $departemen = [
                'id' => $row['kode_departemen'],
                'nama' => $row['nama_departemen']
            ];
        }
        $stmt->close();
        return $departemen;
    }

    // Method untuk mengedit data program studi
    public function updateDepartemen($data){
        $kodeDepartemen = $data['kode'];
        $namaDepartemen = $data['nama'];
        $query = "UPDATE tb_departemen SET nama_departemen = ? WHERE kode_departemen = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("ss", $namaDepartemen, $kodeDepartemen);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Method untuk menghapus data program studi
    public function deleteDepartemen($id){
        $query = "DELETE FROM tb_departemen WHERE kode_departemen = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("s", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Method untuk input data id_kota
    public function inputKota($data){
        $namaKota = $data['nama'];
        $query = "INSERT INTO tb_kota (nama_kota) VALUES (?)";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("s", $namaKota);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Method untuk mendapatkan data id_kota berdasarkan id
    public function getUpdateKota($id){
        $query = "SELECT * FROM tb_kota WHERE id_kota = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $id_kota = null;
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            $id_kota = [
                'id' => $row['id_kota'],
                'nama' => $row['nama_kota']
            ];
        }
        $stmt->close();
        return $id_kota;
    }

    // Method untuk mengedit data id_kota
    public function updateKota($data){
        $idKota = $data['id'];
        $namaKota = $data['nama'];
        $query = "UPDATE tb_kota SET nama_kota = ? WHERE id_kota = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("si", $namaKota, $idKota);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Method untuk menghapus data id_kota
    public function deleteKota($id){
        $query = "DELETE FROM tb_kota WHERE id_kota = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

}

?>
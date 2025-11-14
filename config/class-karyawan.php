<?php

// Memasukkan file konfigurasi database
include_once 'db-config.php';

class Karyawan extends Database {

    // Method untuk input data karyawan
    public function inputKaryawan($data){
        $nik        = $data['nim'];
        $nama       = $data['nama'];
        $departemen = $data['departemen'];
        $alamat     = $data['alamat'];
        $id_kota    = $data['id_kota'];
        $email      = $data['email'];
        $no_telp    = $data['no_telp'];
        $status     = $data['status'];

        $query = "INSERT INTO tb_karyawan (nik, nama_karyawan, kode_departemen, alamat, id_kota, email, no_telp, status_kerja) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        if(!$stmt) return false;

        $stmt->bind_param("ssssssss", $nik, $nama, $departemen, $alamat, $id_kota, $email, $no_telp, $status);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Method untuk mengambil semua data karyawan
    public function getAllKaryawan(){
        $query = "SELECT k.id_karyawan, k.nik, k.nama_karyawan,
                         d.nama_departemen,
                         t.nama_kota,
                         k.alamat, k.email, k.no_telp, k.status_kerja
                  FROM tb_karyawan k
                  JOIN tb_departemen d ON k.kode_departemen = d.kode_departemen
                  JOIN tb_kota t ON k.id_kota = t.id_kota";

        $result = $this->conn->query($query);
        $karyawan = [];
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()) {
                $karyawan[] = [
                    'id' => $row['id_karyawan'],
                    'nim' => $row['nik'],
                    'nama' => $row['nama_karyawan'],
                    'departemen' => $row['nama_departemen'],
                    'id_kota' => $row['nama_kota'],
                    'alamat' => $row['alamat'],
                    'email' => $row['email'],
                    'no_telp' => $row['no_telp'],
                    'status' => $row['status_kerja']
                ];
            }
        }
        return $karyawan;
    }

    // Method untuk mengambil data karyawan berdasarkan ID
    public function getUpdateKaryawan($id){
        $query = "SELECT * FROM tb_karyawan WHERE id_karyawan = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt) return false;

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = false;
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            $data = [
                'id' => $row['id_karyawan'],
                'nim' => $row['nik'],
                'nama' => $row['nama_karyawan'],
                'departemen' => $row['kode_departemen'],
                'alamat' => $row['alamat'],
                'id_kota' => $row['id_kota'],
                'email' => $row['email'],
                'no_telp' => $row['no_telp'],
                'status' => $row['status_kerja']
            ];
        }
        $stmt->close();
        return $data;
    }

    // Method untuk mengedit data karyawan
    public function editKaryawan($data){
        $id         = $data['id'];
        $nik        = $data['nim'];
        $nama       = $data['nama'];
        $departemen = $data['departemen'];
        $alamat     = $data['alamat'];
        $id_kota    = $data['id_kota'];
        $email      = $data['email'];
        $no_telp    = $data['no_telp'];
        $status     = $data['status'];

        $query = "UPDATE tb_karyawan 
                  SET nik = ?, nama_karyawan = ?, kode_departemen = ?, alamat = ?, id_kota = ?, email = ?, no_telp = ?, status_kerja = ?
                  WHERE id_karyawan = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt) return false;

        $stmt->bind_param("ssssssssi", $nik, $nama, $departemen, $alamat, $id_kota, $email, $no_telp, $status, $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Method untuk menghapus data karyawan
    public function deleteKaryawan($id){
        $query = "DELETE FROM tb_karyawan WHERE id_karyawan = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt) return false;

        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Method untuk mencari data karyawan berdasarkan kata kunci
    public function searchKaryawan($kataKunci){
        $likeQuery = "%".$kataKunci."%";

        $query = "SELECT k.id_karyawan, k.nik, k.nama_karyawan, 
                         d.nama_departemen, 
                         t.nama_kota, 
                         k.alamat, k.email, k.no_telp, k.status_kerja
                  FROM tb_karyawan k
                  JOIN tb_departemen d ON k.kode_departemen = d.kode_departemen
                  JOIN tb_kota t ON k.id_kota = t.id_kota
                  WHERE k.nik LIKE ? OR k.nama_karyawan LIKE ?";

        $stmt = $this->conn->prepare($query);
        if(!$stmt) return [];

        $stmt->bind_param("ss", $likeQuery, $likeQuery);
        $stmt->execute();
        $result = $stmt->get_result();

        $karyawan = [];
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()) {
                $karyawan[] = [
                    'id' => $row['id_karyawan'],
                    'nim' => $row['nik'],
                    'nama' => $row['nama_karyawan'],
                    'departemen' => $row['nama_departemen'],
                    'id_kota' => $row['nama_kota'],
                    'alamat' => $row['alamat'],
                    'email' => $row['email'],
                    'no_telp' => $row['no_telp'],
                    'status' => $row['status_kerja']
                ];
            }
        }
        $stmt->close();
        return $karyawan;
    }
}

?>

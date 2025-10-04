<?php
namespace App\Models;
use CodeIgniter\Model;

class PenggajianModel extends Model {
    protected $table      = 'penggajian';
    protected $primaryKey = ''; // kosong karena composite key
    protected $allowedFields = ['id_anggota', 'id_komponen_gaji'];
    public $useAutoIncrement = false; // penting! jangan auto increment

    // Ambil semua data penggajian
    public function getAll() {
        return $this->db->table('penggajian')
            ->join('anggota', 'anggota.id_anggota = penggajian.id_anggota')
            ->join('komponen_gaji', 'komponen_gaji.id_komponen_gaji = penggajian.id_komponen_gaji')
            ->select('penggajian.id_anggota, penggajian.id_komponen_gaji, anggota.nama_depan, anggota.nama_belakang, anggota.jabatan, komponen_gaji.nama_komponen, komponen_gaji.nominal')
            ->get()->getResultArray();
    }

    // Ambil detail
    public function getKomponenByAnggota($id_anggota) {
        return $this->db->table('penggajian')
            ->join('komponen_gaji', 'komponen_gaji.id_komponen_gaji = penggajian.id_komponen_gaji')
            ->where('penggajian.id_anggota', $id_anggota)
            ->get()->getResultArray();
    }

    // Tambah data
    public function add($data) {
        return $this->insert($data);
    }

    // Update data (butuh gabungan PK)
    public function edit($id_anggota, $id_komponen_gaji, $data) {
        return $this->where('id_anggota', $id_anggota)
                    ->where('id_komponen_gaji', $id_komponen_gaji)
                    ->set($data)
                    ->update();
    }

    // Hapus data (butuh gabungan PK)
    public function remove($id_anggota, $id_komponen_gaji) {
        return $this->where('id_anggota', $id_anggota)
                    ->where('id_komponen_gaji', $id_komponen_gaji)
                    ->delete();
    }

    
}

<?php
namespace App\Controllers;
use App\Models\AnggotaModel;

class Dashboard extends BaseController {
    public function index() {
        if(!session()->get('user')) return redirect()->to('/login');
        $anggota = new AnggotaModel();
        $data['anggota'] = $anggota->findAll();
        return view('dashboard',$data);
    }

    public function public() {
        $anggota = new AnggotaModel();
        $data['anggota'] = $anggota->findAll();
        return view('transparansi',$data);
    }

    public function detail($id)
    {
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT a.id_anggota, a.nama_depan, a.nama_belakang, a.jabatan,
                k.nama_komponen, k.kategori, k.nominal, k.satuan
            FROM penggajian p
            JOIN anggota a ON p.id_anggota = a.id_anggota
            JOIN komponen_gaji k ON p.id_komponen_gaji = k.id_komponen_gaji
            WHERE a.id_anggota = ?
        ", [$id]);

        $data['detail'] = $query->getResultArray();
        return view('transparansi_detail', $data);
    }

}

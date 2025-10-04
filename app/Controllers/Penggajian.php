<?php
namespace App\Controllers;
use App\Models\PenggajianModel;
use App\Models\AnggotaModel;

class Penggajian extends BaseController {
    public function detail($id) {
        $model = new PenggajianModel();
        $komponen = $model->getKomponenByAnggota($id);

        if (!$komponen) {
            return redirect()->to('/dashboard')->with('error', 'Data komponen gaji tidak ditemukan.');
        }

        $total = 0;
        $anggota = (new AnggotaModel())->find($id);
        $jumlah_anak = isset($anggota['jumlah_anak']) ? $anggota['jumlah_anak'] : 0;

        foreach($komponen as $k){
            $total += $k['nominal'];
            if($k['nama_komponen'] == 'Tunjangan Anak'){
                $anak = min(2, $jumlah_anak);
                $total += ($anak - 1) * $k['nominal'];
            }
        }

        $data = [
            'komponen' => $komponen,
            'total' => $total,
            'anggota' => $anggota
        ];

        return view('penggajian/detail', $data);
    }

    public function index() {
    $model = new \App\Models\PenggajianModel();
    $data['penggajian'] = $model->getAll();
    return view('penggajian/index', $data);
}

public function create() {
    $data['anggota'] = (new \App\Models\AnggotaModel())->findAll();
    $data['komponen'] = (new \App\Models\KomponenGajiModel())->findAll();
    return view('penggajian/create', $data);
}

public function store()
{
    $db = \Config\Database::connect();

    $data = [
        'id_anggota'        => $this->request->getPost('id_anggota'),
        'id_komponen_gaji'  => $this->request->getPost('id_komponen_gaji')
    ];

    // pakai query builder langsung
    $db->table('penggajian')->insert($data);

    return redirect()->to(base_url('penggajian'))->with('message', 'Data penggajian berhasil ditambahkan');
}


public function delete($id_anggota, $id_komponen_gaji) {
    $model = new \App\Models\PenggajianModel();
    $model->remove($id_anggota, $id_komponen_gaji);
    return redirect()->to('/penggajian');
}


}

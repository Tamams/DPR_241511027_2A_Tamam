<?php
namespace App\Controllers;
use App\Models\AnggotaModel;

class Anggota extends BaseController {
    protected $model;

    public function __construct() {
        $this->model = new AnggotaModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('q'); // ambil parameter ?q=
        $builder = $this->model;

        if ($keyword) {
            $builder = $builder
                ->groupStart()
                ->like('id_anggota', $keyword)
                ->orLike('nama_depan', $keyword)
                ->orLike('nama_belakang', $keyword)
                ->orLike('jabatan', $keyword)
                ->groupEnd();
        }

        $data['anggota'] = $builder->findAll();
        $data['keyword'] = $keyword;

        return view('anggota/index', $data);
    }


    public function add() {
        return view('anggota/form');
    }

    public function save() {
        $data = $this->request->getPost();
        $this->model->insert($data);
        return redirect()->to('/anggota')->with('success', 'Data anggota berhasil ditambah.');
    }

    public function edit($id) {
        $data['a'] = $this->model->find($id);
        return view('anggota/form', $data);
    }

    public function update($id)
    {
        $data = $this->request->getPost();
        if (empty($data)) {
            return redirect()->back()->with('error', 'Tidak ada data yang dikirim untuk update.');
        }

        $this->model->update($id, $data);
        return redirect()->to('/anggota')->with('success', 'Data anggota berhasil diubah.');
    }

    public function delete($id = null)
{
    if ($id === null) {
        return redirect()->to('/anggota')->with('error', 'ID tidak ditemukan.');
    }

    if ($this->model->find($id)) {
        $this->model->delete($id);
        return redirect()->to('/anggota')->with('success', 'Data anggota berhasil dihapus.');
    } else {
        return redirect()->to('/anggota')->with('error', 'Data anggota tidak ditemukan.');
    }
}

}

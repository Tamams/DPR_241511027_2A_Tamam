<?php

namespace App\Controllers;

use App\Models\KomponenGajiModel;

class KomponenGaji extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new KomponenGajiModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('q');
        $builder = $this->model;

        if ($keyword) {
            $builder = $builder
                ->groupStart()
                ->like('id_komponen_gaji', $keyword)
                ->orLike('nama_komponen', $keyword)
                ->orLike('kategori', $keyword)
                ->orLike('jabatan', $keyword)
                ->groupEnd();
        }

        $data['komponen'] = $builder->findAll();
        $data['keyword'] = $keyword;
        return view('komponen/index', $data);
    }

    public function add()
    {
        return view('komponen/form');
    }

    public function save()
    {
        $this->model->insert($this->request->getPost());
        return redirect()->to('/komponen')->with('success', 'Komponen Gaji berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data['k'] = $this->model->find($id);
        return view('komponen/form', $data);
    }

    public function update($id)
    {
        $data = $this->request->getPost();
        if (empty($data)) {
            return redirect()->back()->with('error', 'Tidak ada data yang dikirim.');
        }
        $this->model->update($id, $data);
        return redirect()->to('/komponen')->with('success', 'Komponen Gaji berhasil diubah.');
    }

    public function delete($id)
    {
        if ($id === null) {
            return redirect()->to('/komponen')->with('error', 'ID tidak ditemukan.');
        }

        if ($this->model->find($id)) {
            $this->model->delete($id);
            return redirect()->to('/komponen')->with('success', 'Komponen Gaji berhasil dihapus.');
        } else {
            return redirect()->to('/komponen')->with('error', 'Data tidak ditemukan.');
        }
    }
}

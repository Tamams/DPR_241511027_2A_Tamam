<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h3>Data Komponen Gaji</h3>

<form method="get" class="d-flex mb-3" style="gap:10px;">
  <input type="text" name="q" class="form-control" placeholder="Cari ID, nama, kategori, atau jabatan..."
         value="<?= esc($keyword ?? '') ?>">
  <button class="btn btn-outline-primary" type="submit">Cari</button>
  <a href="<?= site_url('komponen') ?>" class="btn btn-outline-secondary">Reset</a>
  <a href="<?= site_url('komponen/add') ?>" class="btn btn-success">Tambah</a>
  <a href="<?= site_url('logout') ?>" class="btn btn-danger">Logout</a>
</form>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php elseif (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<table class="table table-bordered">
  <thead class="table-light">
    <tr>
      <th>ID</th>
      <th>Nama Komponen</th>
      <th>Kategori</th>
      <th>Jabatan</th>
      <th>Nominal</th>
      <th>Satuan</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($komponen as $k): ?>
    <tr>
      <td><?= $k['id_komponen_gaji'] ?></td>
      <td><?= $k['nama_komponen'] ?></td>
      <td><?= $k['kategori'] ?></td>
      <td><?= $k['jabatan'] ?></td>
      <td><?= number_format($k['nominal'], 0, ',', '.') ?></td>
      <td><?= $k['satuan'] ?></td>
      <td>
        <a href="<?= site_url('komponen/edit/'.$k['id_komponen_gaji']) ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="<?= site_url('komponen/delete/'.$k['id_komponen_gaji']) ?>" 
           class="btn btn-sm btn-danger" 
           onclick="return confirm('Yakin hapus komponen ini?')">Hapus</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?= $this->endSection() ?>

<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h3>Data Penggajian</h3>

<form method="get" class="d-flex mb-3" style="gap:10px;">
  <input type="text" name="q" class="form-control" placeholder="Cari ID, nama, atau jabatan..."
         value="<?= esc($keyword ?? '') ?>">
  <button class="btn btn-outline-primary" type="submit">Cari</button>
  <a href="<?= site_url('penggajian') ?>" class="btn btn-outline-secondary">Reset</a>
  <a href="<?= site_url('penggajian/create') ?>" class="btn btn-success">Tambah</a>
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
      <th>ID Anggota</th>
      <th>Nama</th>
      <th>Jabatan</th>
      <th>Komponen Gaji</th>
      <th>Nominal</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($penggajian)): ?>
      <?php foreach($penggajian as $p): ?>
      <tr>
        <td><?= $p['id_anggota'] ?></td>
        <td><?= $p['nama_depan'].' '.$p['nama_belakang'] ?></td>
        <td><?= $p['jabatan'] ?></td>
        <td><?= $p['nama_komponen'] ?></td>
        <td>Rp <?= number_format($p['nominal'], 0, ',', '.') ?></td>
        <td>
          <a href="<?= site_url('penggajian/delete/'.$p['id_anggota'].'/'.$p['id_komponen_gaji']) ?>" 
             class="btn btn-sm btn-danger" 
             onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
        </td>
      </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="6" class="text-center text-muted">Belum ada data penggajian.</td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>

<?= $this->endSection() ?>

<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h3>Tambah Data Penggajian</h3>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php elseif (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<div class="card shadow-sm">
  <div class="card-body">
    <form action="<?= site_url('penggajian/store') ?>" method="post">

      <!-- Pilih Anggota -->
      <div class="mb-3">
        <label for="id_anggota" class="form-label">Pilih Anggota</label>
        <select name="id_anggota" id="id_anggota" class="form-select" required>
          <option value="">-- Pilih Anggota --</option>
          <?php foreach ($anggota as $a): ?>
            <option value="<?= $a['id_anggota'] ?>">
              <?= $a['nama_depan'].' '.$a['nama_belakang'].' ('.$a['jabatan'].')' ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Pilih Komponen Gaji -->
      <div class="mb-3">
        <label for="id_komponen_gaji" class="form-label">Pilih Komponen Gaji</label>
        <select name="id_komponen_gaji" id="id_komponen_gaji" class="form-select" required>
          <option value="">-- Pilih Komponen --</option>
          <?php foreach ($komponen as $k): ?>
            <option value="<?= $k['id_komponen_gaji'] ?>">
              <?= $k['nama_komponen'].' (Rp '.number_format($k['nominal'],0,',','.') .')' ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Tombol -->
      <div class="d-flex justify-content-between">
        <a href="<?= site_url('penggajian') ?>" class="btn btn-secondary">⬅ Kembali</a>
        <button type="submit" class="btn btn-success">💾 Simpan</button>
      </div>

    </form>
  </div>
</div>

<?= $this->endSection() ?>

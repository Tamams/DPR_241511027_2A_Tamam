<!DOCTYPE html>
<html>
<head>
    <title>Detail Gaji Anggota DPR</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Detail Gaji Anggota DPR</h2>
<a href="<?= site_url('transparansi') ?>" class="btn btn-secondary mb-3">Kembali</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Komponen</th>
            <th>Kategori</th>
            <th>Nominal</th>
            <th>Satuan</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($detail as $row): ?>
        <tr>
            <td><?= esc($row['nama_depan'] . ' ' . $row['nama_belakang']) ?></td>
            <td><?= esc($row['jabatan']) ?></td>
            <td><?= esc($row['nama_komponen']) ?></td>
            <td><?= esc($row['kategori']) ?></td>
            <td>Rp <?= number_format($row['nominal'], 0, ',', '.') ?></td>
            <td><?= esc($row['satuan']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>

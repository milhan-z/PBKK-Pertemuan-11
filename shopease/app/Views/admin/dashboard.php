<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <h3 class="mb-3">Dashboard Admin</h3>
    <div class="row g-3 mb-4">
        <?php foreach ([['Total Produk', $jmlProduk, 'bi-box-seam'], ['Produk Aktif', $jmlAktif, 'bi-check-circle'], ['Kategori', $jmlKategori, 'bi-tags'], ['Customer', $jmlCustomer, 'bi-people']] as [$label, $angka, $ikon]): ?>
            <div class="col-6 col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div><div class="text-muted small"><?= $label ?></div><div class="fs-3 fw-bold"><?= $angka ?></div></div>
                        <i class="bi <?= $ikon ?> fs-1 text-primary"></i>
                    </div>
                </div>
            </div>
        <?php endforeach ?>
    </div>
    <h5>Pengguna Terbaru</h5>
    <table class="table table-bordered bg-white">
        <thead class="table-light"><tr><th>Nama</th><th>Email</th><th>Role</th><th>Terdaftar</th></tr></thead>
        <tbody>
        <?php foreach ($userTerbaru as $u): ?>
            <tr>
                <td><?= esc($u['name']) ?></td>
                <td><?= esc($u['email']) ?></td>
                <td><span class="badge bg-secondary"><?= esc($u['role']) ?></span></td>
                <td><?= esc($u['created_at']) ?></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>

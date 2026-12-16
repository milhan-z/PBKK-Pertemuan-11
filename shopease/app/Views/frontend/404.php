<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5 text-center">
    <i class="bi bi-emoji-frown display-1 text-primary"></i>
    <h2 class="mt-3">Halaman tidak ditemukan</h2>
    <p class="text-muted">URL yang kamu buka tidak ada atau produknya sudah tidak tersedia.</p>
    <a href="<?= url_to('produk') ?>" class="btn btn-primary">Kembali ke Katalog</a>
</div>
<?= $this->endSection() ?>

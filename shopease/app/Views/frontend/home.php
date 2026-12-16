<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="hero text-white py-5">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="display-5 fw-bold">Belanja kebutuhan harian jadi lebih mudah</h1>
                <p class="lead">Temukan produk fashion, elektronik, perlengkapan rumah, dan olahraga dengan harga jelas dan stok yang selalu diperbarui.</p>
                <a href="<?= url_to('produk') ?>" class="btn btn-light btn-lg me-2">Mulai Belanja</a>
                <a href="<?= url_to('tentang') ?>" class="btn btn-outline-light btn-lg">Tentang Kami</a>
            </div>
            <div class="col-lg-5 text-center d-none d-lg-block">
                <i class="bi bi-cart4" style="font-size: 10rem;"></i>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <h4 class="mb-3">Kategori</h4>
    <div class="row g-3">
        <?php foreach ($kategori as $k): ?>
            <div class="col-6 col-md-3">
                <a href="<?= url_to('kategori', $k['slug']) ?>" class="text-decoration-none">
                    <div class="card kategori-card text-center py-4 shadow-sm">
                        <i class="bi <?= esc($k['icon']) ?> fs-1 text-primary"></i>
                        <div class="mt-2 fw-semibold text-dark"><?= esc($k['name']) ?></div>
                    </div>
                </a>
            </div>
        <?php endforeach ?>
    </div>
</section>

<section class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Produk Unggulan</h4>
        <a href="<?= url_to('produk') ?>">Lihat semua</a>
    </div>
    <div class="row g-3">
        <?php foreach ($unggulan as $p): ?>
            <div class="col-6 col-md-3"><?= view('partials/product_card', ['p' => $p]) ?></div>
        <?php endforeach ?>
    </div>
</section>

<section class="bg-light py-5">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-4"><i class="bi bi-truck fs-1 text-primary"></i><h6 class="mt-2">Pengiriman ke seluruh Indonesia</h6></div>
            <div class="col-md-4"><i class="bi bi-shield-check fs-1 text-primary"></i><h6 class="mt-2">Pembayaran diverifikasi admin</h6></div>
            <div class="col-md-4"><i class="bi bi-receipt fs-1 text-primary"></i><h6 class="mt-2">Status pesanan bisa dipantau</h6></div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= url_to('home') ?>">Beranda</a></li>
            <li class="breadcrumb-item"><a href="<?= url_to('kategori', $p['category_slug']) ?>"><?= esc($p['category_name']) ?></a></li>
            <li class="breadcrumb-item active"><?= esc($p['name']) ?></li>
        </ol>
    </nav>
    <div class="row g-4">
        <div class="col-md-5">
            <div class="thumb rounded" style="height: 320px; font-size: 7rem;"><i class="bi bi-box-seam"></i></div>
        </div>
        <div class="col-md-7">
            <span class="badge bg-primary-subtle text-primary"><?= esc($p['category_name']) ?></span>
            <h2 class="mt-2"><?= esc($p['name']) ?></h2>
            <div class="fs-3 fw-bold text-primary mb-2"><?= rupiah($p['price']) ?></div>
            <p><?= esc($p['description']) ?></p>
            <p class="<?= $p['stock'] > 0 ? '' : 'text-danger' ?>">Stok: <?= $p['stock'] > 0 ? $p['stock'] : 'habis' ?></p>
            <?php if (! session()->get('logged_in')): ?>
                <a href="<?= url_to('login') ?>" class="btn btn-outline-primary">Login untuk membeli</a>
            <?php else: ?>
                <div class="d-flex gap-2" style="max-width: 320px;">
                    <input type="number" class="form-control" value="1" min="1" max="<?= $p['stock'] ?>" <?= $p['stock'] > 0 ? '' : 'disabled' ?>>
                    <button class="btn btn-primary text-nowrap" disabled><i class="bi bi-cart-plus"></i> Keranjang</button>
                </div>
                <small class="text-muted">Keranjang dan checkout dikerjakan di pertemuan berikutnya.</small>
            <?php endif ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<div class="card h-100 shadow-sm">
    <div class="thumb"><i class="bi bi-box-seam"></i></div>
    <div class="card-body d-flex flex-column">
        <small class="text-muted"><?= esc($p['category_name']) ?></small>
        <h6 class="card-title mb-1"><?= esc($p['name']) ?></h6>
        <div class="fw-bold text-primary mb-1"><?= rupiah($p['price']) ?></div>
        <div class="small mb-3 <?= $p['stock'] > 0 ? 'text-muted' : 'text-danger' ?>">
            <?= $p['stock'] > 0 ? 'Stok ' . $p['stock'] : 'Stok habis' ?>
        </div>
        <a href="<?= url_to('produk.detail', $p['slug']) ?>" class="btn btn-outline-primary btn-sm mt-auto">Lihat Detail</a>
    </div>
</div>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <h3 class="mb-3"><?= esc($title) ?></h3>
    <div class="row">
        <aside class="col-md-3 mb-3">
            <div class="list-group">
                <a href="<?= url_to('produk') ?>" class="list-group-item list-group-item-action <?= ! $aktif ? 'active' : '' ?>">Semua Produk</a>
                <?php foreach ($kategori as $k): ?>
                    <a href="<?= url_to('kategori', $k['slug']) ?>" class="list-group-item list-group-item-action <?= $aktif === $k['slug'] ? 'active' : '' ?>">
                        <i class="bi <?= esc($k['icon']) ?>"></i> <?= esc($k['name']) ?>
                    </a>
                <?php endforeach ?>
            </div>
        </aside>
        <div class="col-md-9">
            <form method="get" class="row g-2 mb-3">
                <div class="col-sm-7"><input name="q" class="form-control" placeholder="Cari nama produk" value="<?= esc($q) ?>"></div>
                <div class="col-sm-3">
                    <select name="sort" class="form-select">
                        <option value="">Urutkan</option>
                        <option value="termurah" <?= $sort === 'termurah' ? 'selected' : '' ?>>Harga termurah</option>
                        <option value="termahal" <?= $sort === 'termahal' ? 'selected' : '' ?>>Harga termahal</option>
                    </select>
                </div>
                <div class="col-sm-2 d-grid"><button class="btn btn-primary">Terapkan</button></div>
            </form>

            <p class="text-muted small"><?= $total ?> produk aktif ditemukan<?= $q !== '' ? ' untuk "' . esc($q) . '"' : '' ?></p>
            <div class="row g-3 mb-4">
                <?php foreach ($produk as $p): ?>
                    <div class="col-6 col-lg-4"><?= view('partials/product_card', ['p' => $p]) ?></div>
                <?php endforeach ?>
            </div>
            <?= $pager->links('default', 'bootstrap') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

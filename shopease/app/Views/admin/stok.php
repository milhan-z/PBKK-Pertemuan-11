<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <h3 class="mb-3">Stok Menipis (&le; 5)</h3>
    <table class="table table-bordered bg-white">
        <thead class="table-light"><tr><th>Produk</th><th>Kategori</th><th>Stok</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($produk as $p): ?>
            <tr class="<?= $p['stock'] == 0 ? 'table-danger' : 'table-warning' ?>">
                <td><?= esc($p['name']) ?></td>
                <td><?= esc($p['category_name']) ?></td>
                <td><?= $p['stock'] ?></td>
                <td><?= esc($p['status']) ?></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>

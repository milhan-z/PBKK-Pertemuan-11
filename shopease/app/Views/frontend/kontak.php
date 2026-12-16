<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5" style="max-width: 640px;">
    <h2>Hubungi Kami</h2>
    <?php if (session()->getFlashdata('pesan')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('pesan')) ?></div>
    <?php endif ?>
    <?php $errors = session()->getFlashdata('errors') ?? []; ?>
    <form method="post" action="<?= url_to('kontak') ?>" class="card card-body shadow-sm">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label" for="nama">Nama</label>
            <input id="nama" name="nama" class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>" value="<?= esc(old('nama')) ?>">
            <div class="invalid-feedback"><?= esc($errors['nama'] ?? '') ?></div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input id="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= esc(old('email')) ?>">
            <div class="invalid-feedback"><?= esc($errors['email'] ?? '') ?></div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="pesan">Pesan</label>
            <textarea id="pesan" name="pesan" rows="4" class="form-control <?= isset($errors['pesan']) ? 'is-invalid' : '' ?>"><?= esc(old('pesan')) ?></textarea>
            <div class="invalid-feedback"><?= esc($errors['pesan'] ?? '') ?></div>
        </div>
        <button class="btn btn-primary">Kirim Pesan</button>
    </form>
</div>
<?= $this->endSection() ?>

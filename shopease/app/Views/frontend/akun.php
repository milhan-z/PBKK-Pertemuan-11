<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5" style="max-width: 560px;">
    <h3>Akun Saya</h3>
    <table class="table bg-white shadow-sm">
        <tr><th style="width: 160px;">Nama</th><td><?= esc($user['name']) ?></td></tr>
        <tr><th>Email</th><td><?= esc($user['email']) ?></td></tr>
        <tr><th>Role</th><td><span class="badge bg-secondary"><?= esc($user['role']) ?></span></td></tr>
        <tr><th>Terdaftar</th><td><?= esc($user['created_at']) ?></td></tr>
    </table>
    <p class="small text-muted">Password tersimpan sebagai hash bcrypt, tidak dalam bentuk teks biasa.</p>
</div>
<?= $this->endSection() ?>

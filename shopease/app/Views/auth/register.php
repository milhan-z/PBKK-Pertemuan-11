<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<div class="container py-5" style="max-width: 480px;">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h4 class="mb-3 text-center">Daftar Akun Customer</h4>
            <form method="post" action="<?= url_to('register') ?>" novalidate>
                <?= csrf_field() ?>
                <?php foreach ([['name', 'Nama Lengkap', 'text'], ['email', 'Email', 'email'], ['password', 'Password (min. 8 karakter)', 'password'], ['password_confirm', 'Ulangi Password', 'password']] as [$field, $label, $type]): ?>
                    <div class="mb-3">
                        <label class="form-label" for="<?= $field ?>"><?= $label ?></label>
                        <input id="<?= $field ?>" type="<?= $type ?>" name="<?= $field ?>"
                               class="form-control <?= isset($errors[$field]) ? 'is-invalid' : '' ?>"
                               value="<?= $type === 'password' ? '' : esc(old($field)) ?>">
                        <div class="invalid-feedback"><?= esc($errors[$field] ?? '') ?></div>
                    </div>
                <?php endforeach ?>
                <button class="btn btn-primary w-100">Daftar</button>
            </form>
            <p class="text-center small mt-3 mb-0">Sudah punya akun? <a href="<?= url_to('login') ?>">Login</a></p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

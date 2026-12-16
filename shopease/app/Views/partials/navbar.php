<?php $uri = service('uri')->getSegment(1); ?>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="<?= url_to('home') ?>"><i class="bi bi-bag-heart-fill"></i> ShopEase</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link <?= $uri === '' ? 'active' : '' ?>" href="<?= url_to('home') ?>">Beranda</a></li>
                <li class="nav-item"><a class="nav-link <?= in_array($uri, ['produk', 'kategori'], true) ? 'active' : '' ?>" href="<?= url_to('produk') ?>">Katalog</a></li>
                <li class="nav-item"><a class="nav-link <?= $uri === 'tentang' ? 'active' : '' ?>" href="<?= url_to('tentang') ?>">Tentang</a></li>
                <li class="nav-item"><a class="nav-link <?= $uri === 'kontak' ? 'active' : '' ?>" href="<?= url_to('kontak') ?>">Kontak</a></li>
            </ul>
            <form class="d-flex me-lg-3 my-2 my-lg-0" method="get" action="<?= url_to('produk') ?>">
                <input class="form-control form-control-sm me-2" name="q" placeholder="Cari produk..." value="<?= esc($q ?? '') ?>">
                <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
            </form>
            <?php if (session()->get('logged_in')): ?>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> <?= esc(session()->get('name')) ?>
                        <span class="badge bg-secondary"><?= esc(session()->get('role')) ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= url_to('akun') ?>">Akun Saya</a></li>
                        <?php if (session()->get('role') === 'admin'): ?>
                            <li><a class="dropdown-item" href="<?= url_to('admin.dashboard') ?>">Dashboard Admin</a></li>
                        <?php endif ?>
                        <?php if (in_array(session()->get('role'), ['admin', 'operator'], true)): ?>
                            <li><a class="dropdown-item" href="<?= url_to('operator.stok') ?>">Stok Menipis</a></li>
                        <?php endif ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?= url_to('logout') ?>">Logout</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="<?= url_to('login') ?>" class="btn btn-sm btn-outline-primary me-2">Login</a>
                <a href="<?= url_to('register') ?>" class="btn btn-sm btn-primary">Daftar</a>
            <?php endif ?>
        </div>
    </div>
</nav>
<?php if (session()->getFlashdata('success')): ?>
    <div class="container mt-3"><div class="alert alert-success mb-0"><?= esc(session()->getFlashdata('success')) ?></div></div>
<?php endif ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="container mt-3"><div class="alert alert-danger mb-0"><?= esc(session()->getFlashdata('error')) ?></div></div>
<?php endif ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'ShopEase') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .hero { background: linear-gradient(135deg, #0d6efd, #6f42c1); }
        .thumb { height: 140px; display: flex; align-items: center; justify-content: center; font-size: 3rem; background: #eef2ff; color: #4f46e5; }
        .kategori-card:hover { transform: translateY(-3px); transition: .2s; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
<?= $this->include('partials/navbar') ?>

<main class="flex-grow-1">
    <?= $this->renderSection('content') ?>
</main>

<?= $this->include('partials/footer') ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5" style="max-width: 820px;">
    <h2>Tentang ShopEase</h2>
    <p>ShopEase adalah toko online yang membantu toko mengelola katalog produk, stok, pesanan, pembayaran, dan pengiriman. Customer bisa mencari produk, memasukkan barang ke keranjang, checkout, lalu memantau status pesanannya.</p>
    <p>Aplikasi ini dibangun bertahap memakai CodeIgniter 4 dengan pola MVC:</p>
    <ul>
        <li><strong>Routes</strong> memetakan URL ke controller (<code>app/Config/Routes.php</code>).</li>
        <li><strong>Controller</strong> mengambil data dan memilih view yang ditampilkan.</li>
        <li><strong>View</strong> menampilkan halaman memakai layout dan partial Bootstrap 5.</li>
    </ul>
</div>
<?= $this->endSection() ?>

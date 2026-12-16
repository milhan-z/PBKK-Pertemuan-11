<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    public function index()
    {
        $slug     = $this->request->getGet('kategori');
        $kategori = $slug ? (new CategoryModel())->cariBySlug($slug) : null;

        return $this->tampilkanKatalog($kategori);
    }

    public function kategori($slug)
    {
        $kategori = (new CategoryModel())->cariBySlug($slug);
        if (! $kategori) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->tampilkanKatalog($kategori);
    }

    public function detail($slug)
    {
        $produk = (new ProductModel())->detailBySlug($slug);
        if (! $produk) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('frontend/product_detail', ['title' => $produk['name'], 'p' => $produk]);
    }

    private function tampilkanKatalog($kategori)
    {
        $q    = trim((string) $this->request->getGet('q'));
        $sort = $this->request->getGet('sort');

        $productModel = new ProductModel();
        $produk       = $productModel->katalog($kategori['id'] ?? null, $q, $sort, 6);

        return view('frontend/products', [
            'title'    => $kategori ? 'Kategori ' . $kategori['name'] : 'Katalog Produk',
            'produk'   => $produk,
            'pager'    => $productModel->pager,
            'total'    => $productModel->pager->getTotal(),
            'kategori' => (new CategoryModel())->findAll(),
            'aktif'    => $kategori['slug'] ?? null,
            'q'        => $q,
            'sort'     => $sort,
        ]);
    }
}

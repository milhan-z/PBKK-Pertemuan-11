<?php

namespace App\Controllers\Operator;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class StockController extends BaseController
{
    // Operator memantau stok yang hampir habis (<= 5)
    public function index()
    {
        $produk = (new ProductModel())
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->where('stock <=', 5)
            ->orderBy('stock', 'ASC')
            ->findAll();

        return view('admin/stok', ['title' => 'Stok Menipis', 'produk' => $produk]);
    }
}

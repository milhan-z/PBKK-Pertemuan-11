<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class HomeController extends BaseController
{
    public function index()
    {
        return view('frontend/home', [
            'title'    => 'ShopEase - Belanja Mudah dan Cepat',
            'kategori' => (new CategoryModel())->findAll(),
            'unggulan' => (new ProductModel())->unggulan(4),
        ]);
    }
}

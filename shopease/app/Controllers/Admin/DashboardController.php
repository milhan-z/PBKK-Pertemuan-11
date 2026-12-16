<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        $userModel    = new UserModel();

        return view('admin/dashboard', [
            'title'        => 'Dashboard Admin',
            'jmlProduk'    => $productModel->countAllResults(),
            'jmlAktif'     => $productModel->where('status', 'active')->countAllResults(),
            'jmlKategori'  => (new CategoryModel())->countAllResults(),
            'jmlCustomer'  => $userModel->where('role', 'customer')->countAllResults(),
            'userTerbaru'  => $userModel->orderBy('id', 'DESC')->findAll(5),
        ]);
    }
}

<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;

/**
 * Dashboard admin. Route: GET /admin
 */
class DashboardController extends BaseController
{
    public function index()
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();

        return view('admin/dashboard', [
            'title'    => 'Dashboard - Admin ShopEase',
            'menu'     => 'dashboard',
            'stats'    => [
                'categories' => $categoryModel->countAllResults(),
                'products'   => $productModel->countAllResults(),
                'active'     => $productModel->where('status', 'active')->countAllResults(),
                'soldOut'    => $productModel->where('stock', 0)->countAllResults(),
            ],
            'recent'   => $productModel->adminList()->findAll(5),
        ]);
    }
}

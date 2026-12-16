<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['category_id', 'name', 'slug', 'description', 'price', 'stock', 'image', 'status', 'is_featured'];
    protected $useTimestamps = true;

    // Query dasar: hanya produk aktif + nama dan slug kategorinya (BR-002)
    public function aktif()
    {
        return $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.status', 'active');
    }

    public function unggulan($limit = 4)
    {
        return $this->aktif()->where('is_featured', 1)->findAll($limit);
    }

    // Katalog dengan filter kategori, pencarian, urutan, dan pagination
    public function katalog($categoryId = null, $q = '', $sort = null, $perPage = 6)
    {
        $builder = $this->aktif();

        if ($categoryId) {
            $builder->where('products.category_id', $categoryId);
        }
        if ($q !== '') {
            $builder->like('products.name', $q);
        }

        match ($sort) {
            'termurah' => $builder->orderBy('price', 'ASC'),
            'termahal' => $builder->orderBy('price', 'DESC'),
            default    => $builder->orderBy('products.id', 'ASC'),
        };

        return $builder->paginate($perPage);
    }

    public function detailBySlug($slug)
    {
        return $this->aktif()->where('products.slug', $slug)->first();
    }
}

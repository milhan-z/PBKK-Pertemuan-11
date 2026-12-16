<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'slug', 'icon', 'description'];

    public function cariBySlug($slug)
    {
        return $this->where('slug', $slug)->first();
    }
}

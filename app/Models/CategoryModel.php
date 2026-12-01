<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['name', 'slug', 'description'];

    public function withActiveProductCounts(): array
    {
        return $this->select('categories.id, categories.name, categories.slug, COUNT(products.id) AS product_count')
            ->join('products', "products.category_id = categories.id AND products.status = 'active'", 'left')
            ->groupBy(['categories.id', 'categories.name', 'categories.slug'])
            ->orderBy('categories.id', 'ASC')
            ->findAll();
    }
}

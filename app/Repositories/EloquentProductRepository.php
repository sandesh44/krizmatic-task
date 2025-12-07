<?php


namespace App\Repositories;

use Illuminate\Support\Facades\DB;


class EloquentProductRepository implements ProductRepositoryInterface
{
    public function getFiltered(array $filters)
    {
        $query = DB::table('products');

        // Search
        if (!empty($filters['search'])) {
            $query->where('name', 'LIKE', "%{$filters['search']}%");
        }

        // Category filter
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        // Price range
        if (!empty($filters['price_min'])) {
            $query->where('price', '>=', $filters['price_min']);
        }

        if (!empty($filters['price_max'])) {
            $query->where('price', '<=', $filters['price_max']);
        }
        // Sorting
        $sortBy = $filters['sort_by'] ?? 'id';
        $sortDir = $filters['sort_dir'] ?? 'asc';

        $query->orderBy($sortBy, $sortDir);

        $perPage = $filters['per_page'] ?? 10;

        return $query->paginate($perPage);
    }
}

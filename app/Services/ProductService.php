<?php


namespace App\Services;


use App\Repositories\ProductRepositoryInterface;


class ProductService
{
    protected $repo;


    public function __construct(ProductRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }


    /**
     * List products applying filters and transformations if needed.
     *
     * @param array $filters
     * @return mixed
     */
    public function list(array $filters = [])
    {
        // Normalize filters (strip empty strings, cast types)
        $normalized = [];


        if (isset($filters['search'])) $normalized['search'] = trim($filters['search']);
        if (isset($filters['category_id'])) $normalized['category_id'] = $filters['category_id'];
        if (isset($filters['price_min'])) $normalized['price_min'] = $filters['price_min'];
        if (isset($filters['price_max'])) $normalized['price_max'] = $filters['price_max'];
        if (isset($filters['sort_by'])) $normalized['sort_by'] = $filters['sort_by'];
        if (isset($filters['sort_dir'])) $normalized['sort_dir'] = $filters['sort_dir'];
        if (isset($filters['per_page'])) $normalized['per_page'] = $filters['per_page'];
        if (isset($filters['page'])) $normalized['page'] = $filters['page'];


        return $this->repo->getFiltered($normalized);
    }
}

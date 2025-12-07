<?php


namespace App\Repositories;


interface ProductRepositoryInterface
{
    /**
     * Return a query (or collection) of filtered products according to filters.
     * Filters keys: search, category_id, price_min, price_max, sort_by, sort_dir, per_page, page
     *
     * @param array $filters
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|
     * \Illuminate\Support\Collection
     */
    public function getFiltered(array $filters);
}

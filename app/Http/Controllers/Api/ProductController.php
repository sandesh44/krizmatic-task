<?php


namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Http\Requests\ProductFilterRequest;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;


class ProductController extends Controller
{
    protected $service;


    public function __construct(ProductService $service)
    {
        $this->service = $service;
    }


    public function index(ProductFilterRequest $request)
    {
        $filters = $request->only(['search', 'category_id', 'price_min', 'price_max', 'sort_by', 'sort_dir', 'per_page', 'page']);


        $products = $this->service->list($filters);

        if (method_exists($products, 'items')) {
            return ProductResource::collection($products)->response()->setStatusCode(200);
        }


        return ProductResource::collection($products);
    }
}

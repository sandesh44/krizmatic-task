<?php


namespace Tests\Unit;


use Tests\TestCase;
use Mockery;
use App\Services\ProductService;
use App\Repositories\ProductRepositoryInterface;


class ProductServiceTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }


    public function test_list_calls_repository_with_normalized_filters()
    {
        $filters = [
            'search' => 'phone',
            'category_id' => 2,
            'price_min' => '10',
            'price_max' => '500',
            'sort_by' => 'price',
            'sort_dir' => 'asc',
            'per_page' => 15,
            'page' => 1,
        ];


        $mockRepo = Mockery::mock(ProductRepositoryInterface::class);
        $mockRepo->shouldReceive('getFiltered')
            ->once()
            ->withArgs(function ($arg) use ($filters) {
                // ensure normalization produced expected keys/values
                return $arg['search'] === 'phone' &&
                    (int)$arg['category_id'] === 2 &&
                    $arg['price_min'] === '10' &&
                    $arg['price_max'] === '500' &&
                    $arg['sort_by'] === 'price' &&
                    $arg['sort_dir'] === 'asc' &&
                    $arg['per_page'] === 15;
            })
            ->andReturn(collect([]));


        $service = new ProductService($mockRepo);


        $result = $service->list($filters);


        $this->assertInstanceOf(\Illuminate\Support\Collection::class, $result);
    }
}

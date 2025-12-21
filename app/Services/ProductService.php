<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\ProductRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use InvalidArgumentException;

class ProductService
{
    /**
     * @var ProductRepository
     */
    protected $productRepository;

    /**
     * ProductService constructor.
     *
     * @param \App\Repositories\ProductRepository $productRepository
     */
    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    /**
     * Get all products with pagination.
     *
     * @param int $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getAllProducts(int $perPage = 15): LengthAwarePaginator
    {
        return $this->productRepository->getAllProducts($perPage);
    }

    /**
     * Get a product by its ID.
     *
     * @param int $id
     * @return \App\Models\Product|null
     */
    public function getProductById(int $id): ?Product
    {
        return $this->productRepository->findProductById($id);
    }

    /**
     * Get a product by its slug.
     *
     * @param string $slug
     * @return \App\Models\Product|null
     */
    public function getProductBySlug(string $slug): ?Product
    {
        return $this->productRepository->findProductBySlug($slug);
    }

    /**
     * Create a new product.
     *
     * @param array $data
     * @return \App\Models\Product
     */
    public function createProduct(array $data): Product
    {
        // Here you could add more business logic, like validation, authorization, dispatching events, etc.
        return $this->productRepository->createProduct($data);
    }

    /**
     * Update an existing product.
     *
     * @param int $id
     * @param array $data
     * @return \App\Models\Product
     */
    public function updateProduct(int $id, array $data): Product
    {
        $product = $this->productRepository->findProductById($id);

        if (!$product) {
            throw new InvalidArgumentException('Product not found.');
        }

        // Add more business logic here if needed
        return $this->productRepository->updateProduct($product, $data);
    }

    /**
     * Delete a product.
     *
     * @param int $id
     * @return bool
     */
    public function deleteProduct(int $id): bool
    {
        $product = $this->productRepository->findProductById($id);

        if (!$product) {
            throw new InvalidArgumentException('Product not found.');
        }

        return $this->productRepository->deleteProduct($product);
    }
}

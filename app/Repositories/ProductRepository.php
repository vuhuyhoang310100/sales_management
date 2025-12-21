<?php

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Concerns\Searchable;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductRepository
{
	use Searchable;

	/**
	 * @var array
	 */
	protected $eagerLoadRelations = [
		'variations.attributeValues.attribute',
		'category'
	];

	public function __construct(Product $model)
	{
		$this->model = $model;
	}

	/**
	 * Get all products with pagination
	 *
	 * @param int $perPage
	 * @return LengthAwarePaginator
	 */
	public function getAllProducts(int $perPage = 15): LengthAwarePaginator
	{
		return $this->model->with('variations.attributeValues.attribute')
			->latest()
			->paginate($perPage);
	}

	/**
	 * Find a product by its ID
	 *
	 * @param int $id
	 * @return Product|null
	 */
	public function findProductById(int $id): ?Product
	{
		return $this->model->with($this->eagerLoadRelations)->find($id);
	}

	/**
	 * Find a product by its slug
	 *
	 * @param string $slug
	 * @return Product|null
	 */
	public function findProductBySlug(string $slug): ?Product
	{
		return $this->findBy('slug', $slug, $this->eagerLoadRelations);
	}

	/**
	 * Delete a product.
	 *
	 * @param Product $product
	 * @return bool
	 */
	public function deleteProduct(Product $product): bool
	{
		return $product->delete();
	}

	/**
	 * Create a new product and its variations.
	 *
	 * @param array $data
	 * @return Product
	 */
	public function createProduct(array $data): Product
	{
		return DB::transaction(function () use ($data) {
			$productData = collect($data)->except('variations')->toArray();
			if (empty($productData['slug']) && !empty($productData['name'])) {
				$productData['slug'] = Str::slug($productData['name']);
			}

			$product = $this->model->create($productData);

			if (!empty($data['variations']) && is_array($data['variations'])) {
				$this->syncVariations($product, $data['variations']);
			}

			return $product->load($this->eagerLoadRelations);
		});
	}

	/**
	 * Update an existing product and sync its variations.
	 *
	 * @param Product $product
	 * @param array $data
	 * @return Product
	 */
	public function updateProduct(Product $product, array $data): Product
	{
		return DB::transaction(function () use ($product, $data) {
			$productData = collect($data)->except('variations')->toArray();
			if (empty($productData['slug']) && !empty($productData['name'])) {
				$productData['slug'] = Str::slug($productData['name']);
			}

			$product->update($productData);

			if (isset($data['variations'])) {
				$this->syncVariations($product, $data['variations']);
			}

			return $product->load($this->eagerLoadRelations);
		});
	}

	/**
	 * Sync product variations.
	 *
	 * @param Product $product
	 * @param array $variationsData
	 */
	protected function syncVariations(Product $product, array $variationsData): void
	{
		$incomingVariationIds = collect($variationsData)->pluck('id')->filter()->all();

		$product->variations()->whereNotIn('id', $incomingVariationIds)->delete();

		foreach ($variationsData as $variationData) {
			$variation = $product->variations()->updateOrCreate(
				['id' => $variationData['id'] ?? null],
				[
					'price' => $variationData['price'],
					'quantity' => $variationData['quantity'],
					'sku' => $variationData['sku'] ?? null,
				]
			);

			if (isset($variationData['attribute_value_ids'])) {
				$variation->attributeValues()->sync($variationData['attribute_value_ids']);
			}
		}
	}
}

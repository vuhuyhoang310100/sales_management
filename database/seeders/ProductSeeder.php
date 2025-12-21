<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Category;
use App\Repositories\ProductRepository;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // We resolve the repository from the service container
        $productRepository = resolve(ProductRepository::class);

        // Get attributes and their values and map them for easy lookup
        $attributes = Attribute::with('values')->get()->keyBy('name');
        $attributeValuesMap = [];
        foreach ($attributes as $attribute) {
            foreach ($attribute->values as $value) {
                $attributeValuesMap[$attribute->name][$value->value] = $value->id;
            }
        }

        $productsData = $this->getProductsData();

        foreach ($productsData as $productItem) {
            // Find or create category
            $category = Category::firstOrCreate(
                ['name' => $productItem['category_name']],
                ['slug' => \Illuminate\Support\Str::slug($productItem['category_name'])]
            );

            $productData = [
                'category_id' => $category->id,
                'name' => $productItem['name'],
                'description' => $productItem['description'],
                'base_price' => $productItem['base_price'],
                'is_active' => true,
                'variations' => [],
            ];

            foreach ($productItem['variations'] as $variation) {
                $attributeValueIds = [];
                foreach ($variation['attributes'] as $attrName => $attrValue) {
                    if (isset($attributeValuesMap[$attrName][$attrValue])) {
                        $attributeValueIds[] = $attributeValuesMap[$attrName][$attrValue];
                    } else {
                        Log::warning("Attribute value not found and will be skipped: {$attrName} -> {$attrValue}");
                    }
                }

                $productData['variations'][] = [
                    'price' => $variation['price'],
                    'sku' => $variation['sku'],
                    'quantity' => $variation['quantity'],
                    'attribute_value_ids' => $attributeValueIds,
                ];
            }

            // Use the repository to create the product
            $productRepository->createProduct($productData);
        }
    }

    private function getProductsData(): array
    {
        return [
            [
                'category_name' => 'Apparel',
                'name' => 'Classic Cotton T-Shirt',
                'description' => 'A comfortable and stylish t-shirt made from 100% premium cotton. Perfect for everyday wear.',
                'base_price' => 15.00,
                'variations' => [
                    ['price' => 18.00, 'sku' => 'TS-WHT-S', 'quantity' => 50, 'attributes' => ['Color' => 'White', 'Size' => 'S']],
                    ['price' => 18.00, 'sku' => 'TS-WHT-M', 'quantity' => 100, 'attributes' => ['Color' => 'White', 'Size' => 'M']],
                    ['price' => 18.00, 'sku' => 'TS-WHT-L', 'quantity' => 80, 'attributes' => ['Color' => 'White', 'Size' => 'L']],
                    ['price' => 18.00, 'sku' => 'TS-BLK-M', 'quantity' => 90, 'attributes' => ['Color' => 'Black', 'Size' => 'M']],
                    ['price' => 18.00, 'sku' => 'TS-BLK-L', 'quantity' => 70, 'attributes' => ['Color' => 'Black', 'Size' => 'L']],
                    ['price' => 19.50, 'sku' => 'TS-BLU-M', 'quantity' => 60, 'attributes' => ['Color' => 'Blue', 'Size' => 'M']],
                ],
            ],
            [
                'category_name' => 'Apparel',
                'name' => 'Slim-Fit Denim Jeans',
                'description' => 'Modern and comfortable slim-fit jeans. Made with a touch of stretch for all-day comfort.',
                'base_price' => 45.00,
                'variations' => [
                    ['price' => 49.99, 'sku' => 'JN-BLK-S', 'quantity' => 40, 'attributes' => ['Color' => 'Black', 'Size' => 'S']],
                    ['price' => 49.99, 'sku' => 'JN-BLK-M', 'quantity' => 60, 'attributes' => ['Color' => 'Black', 'Size' => 'M']],
                    ['price' => 49.99, 'sku' => 'JN-BLU-M', 'quantity' => 80, 'attributes' => ['Color' => 'Blue', 'Size' => 'M']],
                    ['price' => 49.99, 'sku' => 'JN-BLU-L', 'quantity' => 75, 'attributes' => ['Color' => 'Blue', 'Size' => 'L']],
                ],
            ],
        ];
    }
}

<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $attributes = [
            'Color' => ['White', 'Black', 'Blue', 'Red', 'Gray'],
            'Size' => ['S', 'M', 'L', 'XL', 'XXL'],
        ];

        foreach ($attributes as $attributeName => $values) {
            $attribute = Attribute::firstOrCreate([
                'name' => $attributeName,
                'slug' => Str::slug($attributeName),
            ]);

            foreach ($values as $value) {
                AttributeValue::firstOrCreate([
                    'attribute_id' => $attribute->id,
                    'value' => $value,
                ]);
            }
        }
    }
}
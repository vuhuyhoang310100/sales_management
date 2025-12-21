<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Permissions should be handled in route middleware or controller
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Get the product ID from the route for unique slug validation
        $productId = $this->route('product') ? $this->route('product')->id : null;

        $rules = [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('products')->ignore($productId)],
            'image' => ['nullable', 'url', 'max:2048'], // Assuming image is stored as URL
            'base_price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['boolean'],
            'description' => ['nullable', 'string'],

            'variations' => ['required', 'array', 'min:1'],
            'variations.*.id' => ['nullable', 'exists:product_variations,id'], // For existing variations
            'variations.*.price' => ['required', 'numeric', 'min:0'],
            'variations.*.quantity' => ['required', 'integer', 'min:0'],
            'variations.*.attribute_value_ids' => ['required', 'array', 'min:1'],
            'variations.*.attribute_value_ids.*' => ['required', 'exists:attribute_values,id'],
        ];

        // Unique SKU validation per variation
        foreach ($this->input('variations', []) as $index => $variationData) {
            $variationId = $variationData['id'] ?? null;
            $rules["variations.{$index}.sku"] = [
                'nullable',
                'string',
                'max:255',
                Rule::unique('product_variations', 'sku')->ignore($variationId),
            ];
        }

        return $rules;
    }
}
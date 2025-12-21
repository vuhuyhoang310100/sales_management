<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
	protected ProductService $productService;

	public function __construct(ProductService $productService)
	{
		$this->productService = $productService;
	}

	/**
	 * Display a listing of the resource.
	 */
	public function index(Request $request): Response
	{
		$products = $this->productService->getAllProducts(
			$request->input('perPage', 10)
		);
		dd($products);
		return Inertia::render('products/index', [
			'products' => $products,
			'filters' => $request->only('search', 'perPage'),
		]);
	}

	/**
	 * Show the form for creating a new resource.
	 */
	public function create(): Response
	{
		return Inertia::render('Products/Create', [
			// 'categories' => Category::all(),
			// 'attributes' => Attribute::with('attributeValues')->get(),
		]);
	}

	/**
	 * Store a newly created resource in storage.
	 */
	public function store(StoreProductRequest $request): RedirectResponse
	{
		$this->productService->createProduct($request->validated());

		return to_route('products.index')
			->with('success', 'Product created successfully.');
	}

	/**
	 * Display the specified resource.
	 */
	public function show(Product $product): Response
	{
		// $this->authorize('view_products');

		$product = $this->productService->getProductById($product->id);

		return Inertia::render('Products/Show', [
			'product' => $product,
		]);
	}

	/**
	 * Show the form for editing the specified resource.
	 */
	public function edit(Product $product): Response
	{
		// $this->authorize('edit_products');

		$product = $this->productService->getProductById($product->id);

		return Inertia::render('Products/Edit', [
			'product' => $product,
			// 'categories' => Category::all(),
			// 'attributes' => Attribute::with('attributeValues')->get(),
		]);
	}

	/**
	 * Update the specified resource in storage.
	 */
	public function update(UpdateProductRequest $request, Product $product): RedirectResponse
	{
		// $this->authorize('edit_products');

		$this->productService->updateProduct($product->id, $request->validated());

		return to_route('products.index')
			->with('success', 'Product updated successfully.');
	}

	/**
	 * Remove the specified resource from storage.
	 */
	public function destroy(Product $product): RedirectResponse
	{
		// $this->authorize('delete_products');

		$this->productService->deleteProduct($product->id);

		return to_route('products.index')
			->with('success', 'Product deleted successfully.');
	}
}

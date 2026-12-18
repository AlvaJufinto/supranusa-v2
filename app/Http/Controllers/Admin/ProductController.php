<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Brand;
use App\Observers\AssetUploadObserver;
use App\Services\AssetServer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
	public function index(Request $request): View
	{
		$brands = Brand::ordered()->get();
		$isBrandFiltered = $request->filled('brand_id');
		$query = Product::with('brand');

		if ($isBrandFiltered) {
			$query->where('brand_id', $request->brand_id)->bacOrdered();
		} else {
			$query->ordered();
		}

		$products = $query->get();
		$grouped = null;

		if ($isBrandFiltered) {
			$grouped = $products
				->filter(fn($p) => $p->bac_category)
				->groupBy('bac_category')
				->map(fn($group, $cat) => [
					'category' => $cat,
					'display_name' => Str::upper(str_replace('_', ' ', $cat)),
					'products' => $group->sortBy('order')->values(),
				])
				->values();
		}

		return view('admin.products.index', compact('products', 'brands', 'isBrandFiltered', 'grouped'));
	}

	public function create(): View
	{
		$brands = Brand::ordered()->get();

		return view('admin.products.create', array_merge(compact('brands'), $this->bacFormData()));
	}

	public function store(Request $request, AssetServer $assetServer): RedirectResponse
	{
		$data = $request->validate([
			'brand_id' => 'required|exists:brands,id',
			'bac_category' => 'nullable|string|max:100',
			'name' => 'required|string|max:255',
			'short_description' => 'nullable|string',
			'description' => 'nullable|string',
			'image_file' => 'nullable|image|max:51200',
			'file' => 'nullable|file|max:204800',
			'order' => 'nullable|integer',
			'status' => 'required|in:active,inactive',
		]);

		$data['slug'] = Str::slug($data['name']);
		$data['bac_category'] = filled($data['bac_category'] ?? null)
			? Str::slug($data['bac_category'], '_')
			: null;

		$pendingUploads = [];
		if ($request->hasFile('image_file')) {
			$upload = $assetServer->upload($request->file('image_file'));
			$data['image'] = $upload['url'];
			$pendingUploads['image'] = $upload;
		}

		if ($request->hasFile('file')) {
			$upload = $assetServer->upload($request->file('file'));
			$data['file'] = $upload['url'];
			$pendingUploads['file'] = $upload;
		}

		$product = new Product($data);
		AssetUploadObserver::setPendingUploads($product, $pendingUploads);
		$product->save();

		return redirect()
			->route('admin.products.index', ['brand_id' => $product->brand_id])
			->with('success', 'Product created.');
	}

	public function show(Product $product): View
	{
		return view('admin.products.show', compact('product'));
	}

	public function edit(Product $product): View
	{
		$brands = Brand::ordered()->get();

		return view('admin.products.edit', array_merge(compact('product', 'brands'), $this->bacFormData()));
	}

	/**
	 * BAC brand id + existing categories, shared by create and edit forms.
	 */
	private function bacFormData(): array
	{
		$bacBrand = Brand::where('slug', 'bac')->first();
		$bacCategories = $bacBrand
			? Product::where('brand_id', $bacBrand->id)
				->whereNotNull('bac_category')
				->distinct()
				->orderBy('bac_category')
				->pluck('bac_category')
			: collect();

		return compact('bacBrand', 'bacCategories');
	}

	public function update(Request $request, Product $product, AssetServer $assetServer): RedirectResponse
	{
		$data = $request->validate([
			'brand_id' => 'required|exists:brands,id',
			'bac_category' => 'nullable|string|max:100',
			'name' => 'required|string|max:255',
			'short_description' => 'nullable|string',
			'description' => 'nullable|string',
			'image_file' => 'nullable|image|max:51200',
			'file' => 'nullable|file|max:204800',
			'order' => 'nullable|integer',
			'status' => 'required|in:active,inactive',
		]);

		$data['slug'] = Str::slug($data['name']);
		if (array_key_exists('bac_category', $data)) {
			$data['bac_category'] = filled($data['bac_category'])
				? Str::slug($data['bac_category'], '_')
				: null;
		}

		$pendingUploads = [];
		if ($request->hasFile('image_file')) {
			$upload = $assetServer->upload($request->file('image_file'));
			$data['image'] = $upload['url'];
			$pendingUploads['image'] = $upload;
		}

		if ($request->hasFile('file')) {
			$upload = $assetServer->upload($request->file('file'));
			$data['file'] = $upload['url'];
			$pendingUploads['file'] = $upload;
		}

		AssetUploadObserver::setPendingUploads($product, $pendingUploads);
		$product->update($data);

		return redirect()
			->route('admin.products.index', ['brand_id' => $product->brand_id])
			->with('success', 'Product updated.');
	}

	public function inlineUpdate(Request $request, Product $product): JsonResponse
	{
		$data = $request->validate([
			'name' => 'sometimes|required|string|max:255',
			'order' => 'sometimes|required|integer',
		]);

		if (array_key_exists('name', $data)) {
			$data['slug'] = Str::slug($data['name']);
		}

		$product->update($data);

		return response()->json([
			'name' => $product->name,
			'order' => $product->order,
		]);
	}

	public function destroy(Product $product): RedirectResponse
	{
		$product->delete();
		return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
	}
}

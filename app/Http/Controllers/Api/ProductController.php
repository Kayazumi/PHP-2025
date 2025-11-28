<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\LegacyAuth;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()
            ->with('category')
            ->where('is_active', true);

        if ($search = $request->query('search')) {
            $query->where(function ($sub) use ($search) {
                $sub->where('product_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($category = $request->query('category')) {
            $query->whereHas('category', function ($sub) use ($category) {
                $sub->where('category_name', $category)
                    ->orWhere('slug', $category)
                    ->orWhere('category_id', (int) $category);
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        $products = $query
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Product $product) => $this->transformProduct($product));

        return ApiResponse::success([
            'products' => $products,
            'total' => $products->count(),
        ], 'Lấy danh sách sản phẩm thành công');
    }

    public function store(Request $request)
    {
        LegacyAuth::requireAdmin($request);

        $data = $this->validatePayload($request);

        $product = Product::create($data);

        return ApiResponse::success([
            'product' => $this->transformProduct($product->fresh('category')),
        ], 'Thêm sản phẩm thành công', 201);
    }

    public function show(Product $product)
    {
        if (!$product->is_active) {
            return ApiResponse::error('Không tìm thấy sản phẩm', 404);
        }

        return ApiResponse::success(
            $this->transformProduct($product->load('category')),
            'Lấy thông tin sản phẩm thành công'
        );
    }

    public function update(Request $request, Product $product)
    {
        LegacyAuth::requireAdmin($request);

        $data = $this->validatePayload($request, $product->getKey(), partial: true);

        $product->fill($data)->save();

        return ApiResponse::success([
            'product' => $this->transformProduct($product->fresh('category')),
        ], 'Cập nhật sản phẩm thành công');
    }

    public function destroy(Request $request, Product $product)
    {
        LegacyAuth::requireAdmin($request);

        $product->forceFill(['is_active' => false])->save();

        return ApiResponse::success(null, 'Xóa sản phẩm thành công');
    }

    private function validatePayload(Request $request, ?int $productId = null, bool $partial = false): array
    {
        $rules = [
            'product_name' => $partial ? ['sometimes', 'string', 'max:200'] : ['required', 'string', 'max:200'],
            'category_id' => ['nullable'],
            'description' => ['nullable', 'string'],
            'price' => $partial ? ['sometimes', 'numeric', 'min:0'] : ['required', 'numeric', 'min:0'],
            'original_price' => ['nullable', 'numeric', 'min:0'],
            'quantity' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', Rule::in(['available', 'out_of_stock', 'discontinued'])],
            'image_url' => ['nullable', 'string', 'max:255'],
            'short_intro' => ['nullable', 'string'],
            'short_paragraph' => ['nullable', 'string'],
            'structure' => ['nullable', 'string'],
            'usage' => ['nullable', 'string'],
            'bonus' => ['nullable', 'string'],
            'is_featured' => ['nullable', 'boolean'],
            'is_new' => ['nullable', 'boolean'],
        ];

        $data = $request->validate($rules);

        if ($request->filled('category_id')) {
            $data['category_id'] = $this->resolveCategoryId($request->input('category_id'));
        }

        return $data;
    }

    private function resolveCategoryId(string|int $input): ?int
    {
        if (is_numeric($input)) {
            return (int) $input;
        }

        $category = Category::where('category_name', $input)
            ->orWhere('slug', $input)
            ->first();

        return $category?->getKey();
    }

    private function transformProduct(Product $product): array
    {
        return [
            'product_id' => $product->getKey(),
            'product_name' => $product->product_name,
            'category_id' => $product->category_id,
            'category_name' => optional($product->category)->category_name,
            'description' => $product->description,
            'price' => $product->price,
            'original_price' => $product->original_price,
            'quantity' => $product->quantity,
            'status' => $product->status,
            'image_url' => $product->image_url,
            'short_intro' => $product->short_intro,
            'short_paragraph' => $product->short_paragraph,
            'structure' => $product->structure,
            'product_usage' => $product->usage,
            'bonus' => $product->bonus,
            'is_featured' => (bool) $product->is_featured,
            'views' => $product->views,
            'sold_count' => $product->sold_count,
            'created_at' => $product->created_at?->toDateTimeString(),
            'updated_at' => $product->updated_at?->toDateTimeString(),
        ];
    }
}

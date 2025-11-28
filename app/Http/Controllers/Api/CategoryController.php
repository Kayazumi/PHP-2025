<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('display_order')
            ->get([
                'category_id as id',
                'category_name as name',
                'slug',
                'description',
            ]);

        return ApiResponse::success([
            'categories' => $categories,
            'total' => $categories->count(),
        ], 'Lấy danh sách danh mục thành công');
    }
}

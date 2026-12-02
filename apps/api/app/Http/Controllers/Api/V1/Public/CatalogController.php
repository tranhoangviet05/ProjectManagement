<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Http\Controllers\Controller;
use App\Models\BusinessType;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Http\JsonResponse;

class CatalogController extends Controller
{
    /**
     * Lấy danh sách danh mục dịch vụ du lịch (hỗ trợ lọc theo ?type=hotel|homestay|tour|vehicle|train).
     */
    public function categories(Request $request): JsonResponse
    {
        $type = trim((string) $request->query('type', ''));

        $query = Category::query()->orderBy('id');

        if ($type !== '') {
            $query->where(function ($sub) use ($type) {
                $sub->whereJsonContains('applicable_types', $type)
                    ->orWhereJsonLength('applicable_types', 0);
            });
        }

        return response()->json([
            'success' => true,
            'data' => $query->get(),
        ]);
    }

    /**
     * Lấy danh sách địa điểm du lịch.
     */
    public function locations(): JsonResponse
    {
        $locations = Location::query()
            ->orderByDesc('is_popular')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $locations,
        ]);
    }

    /**
     * Lấy danh sách loại hình kinh doanh của Đối tác (Provider).
     */
    public function businessTypes(): JsonResponse
    {
        $businessTypes = BusinessType::query()
            ->orderBy('type')
            ->orderBy('id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $businessTypes,
        ]);
    }
}

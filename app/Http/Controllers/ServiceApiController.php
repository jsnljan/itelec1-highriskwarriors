<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::with('category')->where('is_active', true);

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $services = $query->orderBy('name')->get()->map(function ($service) {
            return [
                'id' => $service->id,
                'name' => $service->name,
                'description' => $service->description,
                'category' => $service->category->name,
                'min_price' => (float) $service->min_price,
                'max_price' => (float) $service->max_price,
            ];
        });

        return response()->json([
            'count' => $services->count(),
            'data' => $services,
        ]);
    }
}

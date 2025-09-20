<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ReviewController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Review::all());
    }

    // ルートモデルバインディングで {review} を自動解決
    public function show(Review $review): JsonResponse
    {
        return response()->json($review);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'user_name'     => 'required|string|max:255',
            'comment'       => 'required|string',
            'rating'        => 'required|integer|min:1|max:5',
        ]);

        $review = Review::create($data);
        return response()->json($review, 201);
    }

    public function update(Request $request, Review $review): JsonResponse
    {
        $data = $request->validate([
            'user_name' => 'sometimes|string|max:255',
            'comment'   => 'sometimes|string',
            'rating'    => 'sometimes|integer|min:1|max:5',
        ]);

        $review->update($data);
        return response()->json($review);
    }

    public function destroy(Review $review): JsonResponse
    {
        $review->delete();
        return response()->json(null, 204);
    }
}

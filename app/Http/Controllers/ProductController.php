<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\SellerNotFoundException;
use App\Http\Requests\Product\BulkInsertRequest;
use App\Http\Requests\Product\SetDataRequest;
use App\Http\Requests\Product\UpdateDataBulkRequest;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
    ) {}

    public function setData(SetDataRequest $request): JsonResponse
    {
        $product = $this->productService->create($request->validated());

        return response()->json([
            'success' => true,
            'data' => $product,
        ], Response::HTTP_CREATED);
    }

    public function getData(int $id): JsonResponse
    {
        try {
            $products = $this->productService->getBySellerIdWithLargeDisplay($id);
        } catch (SellerNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], Response::HTTP_NOT_FOUND);
        }

        if ($products->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => "Seller id {$id} has no products with display size > 5.",
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    public function updateDataBulk(UpdateDataBulkRequest $request): JsonResponse
    {
        $affected = $this->productService->updateCostByIds(
            $request->validated('ids'),
            (float) $request->validated('cost'),
        );

        return response()->json([
            'success' => true,
            'message' => "{$affected} product(s) updated successfully.",
            'affected' => $affected,
        ]);
    }

    public function bulkInsert(BulkInsertRequest $request): JsonResponse
    {
        $products = $request->validated('products');
        $this->productService->bulkInsert($products);

        return response()->json([
            'success' => true,
            'message' => count($products) . ' product(s) inserted successfully.',
        ], Response::HTTP_CREATED);
    }
}

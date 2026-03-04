<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Seller\SetDataRequest;
use App\Services\SellerService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class SellerController extends Controller
{
    public function __construct(
        private readonly SellerService $sellerService,
    ) {}

    public function setData(SetDataRequest $request): JsonResponse
    {
        $seller = $this->sellerService->create($request->validated('seller_name'));

        return response()->json([
            'success' => true,
            'data' => $seller,
        ], Response::HTTP_CREATED);
    }
}
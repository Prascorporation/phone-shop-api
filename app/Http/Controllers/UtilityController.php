<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\ParserService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class UtilityController extends Controller
{
    public function __construct(
        private readonly ParserService $parserService,
    ) {}

    public function parser(): JsonResponse
    {
        try {
            $images = $this->parserService->fetchPromotionImages();

            return response()->json([
                'success' => true,
                'count' => count($images),
                'images' => $images,
            ]);
        } catch (\RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], Response::HTTP_BAD_GATEWAY);
        }
    }
}
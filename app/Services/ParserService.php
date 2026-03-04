<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Symfony\Component\DomCrawler\Crawler;

class ParserService
{
    private const PROMOTIONS_URL = 'https://rozetka.com.ua/ua/news-articles-promotions/promotions/';
    private const IMAGE_LIMIT = 8;
    private const REQUEST_TIMEOUT = 15;

    public function fetchPromotionImages(): array
    {
        $response = Http::withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Accept-Language' => 'uk-UA,uk;q=0.9',
        ])->timeout(self::REQUEST_TIMEOUT)->get(self::PROMOTIONS_URL);

        if (!$response->successful()) {
            throw new \RuntimeException('Failed to fetch promotions page. Status: ' . $response->status());
        }

        return $this->extractImages($response->body());
    }

    private function extractImages(string $html): array
    {
        $crawler = new Crawler($html);

        $srcs = $crawler->filter('img')->each(
            static fn(Crawler $node): ?string => $node->attr('src')
                ?? $node->attr('data-src')
                ?? $node->attr('data-lazy-src')
        );

        $unique = array_values(array_unique(array_filter(
            $srcs,
            static fn(?string $src): bool => $src !== null
                && str_starts_with($src, 'http')
                && str_contains($src, '/promotions/catalog_image_ua/'),
        )));

        return array_slice($unique, 0, self::IMAGE_LIMIT);
    }
}

<?php

namespace App\Support;

/**
 * Read-only access to the fictional catalogue defined in app/Data/catalog.php.
 */
class Catalog
{
    /**
     * @var array{categories: array<int, array<string, string>>, products: array<int, array<string, mixed>>}|null
     */
    private static ?array $data = null;

    /**
     * @return array{categories: array<int, array<string, string>>, products: array<int, array<string, mixed>>}
     */
    public static function data(): array
    {
        if (self::$data === null) {
            /** @var array{categories: array<int, array<string, string>>, products: array<int, array<string, mixed>>} $data */
            $data = require app_path('Data/catalog.php');
            self::$data = $data;
        }

        return self::$data;
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function categories(): array
    {
        return self::data()['categories'];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function products(): array
    {
        return self::data()['products'];
    }

    /**
     * Filter pills: "Tutti" followed by every category.
     *
     * @return array<int, array{id: string, label: string}>
     */
    public static function filters(): array
    {
        $filters = [['id' => 'all', 'label' => 'Tutti']];

        foreach (self::categories() as $category) {
            $filters[] = ['id' => $category['id'], 'label' => $category['label']];
        }

        return $filters;
    }

    /**
     * @return array<string, string>
     */
    public static function categoryLabels(): array
    {
        $labels = [];

        foreach (self::categories() as $category) {
            $labels[$category['id']] = $category['label'];
        }

        return $labels;
    }

    /**
     * Product count per filter id, including the "all" total.
     *
     * @return array<string, int>
     */
    public static function categoryCounts(): array
    {
        $counts = ['all' => count(self::products())];

        foreach (self::categories() as $category) {
            $counts[$category['id']] = count(array_filter(
                self::products(),
                static fn (array $product): bool => $product['category'] === $category['id']
            ));
        }

        return $counts;
    }

    /**
     * First product flagged as featured, used by the hero preview card.
     *
     * @return array<string, mixed>|null
     */
    public static function featured(): ?array
    {
        foreach (self::products() as $product) {
            if (! empty($product['featured'])) {
                return $product;
            }
        }

        return null;
    }
}

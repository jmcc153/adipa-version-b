<?php

namespace App\Http\Controllers;

use App\Support\Catalog;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Render the catalogue landing page.
     *
     * All product data comes from app/Data/catalog.php through the Catalog
     * support class, so the Blade views never hard-code product content.
     */
    public function __invoke(): View
    {
        return view('home', [
            'products' => Catalog::products(),
            'categories' => Catalog::categories(),
            'filters' => Catalog::filters(),
            'categoryCounts' => Catalog::categoryCounts(),
            'categoryLabels' => Catalog::categoryLabels(),
            'featured' => Catalog::featured(),
            'navigation' => require app_path('Data/navigation.php'),
        ]);
    }
}

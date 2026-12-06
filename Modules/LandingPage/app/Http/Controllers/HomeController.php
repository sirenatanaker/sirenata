<?php

namespace Modules\LandingPage\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\LandingPage\Services\LandingPageService;

class HomeController extends Controller
{
    public function __construct(
        private LandingPageService $landingPageService
    ) {}

    /**
     * Display the landing page with dynamic statistics.
     */
    public function index(): View
    {
        $data = $this->landingPageService->getLandingPageData();

        return view('landingpage::index', $data);
    }

    /**
     * Display dedicated news listing page with division filter & search.
     */
    public function newsIndex(Request $request): View
    {
        $activeCategory = trim((string) $request->query('kategori', ''));
        $search = trim((string) $request->query('q', ''));
        $page = max(1, (int) $request->query('page', 1));

        $categories = $this->landingPageService->getNewsCategories();
        if (! in_array($activeCategory, $categories, true)) {
            $activeCategory = '';
        }

        $news = $this->landingPageService->getPaginatedNews(
            category: $activeCategory !== '' ? $activeCategory : null,
            search: $search !== '' ? $search : null,
            perPage: 6,
            page: $page
        );

        return view('landingpage::news.index', [
            'news'           => $news,
            'categories'     => $categories,
            'categoryCounts' => $this->landingPageService->getNewsCategoryCounts(),
            'popularNews'    => $this->landingPageService->getPopularNews(5),
            'activeCategory' => $activeCategory,
            'search'         => $search,
            'totalAllNews'   => $this->landingPageService->getAllNews()->count(),
        ]);
    }

    /**
     * Display dedicated news detail page.
     */
    public function newsShow(string $slug): View
    {
        $detail = $this->landingPageService->getNewsDetail($slug);

        if (! $detail) {
            abort(404);
        }

        return view('landingpage::news.show', $detail);
    }
}

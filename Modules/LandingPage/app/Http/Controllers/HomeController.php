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
     * Display dedicated news listing page with division, author, tag filter & search.
     */
    public function newsIndex(Request $request): View
    {
        $activeCategory = trim((string) $request->query('kategori', ''));
        $activeAuthor = trim((string) $request->query('author', ''));
        $activeTag = trim((string) $request->query('tag', ''));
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
            page: $page,
            author: $activeAuthor !== '' ? $activeAuthor : null,
            tag: $activeTag !== '' ? $activeTag : null
        );

        return view('landingpage::news.index', [
            'news'           => $news,
            'categories'     => $categories,
            'categoryCounts' => $this->landingPageService->getNewsCategoryCounts(),
            'popularNews'    => $this->landingPageService->getPopularNews(5),
            'activeCategory' => $activeCategory,
            'activeAuthor'   => $activeAuthor,
            'activeTag'      => $activeTag,
            'search'         => $search,
            'totalAllNews'   => $this->landingPageService->getAllNews()->count(),
        ]);
    }

    /**
     * Display dedicated news detail page (supports Super Admin draft preview via ?preview=1).
     */
    public function newsShow(Request $request, string $slug): View
    {
        $allowDraftPreview = $request->boolean('preview')
            && $request->user()
            && $request->user()->hasRole('super-admin');

        $detail = $this->landingPageService->getNewsDetail($slug, $allowDraftPreview);

        if (! $detail) {
            abort(404);
        }

        return view('landingpage::news.show', $detail);
    }

    /**
     * Display dedicated gallery page (inspired by website-sekolah reference).
     */
    public function galleryIndex(Request $request): View
    {
        $category = trim((string) $request->query('kategori', 'semua'));
        $sort = trim((string) $request->query('urut', 'terbaru'));
        if (! in_array($sort, ['terbaru', 'terpopuler'], true)) {
            $sort = 'terbaru';
        }

        $data = $this->landingPageService->getGalleryPageData(
            categorySlug: $category !== '' ? $category : 'semua',
            sort: $sort
        );

        return view('landingpage::gallery.index', $data);
    }
}

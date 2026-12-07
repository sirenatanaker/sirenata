<?php

namespace Modules\LandingPage\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\LandingPage\Models\LandingNews;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $query = LandingNews::with(['creator', 'updater'])
            ->orderByRaw("CASE WHEN status = 'draft' THEN 0 ELSE 1 END")
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        if ($request->filled('status') && in_array($request->status, [LandingNews::STATUS_DRAFT, LandingNews::STATUS_PUBLISHED], true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $term = '%' . trim((string) $request->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('author_name', 'like', $term)
                    ->orWhere('category', 'like', $term)
                    ->orWhere('tags', 'like', $term);
            });
        }

        $news = $query->paginate((int) $request->get('per_page', 10))->withQueryString();

        $categories = $this->availableCategories();
        $counts = [
            'all'       => LandingNews::count(),
            'draft'     => LandingNews::draft()->count(),
            'published' => LandingNews::published()->count(),
        ];

        return view('landingpage::admin.news.index', compact('news', 'categories', 'counts'));
    }

    public function create(): View
    {
        $news = new LandingNews([
            'status'       => LandingNews::STATUS_DRAFT,
            'published_at' => now()->toDateString(),
            'author_name'  => Auth::user()?->name ?? 'Pusrenaker · SIRENATA',
        ]);
        $categories = $this->availableCategories();
        $isEdit = false;

        return view('landingpage::admin.news.form', compact('news', 'categories', 'isEdit'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateNews($request);

        $status = $request->input('submit_action') === LandingNews::STATUS_PUBLISHED
            ? LandingNews::STATUS_PUBLISHED
            : ($validated['status'] ?? LandingNews::STATUS_DRAFT);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('landing-news', 'public');
        }

        $cleanContent = $this->sanitizeHtml($validated['content']);

        LandingNews::create([
            'title'        => $validated['title'],
            'slug'         => LandingNews::generateUniqueSlug($validated['slug'] ?: $validated['title']),
            'category'     => trim($validated['category']),
            'author_name'  => trim((string) ($validated['author_name'] ?? '')) ?: (Auth::user()?->name ?? 'Pusrenaker · SIRENATA'),
            'excerpt'      => filled($validated['excerpt'] ?? null) ? trim((string) $validated['excerpt']) : null,
            'content'      => $cleanContent,
            'tags'         => filled($validated['tags'] ?? null) ? trim((string) $validated['tags']) : null,
            'image_path'   => $imagePath,
            'status'       => $status,
            'published_at' => $validated['published_at'],
            'created_by'   => Auth::id(),
            'updated_by'   => Auth::id(),
        ]);

        ToastMagic::success(
            $status === LandingNews::STATUS_PUBLISHED
                ? 'Berita berhasil disimpan dan dipublikasikan!'
                : 'Berita berhasil disimpan sebagai Draft!'
        );

        return redirect()->route('super-admin.news.index');
    }

    public function edit(LandingNews $news): View
    {
        $categories = $this->availableCategories();
        $isEdit = true;

        return view('landingpage::admin.news.form', compact('news', 'categories', 'isEdit'));
    }

    public function update(Request $request, LandingNews $news): RedirectResponse
    {
        $validated = $this->validateNews($request, $news->id);

        $status = in_array($request->input('submit_action'), [LandingNews::STATUS_DRAFT, LandingNews::STATUS_PUBLISHED], true)
            ? $request->input('submit_action')
            : ($validated['status'] ?? $news->status);

        $imagePath = $news->image_path;
        if ($request->boolean('remove_image') && $imagePath) {
            $this->deleteStoredFile($imagePath);
            $imagePath = null;
        }
        if ($request->hasFile('image')) {
            if ($imagePath) {
                $this->deleteStoredFile($imagePath);
            }
            $imagePath = $request->file('image')->store('landing-news', 'public');
        }

        $slugSource = filled($validated['slug'] ?? null) ? $validated['slug'] : $validated['title'];

        $news->update([
            'title'        => $validated['title'],
            'slug'         => LandingNews::generateUniqueSlug($slugSource, $news->id),
            'category'     => trim($validated['category']),
            'author_name'  => trim((string) ($validated['author_name'] ?? '')) ?: (Auth::user()?->name ?? 'Pusrenaker · SIRENATA'),
            'excerpt'      => filled($validated['excerpt'] ?? null) ? trim((string) $validated['excerpt']) : null,
            'content'      => $this->sanitizeHtml($validated['content']),
            'tags'         => filled($validated['tags'] ?? null) ? trim((string) $validated['tags']) : null,
            'image_path'   => $imagePath,
            'status'       => $status,
            'published_at' => $validated['published_at'],
            'updated_by'   => Auth::id(),
        ]);

        ToastMagic::success(
            $status === LandingNews::STATUS_PUBLISHED
                ? 'Berita berhasil diperbarui dan dipublikasikan!'
                : 'Berita berhasil diperbarui sebagai Draft!'
        );

        return redirect()->route('super-admin.news.index');
    }

    public function toggleStatus(LandingNews $news): RedirectResponse
    {
        $nextStatus = $news->isPublished()
            ? LandingNews::STATUS_DRAFT
            : LandingNews::STATUS_PUBLISHED;

        $news->update([
            'status'       => $nextStatus,
            'published_at' => $news->published_at ?? now()->toDateString(),
            'updated_by'   => Auth::id(),
        ]);

        ToastMagic::success(
            $nextStatus === LandingNews::STATUS_PUBLISHED
                ? 'Berita berhasil dipublikasikan ke halaman depan!'
                : 'Berita dikembalikan ke Draft.'
        );

        return back();
    }

    public function uploadEditorImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
        ]);

        $path = $request->file('image')->store('landing-news/content', 'public');

        return response()->json([
            'url' => asset('storage/' . $path),
        ]);
    }

    public function destroy(LandingNews $news): RedirectResponse
    {
        if ($news->image_path) {
            $this->deleteStoredFile($news->image_path);
        }

        $news->delete();

        ToastMagic::success('Berita berhasil dihapus!');

        return redirect()->route('super-admin.news.index');
    }

    private function validateNews(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title'        => 'required|string|max:255',
            'slug'         => ['nullable', 'string', 'max:255', Rule::unique('landing_news', 'slug')->ignore($ignoreId)],
            'category'     => 'required|string|max:100',
            'author_name'  => 'nullable|string|max:120',
            'excerpt'      => 'nullable|string|max:600',
            'content'      => 'required|string',
            'tags'         => 'nullable|string|max:255',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'status'       => ['nullable', Rule::in([LandingNews::STATUS_DRAFT, LandingNews::STATUS_PUBLISHED])],
            'published_at' => 'required|date',
        ], [
            'title.required'        => 'Judul berita wajib diisi.',
            'category.required'     => 'Kategori berita wajib dipilih atau diisi.',
            'content.required'      => 'Isi berita wajib diisi.',
            'published_at.required' => 'Tanggal berita wajib diisi.',
            'image.image'           => 'File sampul harus berupa gambar.',
            'image.max'             => 'Ukuran gambar sampul maksimal 4 MB.',
        ]);
    }

    private function availableCategories(): array
    {
        $dbCategories = LandingNews::query()
            ->select('category')
            ->distinct()
            ->pluck('category')
            ->filter()
            ->all();

        return array_values(array_unique(array_merge(LandingNews::DEFAULT_CATEGORIES, $dbCategories)));
    }

    private function sanitizeHtml(string $html): string
    {
        // Strip script/iframe/object/embed tags and inline JS event handlers while preserving rich Quill formatting
        $html = preg_replace('#<(script|iframe|object|embed|style)[^>]*>.*?</\1>#is', '', $html) ?? $html;
        $html = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html) ?? $html;
        $html = preg_replace('/href\s*=\s*(["\'])\s*javascript:[^"\']*\1/i', 'href="#"', $html) ?? $html;

        return trim($html);
    }

    private function deleteStoredFile(string $path): void
    {
        $clean = ltrim($path, '/');
        if (Str::startsWith($clean, 'landing-news/') && Storage::disk('public')->exists($clean)) {
            Storage::disk('public')->delete($clean);
        }
    }
}

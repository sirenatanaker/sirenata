<?php

namespace Modules\LandingPage\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\LandingPage\Models\LandingGalleryItem;
use Modules\LandingPage\Models\LandingGalleryVideo;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $video = LandingGalleryVideo::query()
            ->orderByDesc('is_active')
            ->latest('id')
            ->first();

        $query = LandingGalleryItem::with('creator')
            ->orderByRaw("CASE WHEN status = 'draft' THEN 0 ELSE 1 END")
            ->orderByDesc('taken_at')
            ->orderByDesc('id');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status') && in_array($request->status, [LandingGalleryItem::STATUS_DRAFT, LandingGalleryItem::STATUS_PUBLISHED], true)) {
            $query->where('status', $request->status);
        }

        $photos = $query->paginate((int) $request->get('per_page', 12))->withQueryString();

        $categories = $this->availableCategories();
        $aspectOptions = LandingGalleryItem::ASPECT_OPTIONS;

        $counts = [
            'all'       => LandingGalleryItem::count(),
            'draft'     => LandingGalleryItem::where('status', LandingGalleryItem::STATUS_DRAFT)->count(),
            'published' => LandingGalleryItem::published()->count(),
        ];

        return view('landingpage::admin.gallery.index', compact(
            'video',
            'photos',
            'categories',
            'aspectOptions',
            'counts'
        ));
    }

    public function updateVideo(Request $request): RedirectResponse
    {
        $video = LandingGalleryVideo::query()->orderByDesc('is_active')->latest('id')->first();

        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string|max:600',
            'video_file'     => [$video ? 'nullable' : 'required', 'file', 'mimetypes:video/mp4,video/webm,video/quicktime', 'max:51200'],
            'thumbnail_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'title.required'         => 'Judul video utama wajib diisi.',
            'video_file.required'    => 'File video wajib diunggah.',
            'video_file.mimetypes'   => 'Format video harus MP4, WEBM, atau MOV.',
            'video_file.max'         => 'Ukuran video maksimal 50 MB.',
            'thumbnail_file.image'   => 'Thumbnail harus berupa gambar (JPG, PNG, atau WEBP).',
            'thumbnail_file.max'     => 'Ukuran thumbnail maksimal 5 MB.',
        ]);

        $videoPath = $video?->video_path ?? 'images/contoh_video.mp4';
        if ($request->hasFile('video_file')) {
            if ($video?->video_path) {
                $this->deleteStoredFile($video->video_path, 'landing-gallery/videos/');
            }
            $videoPath = $request->file('video_file')->store('landing-gallery/videos', 'public');
        }

        $thumbnailPath = $video?->thumbnail_path;
        if ($request->hasFile('thumbnail_file')) {
            if ($video?->thumbnail_path) {
                $this->deleteStoredFile($video->thumbnail_path, 'landing-gallery/thumbnails/');
            }
            $thumbnailPath = $request->file('thumbnail_file')->store('landing-gallery/thumbnails', 'public');
        }

        if ($video) {
            $video->update([
                'title'          => $validated['title'],
                'description'    => filled($validated['description'] ?? null) ? trim((string) $validated['description']) : null,
                'video_path'     => $videoPath,
                'thumbnail_path' => $thumbnailPath,
                'is_active'      => true,
                'updated_by'     => Auth::id(),
            ]);
        } else {
            LandingGalleryVideo::create([
                'title'          => $validated['title'],
                'description'    => filled($validated['description'] ?? null) ? trim((string) $validated['description']) : null,
                'video_path'     => $videoPath,
                'thumbnail_path' => $thumbnailPath,
                'is_active'      => true,
                'updated_by'     => Auth::id(),
            ]);
        }

        ToastMagic::success('Video utama galeri berhasil diperbarui!');

        return redirect()->route('super-admin.gallery.index');
    }

    public function storePhoto(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => 'required|string|max:100',
            'aspect'   => ['nullable', Rule::in(array_keys(LandingGalleryItem::ASPECT_OPTIONS))],
            'status'   => ['required', Rule::in([LandingGalleryItem::STATUS_DRAFT, LandingGalleryItem::STATUS_PUBLISHED])],
            'taken_at' => 'required|date',
            'photos'   => 'required|array|min:1|max:20',
            'photos.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'category.required' => 'Kategori foto wajib diisi.',
            'taken_at.required' => 'Tanggal foto wajib diisi.',
            'photos.required'   => 'Minimal pilih 1 file foto.',
            'photos.*.image'    => 'Setiap file harus berupa gambar (JPG/PNG/WEBP).',
            'photos.*.max'      => 'Ukuran setiap foto maksimal 5 MB.',
        ]);

        $aspectCycle = array_keys(LandingGalleryItem::ASPECT_OPTIONS);
        $uploaded = 0;

        foreach ($request->file('photos', []) as $idx => $file) {
            $path = $file->store('landing-gallery/photos', 'public');
            $aspect = filled($validated['aspect'] ?? null)
                ? $validated['aspect']
                : $aspectCycle[$idx % count($aspectCycle)];

            LandingGalleryItem::create([
                'category'      => trim($validated['category']),
                'category_slug' => Str::slug($validated['category']),
                'image_path'    => $path,
                'aspect'        => $aspect,
                'status'        => $validated['status'],
                'taken_at'      => $validated['taken_at'],
                'likes'         => 0,
                'created_by'    => Auth::id(),
            ]);
            $uploaded++;
        }

        ToastMagic::success($uploaded . ' foto berhasil diunggah ke galeri!');

        return redirect()->route('super-admin.gallery.index');
    }

    public function updatePhoto(Request $request, LandingGalleryItem $photo): RedirectResponse
    {
        $validated = $request->validate([
            'category' => 'required|string|max:100',
            'aspect'   => ['required', Rule::in(array_keys(LandingGalleryItem::ASPECT_OPTIONS))],
            'status'   => ['required', Rule::in([LandingGalleryItem::STATUS_DRAFT, LandingGalleryItem::STATUS_PUBLISHED])],
            'taken_at' => 'required|date',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $imagePath = $photo->image_path;
        if ($request->hasFile('image')) {
            $this->deleteStoredFile($imagePath, 'landing-gallery/photos/');
            $imagePath = $request->file('image')->store('landing-gallery/photos', 'public');
        }

        $photo->update([
            'category'      => trim($validated['category']),
            'category_slug' => Str::slug($validated['category']),
            'image_path'    => $imagePath,
            'aspect'        => $validated['aspect'],
            'status'        => $validated['status'],
            'taken_at'      => $validated['taken_at'],
        ]);

        ToastMagic::success('Data foto galeri berhasil diperbarui!');

        return redirect()->route('super-admin.gallery.index');
    }

    public function togglePhotoStatus(LandingGalleryItem $photo): RedirectResponse
    {
        $nextStatus = $photo->isPublished()
            ? LandingGalleryItem::STATUS_DRAFT
            : LandingGalleryItem::STATUS_PUBLISHED;

        $photo->update(['status' => $nextStatus]);

        ToastMagic::success(
            $nextStatus === LandingGalleryItem::STATUS_PUBLISHED
                ? 'Foto berhasil dipublikasikan ke galeri!'
                : 'Foto dikembalikan ke Draft.'
        );

        return back();
    }

    public function destroyPhoto(LandingGalleryItem $photo): RedirectResponse
    {
        $this->deleteStoredFile($photo->image_path, 'landing-gallery/photos/');
        $photo->delete();

        ToastMagic::success('Foto galeri berhasil dihapus!');

        return redirect()->route('super-admin.gallery.index');
    }

    private function availableCategories(): array
    {
        $dbCategories = LandingGalleryItem::query()
            ->select('category')
            ->distinct()
            ->pluck('category')
            ->filter()
            ->all();

        return array_values(array_unique(array_merge(LandingGalleryItem::DEFAULT_CATEGORIES, $dbCategories)));
    }

    private function deleteStoredFile(?string $path, string $allowedPrefix): void
    {
        $clean = ltrim((string) $path, '/');
        if ($clean !== '' && Str::startsWith($clean, $allowedPrefix) && Storage::disk('public')->exists($clean)) {
            Storage::disk('public')->delete($clean);
        }
    }
}

<?php

namespace Modules\LMS\Services;

use App\Support\SmartCache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\LMS\Models\Course;
use Modules\LMS\Models\CourseSection;

class CourseSectionService
{
    /**
     * Menyimpan data Course Section langsung ke database Monolith
     */
    public function storeCourseSection(array $data): array
    {
        try {
            // 1. Cari course berdasarkan slug
            $course = Course::where('slug', $data['slug'])->first();

            if (!$course) {
                return [
                    'success' => false,
                    'message' => 'Course tidak ditemukan di database.',
                ];
            }

            // 2. Tentukan posisi/urutan bagian (opsional tapi disarankan agar rapi)
            $maxPosition = CourseSection::where('course_id', $course->id)->max('position') ?? 0;

            // 3. Simpan langsung ke database melalui model
            $section = CourseSection::create([
                'course_id'   => $course->id,
                'name'        => $data['name'],
                'description' => $data['description'] ?? null,
                'position'    => $maxPosition + 1, // Agar bagian baru selalu ada di urutan bawah
            ]);

            return [
                'success' => true,
                'message' => 'Bagian materi berhasil ditambahkan',
                'data'    => $section,
            ];
        } catch (\Exception $e) {
            Log::error('CourseSectionService::storeCourseSection error', [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'Terjadi kesalahan sistem saat menyimpan data: ' . $e->getMessage(),
                'data'    => [],
            ];
        }
    }

    /**
     * Menghapus data Course Section dari database Monolith
     */
    public function deleteCourseSection(string|int $id): array
    {
        try {
            $section = CourseSection::find($id);

            if (!$section) {
                return [
                    'success' => false,
                    'message' => 'Bagian (Section) tidak ditemukan.',
                ];
            }

            // Hapus section (Relasi ke contents dan post_tests sebaiknya diatur cascade di level database/model)
            $section->delete();

            return [
                'success' => true,
                'message' => 'Bagian materi berhasil dihapus',
            ];
        } catch (\Exception $e) {
            Log::error('CourseSectionService::deleteCourseSection error', [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'Terjadi kesalahan sistem saat menghapus data: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Mengatur ulang urutan beberapa agenda (CourseSection) sekaligus secara atomik.
     *
     * @param  array<int, string>  $orderedIds
     */
    public function reorderCourseSections(string $courseSlug, array $orderedIds): array
    {
        try {
            $course = Course::where('slug', $courseSlug)->first();

            if (! $course) {
                return [
                    'success' => false,
                    'message' => 'Course tidak ditemukan di database.',
                ];
            }

            $validIds = CourseSection::where('course_id', $course->id)
                ->pluck('id')
                ->map(fn ($id) => (string) $id)
                ->all();

            $filteredIds = array_values(array_unique(array_filter(
                array_map('strval', $orderedIds),
                fn (string $id) => in_array($id, $validIds, true)
            )));

            // Pastikan agenda yang tidak ikut terkirim tetap dipertahankan di urutan akhir
            $remainingIds = array_values(array_diff($validIds, $filteredIds));
            $finalOrder = array_merge($filteredIds, $remainingIds);

            if (empty($finalOrder)) {
                return [
                    'success' => false,
                    'message' => 'Daftar urutan agenda tidak valid.',
                ];
            }

            DB::transaction(function () use ($course, $finalOrder) {
                foreach ($finalOrder as $index => $sectionId) {
                    CourseSection::where('course_id', $course->id)
                        ->where('id', $sectionId)
                        ->update(['position' => $index + 1]);
                }
            });

            if (class_exists(SmartCache::class)) {
                SmartCache::invalidate([
                    SmartCache::DOMAIN_LMS_COURSES,
                    SmartCache::DOMAIN_LMS_EVENTS,
                ]);
            }

            return [
                'success' => true,
                'message' => 'Urutan agenda berhasil diperbarui.',
            ];
        } catch (\Exception $e) {
            Log::error('CourseSectionService::reorderCourseSections error', [
                'course_slug' => $courseSlug,
                'error'       => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'Gagal memperbarui urutan agenda: ' . $e->getMessage(),
            ];
        }
    }
}
<?php

namespace Modules\LMS\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Support\SmartCache;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Modules\LMS\Models\BimtekEvent;
use Modules\LMS\Models\BimtekEvaluationAnswer;
use Modules\LMS\Models\BimtekEvaluationQuestion;
use Modules\LMS\Models\BimtekInstructorEvaluation;
use Modules\LMS\Models\Course;
use Modules\LMS\Models\CourseSection;
use Modules\LMS\Models\PostTest;
use Modules\LMS\Models\PostTestResult;
use Modules\LMS\Models\SectionContent;
use Modules\LMS\Models\SectionZoomProof;
use Modules\LMS\Models\StudentContentProgress;
use Modules\LMS\Services\Api\CourseProgressService;
use Modules\LMS\Services\CertificateService;
use Modules\LMS\Services\CourseService;
use Modules\LMS\Services\Grading\DocumentExtractorService;
use Modules\LMS\Services\Grading\ExcelGraderService;
use Modules\LMS\Services\Grading\TextPreprocessorService;
use Modules\LMS\Services\PostTestService;

class CourseController extends Controller
{
    public const IN_PROGRESS = 'in_progress';
    public const COMPLETED = 'completed';

    public function __construct(
        private CourseService $courseService,
        private CertificateService $certificateService,
        private CourseProgressService $courseProgressService,
        private PostTestService $postTestService,
        private DocumentExtractorService $documentExtractor,
        private TextPreprocessorService $textPreprocessor,
        private ExcelGraderService $excelGrader,
    ) {}

    private function userLmsDomains(?string $userId = null): array
    {
        return [
            SmartCache::DOMAIN_LMS_EVENTS,
            SmartCache::DOMAIN_LMS_COURSES,
            SmartCache::DOMAIN_LMS_SUBMISSIONS,
            SmartCache::userDomain($userId ?? auth()->id()),
        ];
    }

    private function cachedMyCourses(Request $request, string $tab): array
    {
        $page = max(1, (int) $request->get('page', 1));
        $perPage = (int) $request->get('row_per_page', 10);
        $userId = (string) auth()->id();

        return SmartCache::remember(
            $this->userLmsDomains($userId),
            "user_my_courses:{$userId}:tab={$tab}:p={$page}:pp={$perPage}",
            180,
            fn () => $this->courseService->myCourses(
                page: $page,
                perPage: $perPage,
                tab: $tab,
            )
        );
    }

    private function myCourseResponse(Request $request, string $tab, string $viewName): View|JsonResponse
    {
        $result = $this->cachedMyCourses($request, $tab);
        $currentPage = (int) ($result['meta']['current_page'] ?? 1);
        $lastPage = (int) ($result['meta']['last_page'] ?? 1);
        $hasMore = $currentPage < $lastPage;
        $nextPage = $hasMore ? $currentPage + 1 : null;

        if ($request->boolean('partial')) {
            $html = view('lms::user.course.partials.course-cards', [
                'courses' => $result['data'],
            ])->render();

            return response()->json([
                'html'     => $html,
                'hasMore'  => $hasMore,
                'nextPage' => $nextPage,
            ]);
        }

        return view($viewName, [
            'courses'  => $result['data'],
            'meta'     => $result['meta'],
            'links'    => $result['links'],
            'success'  => $result['success'],
            'message'  => $result['message'],
            'hasMore'  => $hasMore,
            'nextPage' => $nextPage,
        ]);
    }

    public function allMyCourse(Request $request): View|JsonResponse
    {
        return $this->myCourseResponse($request, 'all', 'lms::user.course.my-course');
    }

    public function myCourseUpcoming(Request $request): View|JsonResponse
    {
        return $this->myCourseResponse($request, 'upcoming', 'lms::user.course.my-course-upcoming');
    }

    public function myCourseProgress(Request $request): View|JsonResponse
    {
        return $this->myCourseResponse($request, 'progress', 'lms::user.course.my-course-progress');
    }

    public function myCourseFinish(Request $request): View|JsonResponse
    {
        return $this->myCourseResponse($request, 'finish', 'lms::user.course.my-course-completed');
    }

    public function myCourseDetail(string $slug): View
    {
        $userId = (string) auth()->id();

        $cached = SmartCache::remember(
            $this->userLmsDomains($userId),
            "user_course_detail:{$userId}:{$slug}",
            120,
            function () use ($slug, $userId): array {
                $result = $this->courseService->getCourseDetailSlug($slug);
                $sectionProofs = [];
                if ($userId !== '') {
                    $sectionProofs = SectionZoomProof::where('user_id', $userId)
                        ->pluck('status', 'course_section_id')
                        ->toArray();
                }

                return [
                    'result'        => $result,
                    'sectionProofs' => $sectionProofs,
                ];
            }
        );

        $result = $cached['result'];
        $sectionProofs = $cached['sectionProofs'];
        $course = $result['data'] ?? null;

        if (!$course) {
            abort(404, 'Course tidak ditemukan');
        }

        return view('lms::user.course.my-course-detail', [
            'course'                       => $course,
            'activeBimtek'                 => $course->active_bimtek,
            'isBimtekEvent'                => $course->is_bimtek_event,
            'formattedPeriod'              => $course->formatted_period,
            'formattedEvaluationPeriod'    => $course->formatted_evaluation_period,
            'isWaitingForStart'            => $course->is_waiting_for_start,
            'canReviewAll'                 => $course->can_review_all,
            'isCourseAlreadyFinished'      => $course->is_course_already_finished,
            'isEventEnded'                 => $course->is_event_ended,
            'isZoomAttended'               => $course->is_zoom_attended,
            'hasJoinedZoom'                => $course->has_joined_zoom,
            'isZoomStarted'                => $course->is_zoom_started,
            'isSubmittedToPPSDM'           => $course->is_submitted_to_ppsdm,
            'isLastDayReached'             => $course->is_last_day_reached,
            'isEvaluasiNarasumberLocked'   => $course->is_evaluasi_narasumber_locked,
            'evaluasiNarasumberLockReason' => $course->evaluasi_narasumber_lock_reason,
            'isEvaluasiAkhirLocked'        => $course->is_evaluasi_akhir_locked,
            'firstIncompleteSectionId'     => $course->first_incomplete_section_id,
            'remainingItems'               => $course->remaining_items,
            'progressBarClass'             => $course->progress_bar_class,
            'progressTextClass'            => $course->progress_text_class,
            'totalContents'                => $course->total_contents,
            'completedContents'            => $course->completed_count,
            'areAllTopicsCompleted'        => $course->are_all_topics_completed,
            'totalTests'                   => $course->total_tests,
            'passedTests'                  => $course->passed_tests,
            'totalItems'                   => $course->total_items,
            'completedItems'               => $course->completed_items,
            'currentProgress'              => $course->current_progress,
            'isFullyCompleted'             => $course->is_fully_completed,
            'evaluasiAkhir'                => $course->evaluasi_akhir,
            'evaluasiAkhirResult'          => $course->evaluasi_akhir_result,
            'isEvaluasiAkhirCompleted'     => $course->is_evaluasi_akhir_completed,
            'isEvaluasiNarasumberCompleted' => $course->is_evaluasi_narasumber_completed,
            'existingEvaluasiNarasumber'   => $course->existing_evaluasi_narasumber,
            'sectionProofs'                => $sectionProofs,
            'success'                      => $result['success'],
            'message'                      => $result['message'],
        ]);
    }

    public function showSection(Request $request, string $slug, string $sectionId): View|RedirectResponse
    {
        $userId = (string) ($request->user()?->id ?? auth()->id());

        $cached = SmartCache::remember(
            $this->userLmsDomains($userId),
            "user_section_show:{$userId}:{$slug}:{$sectionId}",
            120,
            function () use ($request, $slug, $sectionId): array {
                $result = $this->courseService->getCourseDetailSlug($slug);
                $course = $result['data'] ?? null;
                if (!$course) {
                    return ['status' => 'not_found_course'];
                }

                $sections = collect(data_get($course, 'sections', []));
                $section = $sections->first(function ($s) use ($sectionId) {
                    return (string) (data_get($s, 'id') ?? data_get($s, 'section_id')) === (string) $sectionId;
                });

                if (!$section) {
                    return ['status' => 'not_found_section'];
                }

                $sectionIndex = $sections->search(function ($s) use ($sectionId) {
                    return (string) (data_get($s, 'id') ?? data_get($s, 'section_id')) === (string) $sectionId;
                });

                $isWaitingForStart = (bool) data_get($course, 'is_waiting_for_start', false);
                $isLocked = (bool) data_get($section, 'is_locked', false);

                if ($isWaitingForStart) {
                    return ['status' => 'waiting_for_start'];
                }

                if ($isLocked) {
                    return [
                        'status'      => 'locked',
                        'lock_reason' => data_get($section, 'lock_reason') ?: 'Agenda ini belum dibuka.',
                    ];
                }

                $sectionDetail = $this->courseService->getSectionDetailForUser(
                    $course,
                    $section,
                    $course->active_bimtek,
                    $request->user(),
                    $sectionIndex !== false ? (int) $sectionIndex : 0
                );

                return [
                    'status'        => 'ok',
                    'course'        => $course,
                    'section'       => $section,
                    'sectionIndex'  => $sectionIndex !== false ? (int) $sectionIndex : 0,
                    'sectionDetail' => $sectionDetail,
                ];
            }
        );

        return match ($cached['status']) {
            'not_found_course'  => abort(404, 'Course tidak ditemukan'),
            'not_found_section' => abort(404, 'Modul tidak ditemukan'),
            'waiting_for_start' => (function () use ($slug) {
                ToastMagic::error('Kelas pelatihan belum dimulai. Modul akan terbuka sesuai jadwal pelaksanaan.');
                return redirect()->route('user.course.my-course.detail', $slug);
            })(),
            'locked' => (function () use ($slug, $cached) {
                ToastMagic::error($cached['lock_reason'] ?? 'Agenda ini masih terkunci sesuai jadwal pelaksanaan.');
                return redirect()->route('user.course.my-course.detail', $slug);
            })(),
            default => view('lms::user.course.section-show', array_merge([
                'course'       => $cached['course'],
                'section'      => $cached['section'],
                'sectionIndex' => $cached['sectionIndex'],
                'slug'         => $slug,
                'activeBimtek' => $cached['course']->active_bimtek,
            ], $cached['sectionDetail'])),
        };
    }

    public function submitAssignment(Request $request, string $slug, string $sectionId): RedirectResponse
    {
        $userId = $request->user()?->id;
        $postTest = PostTest::where('course_section_id', $sectionId)->first();
        $uploadFormat = $postTest ? $postTest->allowedUploadFormat() : [
            'mimes' => 'xlsx,xls,csv,pdf,docx,doc,zip,rar',
            'short' => 'XLSX, XLS, CSV, PDF, DOCX, ZIP',
        ];

        $request->validate([
            'assignment_file' => "required|file|mimes:{$uploadFormat['mimes']}|max:10240",
            'notes'           => 'nullable|string|max:500',
        ], [
            'assignment_file.required' => 'Harap pilih berkas jawaban tugas yang ingin diunggah.',
            'assignment_file.mimes'    => "Format berkas jawaban harus berupa {$uploadFormat['short']}.",
            'assignment_file.max'      => 'Ukuran berkas jawaban maksimal 10 MB.',
        ]);

        if ($postTest && $userId) {
            $errorMsg = $this->handleFileSubmissionEntry($request, $postTest, $slug, $userId);
            if ($errorMsg !== null) {
                ToastMagic::error($errorMsg);

                return redirect()->back()->withErrors(['assignment_file' => $errorMsg]);
            }
        }

        ToastMagic::success('Berkas tugas berhasil dikumpulkan dan masuk antrean penilaian penyelenggara!');

        return redirect()->back();
    }

    public function submitEssay(Request $request, string $slug, string $sectionId): RedirectResponse
    {
        $request->validate([
            'essay_answers'   => 'required|array|min:1',
            'essay_answers.*' => 'required|string|min:5',
        ], [
            'essay_answers.required'   => 'Harap isi seluruh jawaban uraian.',
            'essay_answers.*.required' => 'Setiap soal uraian wajib dijawab.',
            'essay_answers.*.min'      => 'Jawaban uraian minimal 5 karakter.',
        ]);

        $userId = $request->user()?->id;
        $postTest = PostTest::with('questions')->where('course_section_id', $sectionId)->first();

        if ($postTest && $userId) {
            $errorMsg = $this->handleEssaySubmissionEntry($request, $postTest, $slug, $userId);
            if ($errorMsg !== null) {
                ToastMagic::error($errorMsg);

                return redirect()->back();
            }
        }

        ToastMagic::success('Jawaban uraian berhasil dikumpulkan dan menunggu penilaian penyelenggara!');

        return redirect()->back();
    }

    /**
     * Fase 2: Validasi lock, ekstraksi/pre-processing lokal PDF (tolak PDF scan), validasi Excel,
     * dan simpan dengan grading_status = PENDING (tanpa memanggil AI saat upload).
     */
    private function handleFileSubmissionEntry(
        Request $request,
        PostTest $postTest,
        string $slug,
        int|string $userId
    ): ?string {
        if ($postTest->is_submission_locked) {
            return 'Pengumpulan evaluasi sedang dikunci oleh penyelenggara karena proses penilaian sedang berlangsung.';
        }

        $file = $request->file('assignment_file');
        $originalName = $file->getClientOriginalName();
        $ext = strtolower($file->getClientOriginalExtension());
        $path = $file->store("assignments/{$userId}", 'public');
        $fullPath = Storage::disk('public')->path($path);

        $extractedText = null;
        $isTruncated = false;

        if ($ext === 'pdf') {
            $extracted = $this->documentExtractor->extractFromPath($fullPath);
            $scanCheck = $this->documentExtractor->validateNotScannedPdf($extracted['text'], $extracted['page_count']);

            if (!$scanCheck['valid']) {
                Storage::disk('public')->delete($path);

                return $scanCheck['message'];
            }

            $preprocessed = $this->textPreprocessor->preprocess(
                $extracted['text'],
                $postTest->template_extracted_text
            );
            $extractedText = $preprocessed['text'];
            $isTruncated = $preprocessed['is_truncated'];
        } elseif (in_array($ext, ['docx', 'txt'], true)) {
            $extracted = $this->documentExtractor->extractFromPath($fullPath);
            $preprocessed = $this->textPreprocessor->preprocess(
                $extracted['text'],
                $postTest->template_extracted_text
            );
            $extractedText = $preprocessed['text'];
            $isTruncated = $preprocessed['is_truncated'];
        } elseif (in_array($ext, ['xlsx', 'xls', 'csv'], true)) {
            $excelCheck = $this->excelGrader->validateExcelFile($fullPath);
            if (!$excelCheck['valid']) {
                Storage::disk('public')->delete($path);

                return $excelCheck['message'];
            }
        }

        $studentNote = trim((string) $request->input('notes', ''));

        PostTestResult::updateOrCreate(
            [
                'post_test_id' => $postTest->id,
                'user_id'      => $userId,
            ],
            [
                'grading_batch_id'    => null,
                'file_path'           => $path,
                'file_name'           => $originalName,
                'extracted_text'      => $extractedText,
                'is_truncated'        => $isTruncated,
                'notes'               => $studentNote !== '' ? $studentNote : null,
                'status'              => 'submitted',
                'grading_status'      => PostTestResult::GRADING_PENDING,
                'is_passed'           => false,
                'score'               => 0,
                'ai_score'            => null,
                'final_score'         => null,
                'ai_feedback_json'    => null,
                'needs_manual_review' => false,
                'retry_count'         => 0,
                'last_error_message'  => null,
                'graded_at'           => null,
                'completed_at'        => now(),
            ]
        );

        return null;
    }

    /**
     * Fase 2: Simpan jawaban uraian peserta dengan grading_status = PENDING (Admin-triggered batch).
     */
    private function handleEssaySubmissionEntry(
        Request $request,
        PostTest $postTest,
        string $slug,
        int|string $userId
    ): ?string {
        if ($postTest->is_submission_locked) {
            return 'Pengumpulan evaluasi sedang dikunci oleh penyelenggara karena proses penilaian sedang berlangsung.';
        }

        $essayAnswers = $request->input('essay_answers', []);

        PostTestResult::updateOrCreate(
            [
                'post_test_id' => $postTest->id,
                'user_id'      => $userId,
            ],
            [
                'grading_batch_id'    => null,
                'answers'             => $essayAnswers,
                'notes'               => null,
                'status'              => 'submitted',
                'grading_status'      => PostTestResult::GRADING_PENDING,
                'is_passed'           => false,
                'score'               => 0,
                'ai_score'            => null,
                'final_score'         => null,
                'ai_feedback_json'    => null,
                'needs_manual_review' => false,
                'retry_count'         => 0,
                'last_error_message'  => null,
                'graded_at'           => null,
                'completed_at'        => now(),
            ]
        );

        return null;
    }

    public function uploadZoomProof(Request $request, string $slug, string $sectionId): RedirectResponse
    {
        $request->validate([
            'proof_file' => 'required|image|mimes:jpeg,png,jpg,webp|max:3072',
            'notes'      => 'nullable|string|max:500',
        ], [
            'proof_file.required' => 'Harap pilih berkas screenshot bukti mengikuti Zoom terlebih dahulu.',
            'proof_file.image'    => 'Berkas bukti harus berupa gambar (JPG, PNG, atau WEBP).',
            'proof_file.mimes'    => 'Format berkas harus berupa JPG, PNG, atau WEBP.',
            'proof_file.max'      => 'Ukuran berkas maksimal 3 MB.',
        ]);

        $userId = $request->user()->id;
        $zoomProof = SectionZoomProof::firstOrNew([
            'course_section_id' => $sectionId,
            'user_id'           => $userId,
        ]);

        if ($request->hasFile('proof_file')) {
            if ($zoomProof->file_path && Storage::disk('public')->exists($zoomProof->file_path)) {
                Storage::disk('public')->delete($zoomProof->file_path);
            }
            $filePath = $request->file('proof_file')->store("zoom-proofs/{$userId}", 'public');
            $zoomProof->file_path = $filePath;
        }

        $noteInput = trim((string) $request->input('notes', ''));
        $zoomProof->notes = $noteInput !== '' ? $noteInput : null;
        $zoomProof->drive_link = null;
        $zoomProof->status = 'submitted';
        $zoomProof->submitted_at = now();
        $zoomProof->save();

        ToastMagic::success('Screenshot bukti mengikuti Zoom berhasil diunggah!');
        return redirect()->back();
    }

    public function joinZoom(Request $request, string $slug): RedirectResponse
    {
        $course = \Modules\LMS\Models\Course::where('slug', $slug)->firstOrFail();
        $activeBimtek = \Modules\LMS\Models\BimtekEvent::with('sessions')->where('course_id', $course->id)->latest()->first();

        $sessionId = $request->query('session_id');
        $targetSession = null;
        if ($sessionId && $activeBimtek) {
            $targetSession = $activeBimtek->sessions->firstWhere('id', $sessionId);
        }

        $zoomUrl = $targetSession?->effective_zoom_url ?: $activeBimtek?->zoom_url;

        if (!$activeBimtek || empty($zoomUrl)) {
            ToastMagic::error('Tautan ruang Zoom belum tersedia.');
            return redirect()->back();
        }

        // Cek jika gelombang bimtek belum dibuka/dimulai
        if ($activeBimtek->start_date && now()->lessThan($activeBimtek->start_date)) {
            ToastMagic::error('Sesi Live Zoom belum dibuka. Pelatihan gelombang ini dimulai pada tanggal ' . $activeBimtek->start_date->translatedFormat('d F Y') . '.');
            return redirect()->back();
        }

        $zoomEnd = $targetSession?->end_time ?: $activeBimtek->zoom_end_at;
        if ($zoomEnd && now()->greaterThan($zoomEnd)) {
            ToastMagic::error('Sesi Live Zoom telah berakhir pada ' . $zoomEnd->translatedFormat('d F Y, H:i') . ' WIB.');
            return redirect()->back();
        }

        DB::table('course_student')
            ->where('course_id', $course->id)
            ->where('user_id', $request->user()->id)
            ->update([
                'zoom_joined_at' => now(),
            ]);

        SmartCache::bump([
            SmartCache::userDomain($request->user()->id),
            SmartCache::DOMAIN_LMS_EVENTS,
        ]);

        return redirect()->away($zoomUrl);
    }

    public function attendZoom(Request $request, string $slug): RedirectResponse
    {
        $course = \Modules\LMS\Models\Course::where('slug', $slug)->firstOrFail();
        $activeBimtek = \Modules\LMS\Models\BimtekEvent::with('sessions')->where('course_id', $course->id)->latest()->first();

        $enrollment = DB::table('course_student')
            ->where('course_id', $course->id)
            ->where('user_id', $request->user()->id)
            ->first();

        $now = now();
        $sessionId = $request->input('session_id');
        $targetSession = null;
        if ($sessionId && $activeBimtek) {
            $targetSession = $activeBimtek->sessions->firstWhere('id', $sessionId);
        }

        if ($targetSession) {
            // Validasi waktu presensi sesi harian tertentu
            $presensiStart = $targetSession->effective_attendance_start_at;
            $presensiEnd = $targetSession->effective_attendance_end_at;
            $sessionTitle = $targetSession->title ?: 'Sesi Zoom';

            if ($presensiStart && $now->lessThan($presensiStart)) {
                $formattedStart = $targetSession->attendance_schedule_formatted;
                ToastMagic::error("Presensi {$sessionTitle} belum dibuka. Konfirmasi dibuka pada {$formattedStart}.");
                return redirect()->back();
            }

            if ($presensiEnd && $now->greaterThan($presensiEnd)) {
                ToastMagic::error("Waktu presensi {$sessionTitle} telah berakhir pada " . $presensiEnd->translatedFormat('d F Y, H:i') . " WIB.");
                return redirect()->back();
            }

            // Catat kehadiran di tabel bimtek_session_attendances
            \Modules\LMS\Models\BimtekSessionAttendance::firstOrCreate([
                'bimtek_event_session_id' => $targetSession->id,
                'user_id'                 => $request->user()->id,
            ], [
                'bimtek_event_id'         => $activeBimtek->id,
                'course_id'               => $course->id,
                'attended_at'             => now(),
                'ip_address'              => $request->ip(),
                'user_agent'              => $request->userAgent(),
            ]);
        } else {
            // Fallback: Event level single-session
            $presensiStart = $activeBimtek?->zoom_attendance_start_at ?? $activeBimtek?->zoom_scheduled_at ?? $activeBimtek?->start_date;
            $presensiEnd = $activeBimtek?->zoom_attendance_end_at ?? $activeBimtek?->zoom_end_at;

            if ($presensiStart && $now->lessThan($presensiStart)) {
                $formattedStart = $activeBimtek?->attendance_schedule_formatted ?? $presensiStart->translatedFormat('d F Y, H:i') . ' WIB';
                ToastMagic::error('Presensi belum dibuka. Konfirmasi kehadiran dibuka pada jadwal presensi (' . $formattedStart . ').');
                return redirect()->back();
            }

            if ($presensiEnd && $now->greaterThan($presensiEnd)) {
                ToastMagic::error('Waktu presensi tatap muka telah berakhir pada ' . $presensiEnd->translatedFormat('d F Y, H:i') . ' WIB.');
                return redirect()->back();
            }
        }

        // Update status umum kehadiran Zoom pada pivot course_student
        DB::table('course_student')
            ->where('course_id', $course->id)
            ->where('user_id', $request->user()->id)
            ->update([
                'zoom_joined_at'   => $enrollment?->zoom_joined_at ?: now(),
                'zoom_attended'    => true,
                'zoom_attended_at' => now(),
            ]);

        $newProgress = $this->courseService->calculateDynamicProgress($course, $request->user()->id);
        DB::table('course_student')
            ->where('course_id', $course->id)
            ->where('user_id', $request->user()->id)
            ->update([
                'progress' => $newProgress,
                'status'   => $newProgress >= 100 ? 'completed' : 'in_progress',
            ]);

        $evaluasiAkhir = PostTest::where('course_id', $course->id)->whereNull('course_section_id')->first();
        $canTakeFinalTest = $evaluasiAkhir && $this->courseService->canAccessTest($evaluasiAkhir);

        $successMsg = $targetSession
            ? "Presensi {$targetSession->title} berhasil dikonfirmasi!"
            : "Presensi sesi tatap muka berhasil dikonfirmasi!";

        if ($canTakeFinalTest) {
            $successMsg .= " Tahap Evaluasi Akhir kini telah terbuka.";
        }

        ToastMagic::success($successMsg);

        return redirect()->back();
    }

    public function showEvaluasiNarasumber(Request $request, string $slug): View|RedirectResponse
    {
        $result = $this->courseService->getCourseDetailSlug($slug);
        $course = $result['data'] ?? null;

        if (!$course) {
            abort(404, 'Course tidak ditemukan');
        }

        $user = $request->user();
        if (!$user) {
            return redirect()->route('login');
        }

        // Cek apakah terkunci
        if ($course->is_evaluasi_narasumber_locked && !$course->can_review_all) {
            ToastMagic::error($course->evaluasi_narasumber_lock_reason ?? 'Evaluasi narasumber belum dapat diakses.');
            return redirect()->route('user.course.my-course.detail', $slug);
        }

        $activeBimtek = $course->active_bimtek;
        $bimtekEventId = $course->enrollment?->pivot?->bimtek_event_id ?? $activeBimtek?->id;

        // Ambil daftar pertanyaan kuesioner aktif
        $questions = BimtekEvaluationQuestion::where('is_active', true)
            ->orderBy('order')
            ->get();

        // Ambil evaluasi yang sudah pernah diisi oleh user
        $existingEvaluation = null;
        $existingAnswers = collect();

        if ($bimtekEventId) {
            $existingEvaluation = BimtekInstructorEvaluation::with('answers')
                ->where('bimtek_event_id', $bimtekEventId)
                ->where('user_id', $user->id)
                ->first();

            if ($existingEvaluation) {
                $existingAnswers = $existingEvaluation->answers->keyBy('question_id');
            }
        }

        $isSubmitted = (bool) $existingEvaluation;
        $showSuccessState = $request->boolean('submitted') || ($isSubmitted && !$request->boolean('edit'));

        return view('lms::user.course.evaluasi-narasumber', [
            'course'             => $course,
            'activeBimtek'       => $activeBimtek,
            'courseSlug'         => $slug,
            'questions'          => $questions,
            'existingEvaluation' => $existingEvaluation,
            'existingAnswers'    => $existingAnswers,
            'isSubmitted'        => $isSubmitted,
            'showSuccessState'   => $showSuccessState,
            'backToUrl'          => route('user.course.my-course.detail', $slug),
        ]);
    }

    public function submitEvaluasiNarasumber(Request $request, string $slug): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Silakan masuk terlebih dahulu.'], 401);
            }
            return redirect()->route('login');
        }

        $course = Course::where('slug', $slug)->firstOrFail();

        // Cari enrollment peserta
        $enrollment = $course->students()->wherePivot('user_id', $user->id)->first();
        if (!$enrollment) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Anda belum terdaftar pada pelatihan ini.'], 403);
            }
            ToastMagic::error('Anda belum terdaftar pada pelatihan ini.');
            return redirect()->back();
        }

        // Ambil event bimtek aktif atau dari pivot
        $bimtekEventId = $enrollment->pivot->bimtek_event_id
            ?? BimtekEvent::where('course_id', $course->id)->latest()->value('id');

        if (!$bimtekEventId) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Event Bimtek tidak ditemukan untuk pelatihan ini.'], 404);
            }
            ToastMagic::error('Event Bimtek tidak ditemukan.');
            return redirect()->back();
        }

        // Validasi jawaban kuesioner dinamis
        $activeQuestions = BimtekEvaluationQuestion::where('is_active', true)->get();
        $rules = [];
        $messages = [];

        foreach ($activeQuestions as $q) {
            $key = "answers.{$q->id}";
            if ($q->is_required) {
                if ($q->type === 'scale') {
                    $rules[$key] = 'required|integer|min:1|max:5';
                    $messages["{$key}.required"] = "Pertanyaan '{$q->question}' wajib diisi.";
                } else {
                    $rules[$key] = 'required|string|max:2000';
                    $messages["{$key}.required"] = "Masukan untuk '{$q->question}' wajib diisi.";
                }
            } else {
                if ($q->type === 'scale') {
                    $rules[$key] = 'nullable|integer|min:1|max:5';
                } else {
                    $rules[$key] = 'nullable|string|max:2000';
                }
            }
        }

        // Dukung juga payload legacy jika ada (rating_materi, dll.)
        if ($request->has('rating_materi')) {
            $rules['rating_materi'] = 'required|integer|min:1|max:5';
            $rules['rating_penyampaian'] = 'required|integer|min:1|max:5';
            $rules['rating_fasilitasi'] = 'required|integer|min:1|max:5';
            $rules['feedback'] = 'nullable|string|max:2000';
        }

        $validated = $request->validate($rules, $messages);

        // Hitung rata-rata dan siapkan jawaban
        $answersData = $request->input('answers', []);
        $scaleRatings = [];
        $primaryFeedback = null;

        // Cek rating dari jawaban dinamis
        foreach ($activeQuestions as $q) {
            $val = $answersData[$q->id] ?? null;
            if ($q->type === 'scale' && !empty($val)) {
                $scaleRatings[] = (int) $val;
            } elseif ($q->type === 'text' && !empty($val) && is_null($primaryFeedback)) {
                $primaryFeedback = (string) $val;
            }
        }

        // Fallback ke legacy input jika form lama dikirim
        $legacyR1 = $request->input('rating_materi', $scaleRatings[0] ?? 5);
        $legacyR2 = $request->input('rating_penyampaian', $scaleRatings[1] ?? 5);
        $legacyR3 = $request->input('rating_fasilitasi', $scaleRatings[2] ?? 5);
        $legacyFeedback = $request->input('feedback', $primaryFeedback);

        $overallScore = !empty($scaleRatings)
            ? round(array_sum($scaleRatings) / count($scaleRatings), 1)
            : round(($legacyR1 + $legacyR2 + $legacyR3) / 3, 1);

        $evaluation = BimtekInstructorEvaluation::updateOrCreate(
            [
                'bimtek_event_id' => $bimtekEventId,
                'user_id'         => $user->id,
            ],
            [
                'course_id'          => $course->id,
                'rating_materi'      => $legacyR1,
                'rating_penyampaian' => $legacyR2,
                'rating_fasilitasi'  => $legacyR3,
                'overall_score'      => $overallScore,
                'feedback'           => $legacyFeedback,
            ]
        );

        // Simpan setiap jawaban ke tabel bimtek_evaluation_answers
        foreach ($activeQuestions as $q) {
            $val = $answersData[$q->id] ?? null;
            if ($q->type === 'scale') {
                BimtekEvaluationAnswer::updateOrCreate(
                    [
                        'evaluation_id' => $evaluation->id,
                        'question_id'   => $q->id,
                    ],
                    [
                        'rating'      => !is_null($val) ? (int) $val : null,
                        'text_answer' => null,
                    ]
                );
            } else {
                BimtekEvaluationAnswer::updateOrCreate(
                    [
                        'evaluation_id' => $evaluation->id,
                        'question_id'   => $q->id,
                    ],
                    [
                        'rating'      => null,
                        'text_answer' => !is_null($val) ? (string) $val : null,
                    ]
                );
            }
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Terima kasih! Evaluasi narasumber & penyelenggaraan berhasil dikirimkan.',
                'data'    => $evaluation,
            ]);
        }

        ToastMagic::success('Terima kasih! Kuesioner evaluasi narasumber & bimtek berhasil disimpan.');

        return redirect()->route('user.course.my-course.evaluasi-narasumber', [
            'slug'      => $slug,
            'submitted' => 1,
        ]);
    }

    public function generateCertificate(Request $request, string $slug): RedirectResponse
    {
        $result = $this->certificateService->generateStudentCertificate($request->user(), $slug);

        if ($result['success']) {
            ToastMagic::success($result['message']);
            return redirect()->back();
        }

        if (!empty($result['requires_profile'])) {
            ToastMagic::warning($result['message']);

            return redirect()->route('user.profile', [
                'complete_profile' => 1,
                'return_to'        => route('user.course.my-course.detail', $slug),
            ])->with('warning', $result['message']);
        }

        ToastMagic::error($result['message']);

        return redirect()->back();
    }

    public function completeContent(Request $request, SectionContent $content): RedirectResponse
    {
        if (!$this->courseService->canAccessContent($content)) {
            ToastMagic::error('Selesaikan topik sebelumnya terlebih dahulu.');

            return redirect()->back();
        }

        $result = $this->courseProgressService->completeContent($content, (string) $request->user()->id);

        if (!$result['success']) {
            ToastMagic::error($result['message']);

            return redirect()->back();
        }

        ToastMagic::success(
            $result['is_completed']
                ? 'Selamat! Anda telah menyelesaikan semua materi kursus ini! 🎉'
                : 'Materi berhasil ditandai selesai. Progress: ' . $result['progress'] . '%'
        );

        return redirect()->back();
    }

    public function showContent(string $slug, string $contentId): View|RedirectResponse
    {
        $userId = (string) auth()->id();

        $cached = SmartCache::remember(
            $this->userLmsDomains($userId),
            "user_content_show:{$userId}:{$slug}:{$contentId}",
            120,
            function () use ($slug, $contentId, $userId): array {
                $result = $this->courseService->getCourseDetailSlug($slug);
                $courseData = $result['data'] ?? null;
                $content = $this->courseService->getStudentContentForShow($contentId);

                if ($courseData && !empty($courseData->is_waiting_for_start)) {
                    $startDateStr = $courseData->active_bimtek?->start_date
                        ? $courseData->active_bimtek->start_date->translatedFormat('d F Y')
                        : 'jadwal pelaksanaan';

                    return [
                        'status'       => 'waiting_for_start',
                        'startDateStr' => $startDateStr,
                    ];
                }

                if (!$this->courseService->canAccessContent($content)) {
                    return ['status' => 'locked'];
                }

                $nextUrl = $this->getNextItemRoute($content, $userId);

                $backToSectionUrl = !empty(data_get($content, 'course_section_id'))
                    ? route('user.course.section.show', ['slug' => $slug ?? data_get($courseData, 'slug', ''), 'sectionId' => data_get($content, 'course_section_id')])
                    : route('user.course.my-course.detail', $slug ?? data_get($courseData, 'slug', ''));

                return [
                    'status'           => 'ok',
                    'course'           => $courseData,
                    'content'          => $content,
                    'nextUrl'          => $nextUrl,
                    'backToSectionUrl' => $backToSectionUrl,
                ];
            }
        );

        if ($cached['status'] === 'waiting_for_start') {
            ToastMagic::error("Materi pembelajaran belum dapat diakses. Kelas pelatihan akan dibuka serentak pada {$cached['startDateStr']}.");
            return redirect()->route('user.course.my-course.detail', $slug);
        }

        if ($cached['status'] === 'locked') {
            ToastMagic::error('Topik ini masih terkunci. Selesaikan topik sebelumnya terlebih dahulu.');
            return redirect()->route('user.course.my-course.detail', $slug);
        }

        return view('lms::user.course.content-show', [
            'course'           => $cached['course'],
            'content'          => $cached['content'],
            'slug'             => $slug,
            'nextUrl'          => $cached['nextUrl'],
            'backToSectionUrl' => $cached['backToSectionUrl'],
        ]);
    }

    private function getNextItemRoute(SectionContent $content, string $userId): ?string
    {
        $content->loadMissing('section.course');
        $section = $content->section;
        $course = $section?->course;
        if (!$course || !$section) {
            return null;
        }

        $passedTestIds = DB::table('post_test_results')
            ->where('user_id', $userId)
            ->where('is_passed', 1)
            ->pluck('post_test_id')
            ->toArray();

        // 1. Cek topik berikutnya di section (modul) yang sama
        $contents = SectionContent::where('course_section_id', $section->id)
            ->orderBy('position', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();

        $currentIndex = $contents->search(fn($item) => $item->id === $content->id);
        if ($currentIndex !== false && isset($contents[$currentIndex + 1])) {
            return route('user.course.content.show', [
                'slug'    => $course->slug,
                'content' => $contents[$currentIndex + 1]->id,
            ]);
        }

        // 2. Cek evaluasi bab (post test) modul ini jika ada dan belum lulus
        $sectionTest = PostTest::where('course_section_id', $section->id)->first();
        if ($sectionTest && !in_array($sectionTest->id, $passedTestIds)) {
            return route('user.course.test.show', [
                'slug'       => $course->slug,
                'postTestId' => $sectionTest->id,
            ]);
        }

        // 3. Cek modul (section) berikutnya
        $sections = CourseSection::where('course_id', $course->id)
            ->orderBy('position', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();

        $currentSectionIndex = $sections->search(fn($item) => $item->id === $section->id);
        if ($currentSectionIndex !== false) {
            for ($i = $currentSectionIndex + 1; $i < $sections->count(); $i++) {
                $nextSec = $sections[$i];
                $firstContent = SectionContent::where('course_section_id', $nextSec->id)
                    ->orderBy('position', 'asc')
                    ->orderBy('created_at', 'asc')
                    ->first();

                if ($firstContent) {
                    return route('user.course.content.show', [
                        'slug'    => $course->slug,
                        'content' => $firstContent->id,
                    ]);
                }

                $nextSecTest = PostTest::where('course_section_id', $nextSec->id)->first();
                if ($nextSecTest && !in_array($nextSecTest->id, $passedTestIds)) {
                    return route('user.course.test.show', [
                        'slug'       => $course->slug,
                        'postTestId' => $nextSecTest->id,
                    ]);
                }
            }
        }

        // 4. Cek evaluasi akhir kursus jika ada, belum lulus, dan sudah memenuhi syarat akses (termasuk presensi Zoom)
        $evaluasiAkhir = PostTest::where('course_id', $course->id)->whereNull('course_section_id')->first();
        if ($evaluasiAkhir && !in_array($evaluasiAkhir->id, $passedTestIds) && $this->courseService->canAccessTest($evaluasiAkhir)) {
            return route('user.course.test.show', [
                'slug'       => $course->slug,
                'postTestId' => $evaluasiAkhir->id,
            ]);
        }

        // 5. Jika semua tahapan selesai, kembali ke detail kursus
        return route('user.course.my-course.detail', $course->slug);
    }

    public function submitTest(Request $request, string $slug, string $postTestId): RedirectResponse
    {
        $resultData = $this->courseService->getCourseDetailSlug($slug);
        $courseData = $resultData['data'] ?? null;
        if ($courseData && !empty($courseData->is_waiting_for_start)) {
            $startDateStr = $courseData->active_bimtek?->start_date
                ? $courseData->active_bimtek->start_date->translatedFormat('d F Y')
                : 'jadwal pelaksanaan';
            ToastMagic::error("Evaluasi belum dapat diakses. Kelas pelatihan akan dibuka serentak pada {$startDateStr}.");

            return redirect()->route('user.course.my-course.detail', $slug);
        }

        $postTest = $this->postTestService->findWithQuestionsOrFail($postTestId);

        if (!$this->courseService->canAccessTest($postTest)) {
            ToastMagic::error('Evaluasi masih terkunci. Selesaikan seluruh topik sebelumnya terlebih dahulu.');

            return redirect()->route('user.course.my-course.detail', $slug);
        }

        $userId = $request->user()->id;

        // 1. Submit Tipe Upload File / Penugasan Berkas
        if ($postTest->is_file_upload || $request->hasFile('assignment_file')) {
            $uploadFormat = $postTest->allowedUploadFormat();
            $request->validate([
                'assignment_file' => "required|file|mimes:{$uploadFormat['mimes']}|max:10240",
                'notes'           => 'nullable|string|max:500',
            ], [
                'assignment_file.required' => 'Harap pilih berkas jawaban tugas yang ingin diunggah.',
                'assignment_file.mimes'    => "Format berkas jawaban harus berupa {$uploadFormat['short']}.",
                'assignment_file.max'      => 'Ukuran berkas jawaban maksimal 10 MB.',
            ]);

            $errorMsg = $this->handleFileSubmissionEntry($request, $postTest, $slug, $userId);
            if ($errorMsg !== null) {
                ToastMagic::error($errorMsg);

                return redirect()->back()->withErrors(['assignment_file' => $errorMsg]);
            }

            ToastMagic::success('Berkas tugas berhasil dikumpulkan dan masuk antrean penilaian penyelenggara!');

            return redirect()->route('user.course.test.show', ['slug' => $slug, 'postTestId' => $postTest->id]);
        }

        // 2. Submit Tipe Uraian / Essay
        if ($postTest->is_essay || $request->has('essay_answers')) {
            $request->validate([
                'essay_answers'   => 'required|array|min:1',
                'essay_answers.*' => 'required|string|min:5',
            ], [
                'essay_answers.required'   => 'Harap isi seluruh jawaban uraian.',
                'essay_answers.*.required' => 'Setiap soal uraian wajib dijawab.',
                'essay_answers.*.min'      => 'Jawaban uraian minimal 5 karakter.',
            ]);

            $errorMsg = $this->handleEssaySubmissionEntry($request, $postTest, $slug, $userId);
            if ($errorMsg !== null) {
                ToastMagic::error($errorMsg);

                return redirect()->back();
            }

            ToastMagic::success('Jawaban uraian berhasil dikumpulkan dan menunggu penilaian penyelenggara!');

            return redirect()->route('user.course.test.show', ['slug' => $slug, 'postTestId' => $postTest->id]);
        }

        // 3. Submit Tipe CBT Pilihan Ganda Standar
        $result = $this->postTestService->submitStudentTest($postTest, $slug, $userId, $request->input('answers', []));

        if (!$result['has_questions']) {
            ToastMagic::error($result['message']);

            return redirect()->route('user.course.my-course.detail', $slug);
        }

        $result['is_passed'] ? ToastMagic::success($result['message']) : ToastMagic::error($result['message']);

        return redirect()->route('user.course.test.show', ['slug' => $slug, 'postTestId' => $postTest->id]);
    }

    public function showTest(Request $request, string $slug, string $postTestId): View|RedirectResponse
    {
        $resultData = $this->courseService->getCourseDetailSlug($slug);
        $courseData = $resultData['data'] ?? null;
        if ($courseData && !empty($courseData->is_waiting_for_start)) {
            $startDateStr = $courseData->active_bimtek?->start_date
                ? $courseData->active_bimtek->start_date->translatedFormat('d F Y')
                : 'jadwal pelaksanaan';
            ToastMagic::error("Evaluasi belum dapat diakses. Kelas pelatihan akan dibuka serentak pada {$startDateStr}.");

            return redirect()->route('user.course.my-course.detail', $slug);
        }

        $postTest = $this->postTestService->findWithQuestionsOrFail($postTestId);

        if (!$this->courseService->canAccessTest($postTest)) {
            ToastMagic::error('Evaluasi masih terkunci. Selesaikan seluruh topik sebelumnya terlebih dahulu.');

            return redirect()->route('user.course.my-course.detail', $slug);
        }

        $userId = $request->user()?->id;
        $evalResult = null;
        if ($userId) {
            $evalResult = \Modules\LMS\Models\PostTestResult::where('post_test_id', $postTest->id)
                ->where('user_id', $userId)
                ->first();
        }

        // Tentukan tipe evaluasi: 'essay' / 'uraian', 'file_upload' / 'upload', atau 'multiple_choice' / 'pilgan'
        $evalType = match ($postTest->type) {
            'essay'       => 'uraian',
            'file_upload' => 'upload',
            default       => 'pilgan',
        };

        $backToUrl = !empty(data_get($postTest, 'course_section_id'))
            ? route('user.course.section.show', ['slug' => $slug, 'sectionId' => data_get($postTest, 'course_section_id')])
            : route('user.course.my-course.detail', $slug);

        $isAssignmentDone = (bool) ($evalResult && ($evalResult->file_path || $evalResult->status === 'submitted' || $evalResult->completed_at));
        $isEssayDone = (bool) ($evalResult && ($evalResult->answers || $evalResult->status === 'submitted' || $evalResult->completed_at));

        return view('lms::user.course.test-show', [
            'course'           => $resultData['data'] ?? null,
            'slug'             => $slug,
            'postTest'         => $postTest,
            'evalResult'       => $evalResult,
            'evalType'         => $evalType,
            'result'           => $postTest->is_multiple_choice ? $this->postTestService->getStudentTestResult($userId, $postTestId, (bool) $request->query('retake')) : null,
            'backToUrl'        => $backToUrl,
            'isAssignmentDone' => $isAssignmentDone,
            'isEssayDone'      => $isEssayDone,
        ]);
    }
}
<x-dashboard::layouts.dashboard title="Evaluasi Narasumber & Bimtek - {{ data_get($course, 'course_name') ?? data_get($course, 'name') }} | SIRENATA">
    @push('styles')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">
    @endpush

    <div class="min-h-screen bg-slate-100/70 py-4 sm:py-6 px-3 sm:px-6 lg:px-8 font-sans">
        <div class="w-full max-w-full space-y-4 sm:space-y-5">

            {{-- Breadcrumb Navigasi Kembali --}}
            <div class="px-1">
                <a href="{{ $backToUrl }}"
                   class="group inline-flex items-center gap-2.5 text-sm sm:text-[15px] font-semibold text-slate-500 hover:text-[#13416B] transition-colors">
                    <div class="w-7 h-7 rounded-full bg-white flex items-center justify-center shrink-0 border border-slate-200 shadow-2xs group-hover:border-[#13416B] transition-colors">
                        <i class="fas fa-arrow-left text-xs text-slate-600 group-hover:text-[#13416B]"></i>
                    </div>
                    <span>Kembali ke Pelatihan: <strong>{{ data_get($course, 'course_name') ?? data_get($course, 'name') }}</strong></span>
                </a>
            </div>

            @if ($showSuccessState)
                {{-- STATE SUKSES / TANGGAPAN TERCATAT (GAYA GOOGLE FORM) --}}
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="h-3.5 bg-emerald-600 w-full"></div>
                    <div class="p-6 sm:p-8 space-y-5 text-center">
                        <div class="w-16 h-16 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200 flex items-center justify-center mx-auto text-2xl shadow-xs">
                            <i class="fas fa-check-circle"></i>
                        </div>

                        <div class="space-y-2">
                            <h2 class="text-2xl sm:text-3xl font-medium text-slate-800 tracking-wide leading-snug" style="font-family: 'Oswald', sans-serif;">
                                Tanggapan Anda Telah Berhasil Direkam!
                            </h2>
                            <p class="text-sm sm:text-base text-slate-600 max-w-xl mx-auto leading-relaxed">
                                Terima kasih atas partisipasi dan penilaian objektif yang Anda berikan. Masukan Anda sangat berharga bagi peningkatan mutu narasumber dan pelaksanaan bimbingan teknis berikutnya.
                            </p>
                        </div>

                        {{-- Info Persyaratan Sertifikat Tuntas --}}
                        <div class="w-full p-4 rounded-md bg-emerald-50/70 border border-emerald-200 text-left space-y-1">
                            <div class="text-emerald-800 font-bold text-sm sm:text-base">
                                Syarat Kelulusan Terpenuhi
                            </div>
                            <p class="text-xs sm:text-sm text-emerald-700 leading-relaxed">
                                Tahap evaluasi narasumber & sarana bimtek telah tuntas. Anda dapat kembali ke halaman kursus untuk memantau status penerbitan e-sertifikat Anda.
                            </p>
                        </div>

                        {{-- Tombol Aksi (Kiri & Kanan Pojok) --}}
                        <div class="w-full pt-3 flex flex-col sm:flex-row items-center justify-between gap-3">
                            <a href="{{ $backToUrl }}"
                               class="w-full sm:w-auto px-6 py-2.5 rounded-md text-sm sm:text-[15px] font-bold text-white bg-[#13416B] hover:bg-[#0f3354] transition-colors shadow-2xs inline-flex items-center justify-center gap-2">
                                <i class="fas fa-arrow-left text-xs"></i>
                                <span>Kembali ke Halaman Kursus</span>
                            </a>
                            <a href="{{ route('user.course.my-course.evaluasi-narasumber', ['slug' => $courseSlug, 'edit' => 1]) }}"
                               class="w-full sm:w-auto px-5 py-2.5 rounded-md text-sm sm:text-[15px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors inline-flex items-center justify-center gap-2">
                                <i class="fas fa-pen text-xs"></i>
                                <span>Ubah / Perbarui Jawaban</span>
                            </a>
                        </div>
                    </div>
                </div>

            @else

                {{-- FORM KUESIONER EVALUASI (GAYA GOOGLE FORM RESMI) --}}
                <form action="{{ route('user.course.my-course.submit-evaluasi-narasumber', ['slug' => $courseSlug]) }}" method="POST"
                      class="space-y-4 sm:space-y-5">
                    @csrf

                    {{-- 1. HEADER CARD (GAYA GOOGLE FORM) --}}
                    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                        {{-- Top Accent Strip --}}
                        <div class="h-3.5 bg-[#13416B] w-full"></div>

                        <div class="p-6 sm:p-8 lg:px-12 lg:py-8 space-y-4">
                            <div class="space-y-1.5">
                                <span class="inline-block px-2.5 py-0.5 rounded text-xs font-bold uppercase tracking-wider text-[#13416B] bg-[#13416B]/10">
                                    Kuesioner Resmi Bimtek
                                </span>
                                <h1 class="text-2xl sm:text-3xl font-medium text-slate-900 tracking-wide leading-snug" style="font-family: 'Oswald', sans-serif;">
                                    Evaluasi Narasumber & Penyelenggaraan Bimtek
                                </h1>
                                <p class="text-sm sm:text-base font-semibold text-slate-700">
                                    {{ $activeBimtek?->batch_name ?? (data_get($course, 'course_name') ?? data_get($course, 'name')) }}
                                </p>
                            </div>

                            <p class="text-sm sm:text-[15px] text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                                Mohon berikan penilaian secara objektif mengenai kompetensi narasumber, metode penyampaian, dan fasilitasi teknis selama kegiatan bimbingan teknis berlangsung. Data kuesioner ini digunakan untuk pengendalian mutu penyelenggaraan program.
                            </p>

                            {{-- Tanda Bintang Wajib (Ciri Khas Google Form) --}}
                            <div class="border-t border-slate-100 pt-3 text-xs sm:text-sm text-rose-500 font-semibold">
                                * Menunjukkan pertanyaan yang wajib diisi
                            </div>
                        </div>
                    </div>

                    {{-- 2. KARTU PERTANYAAN (LOOP PER INSTRUMEN) --}}
                    @foreach ($questions as $index => $q)
                        @php
                            $savedAnswer = $existingAnswers->get($q->id);
                            $oldRating = old("answers.{$q->id}", $savedAnswer?->rating);
                            $oldText = old("answers.{$q->id}", $savedAnswer?->text_answer ?? ($savedAnswer ? null : ($existingEvaluation?->feedback ?? '')));
                            $fieldName = "answers[{$q->id}]";
                        @endphp

                        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-7 lg:px-12 lg:py-8 shadow-xs space-y-4 hover:border-slate-300 transition-colors"
                             id="card-q-{{ $q->id }}">
                            
                            {{-- Header Pertanyaan --}}
                            <div class="space-y-1">
                                <h3 class="text-base sm:text-lg lg:text-xl font-bold text-slate-900 leading-snug">
                                    {{ $loop->iteration }}. {{ $q->question }}
                                    @if ($q->is_required)
                                        <span class="text-rose-500 font-black ml-0.5" title="Wajib Diisi">*</span>
                                    @endif
                                </h3>

                                @if ($q->description)
                                    <p class="text-sm sm:text-[15px] text-slate-500 leading-relaxed">
                                        {{ $q->description }}
                                    </p>
                                @endif
                            </div>

                            @if ($q->type === 'scale')
                                {{-- FORMAT JAWABAN SKALA LINEAR 1 - 5 (GAYA GOOGLE FORM) --}}
                                <div class="pt-2">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-6 bg-slate-50/70 p-4 sm:p-5 lg:px-10 lg:py-6 rounded-lg border border-slate-150">
                                        {{-- Label Ujung Min --}}
                                        <div class="text-sm sm:text-base font-semibold text-slate-500 sm:w-32 text-left shrink-0">
                                            {{ $q->min_label ?: 'Sangat Kurang' }}
                                        </div>

                                        {{-- Pilihan Angka Skala (1 - 5) Horizontal --}}
                                        <div class="flex items-center justify-around sm:justify-center gap-3 sm:gap-8 lg:gap-12 flex-1 py-1">
                                            @for ($star = 1; $star <= ($q->scale_max ?: 5); $star++)
                                                <label class="flex flex-col items-center gap-2 cursor-pointer group select-none">
                                                    <span class="text-sm sm:text-base font-bold text-slate-700 group-hover:text-[#13416B]">
                                                        {{ $star }}
                                                    </span>
                                                    <input type="radio"
                                                           name="{{ $fieldName }}"
                                                           value="{{ $star }}"
                                                           @checked($oldRating == $star || (!$savedAnswer && !old("answers.{$q->id}") && $star === 5))
                                                           {{ $q->is_required ? 'required' : '' }}
                                                           class="w-5 h-5 text-[#13416B] border-slate-300 focus:ring-[#13416B] cursor-pointer transition-transform group-hover:scale-110">
                                                </label>
                                            @endfor
                                        </div>

                                        {{-- Label Ujung Max --}}
                                        <div class="text-sm sm:text-base font-semibold text-slate-500 sm:w-32 text-left sm:text-right shrink-0">
                                            {{ $q->max_label ?: 'Sangat Baik' }}
                                        </div>
                                    </div>
                                </div>

                            @else
                                {{-- FORMAT JAWABAN URAIAN TEKS TERBUKA (GAYA GOOGLE FORM) --}}
                                <div class="pt-1">
                                    <textarea name="{{ $fieldName }}"
                                              rows="4"
                                              placeholder="Tuliskan masukan, evaluasi, atau catatan Anda di sini..."
                                              {{ $q->is_required ? 'required' : '' }}
                                              class="w-full text-sm sm:text-base rounded-lg border border-slate-300 p-3.5 sm:p-4 lg:p-5 focus:border-[#13416B] focus:ring-1 focus:ring-[#13416B] outline-none transition-all placeholder:text-slate-400 bg-slate-50/30">{{ $oldText }}</textarea>
                                </div>
                            @endif

                            @error("answers.{$q->id}")
                                <p class="text-xs sm:text-sm text-rose-500 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach

                    {{-- 3. FOOTER AKSI SUBMIT (GAYA GOOGLE FORM) --}}
                    <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 lg:px-12 lg:py-6 shadow-xs flex items-center gap-3">
                        <button type="submit"
                                class="w-full sm:w-auto px-7 py-3 rounded-lg text-sm sm:text-[15px] font-bold text-white bg-blue-600 hover:bg-blue-700 transition-all shadow-sm inline-flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fas fa-paper-plane text-xs"></i>
                            <span>{{ $isSubmitted ? 'Perbarui Tanggapan Evaluasi' : 'Kirim Tanggapan Evaluasi' }}</span>
                        </button>

                        <a href="{{ $backToUrl }}"
                           class="hidden sm:inline-flex px-5 py-3 rounded-lg text-sm sm:text-[15px] font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                            Batal
                        </a>
                    </div>

                </form>

            @endif

        </div>
    </div>
</x-dashboard::layouts.dashboard>

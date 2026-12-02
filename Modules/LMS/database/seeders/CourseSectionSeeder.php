<?php

namespace Modules\LMS\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Modules\LMS\Models\Course;
use Modules\LMS\Models\CourseSection;
use Modules\LMS\Models\Library;
use Modules\LMS\Models\SectionContent;
use Modules\LMS\Models\SectionContentDocument;

class CourseSectionSeeder extends Seeder
{
    public function run(): void
    {
        $courses = Course::all();

        if ($courses->isEmpty()) {
            $this->command->warn('Courses kosong.');
            return;
        }

        $curriculum = [
            'Modul 1: Landasan & Konsep Dasar' => [
                'Pengantar dan Regulasi Acuan',
                'Prinsip Utama dan Ruang Lingkup',
            ],
            'Modul 2: Metodologi & Instrumen Analisis' => [
                'Teknik Pengumpulan Data Lapangan',
                'Formula Perhitungan dan Proyeksi',
            ],
            'Modul 3: Implementasi & Studi Kasus' => [
                'Simulasi Penghitungan Data Nyata',
                'Penyusunan Laporan dan Rekomendasi',
            ],
        ];

        $moduleImages = [
            1 => [
                'src'     => '/storage/course-images/ilustrasi-pekerja-industri.jpg',
                'alt'     => 'Kolaborasi tenaga kerja industri dan teknis',
                'caption' => 'Gambar 1.1: Gambaran kolaborasi tenaga kerja industri dan teknis sebagai bagian dari pendayagunaan sumber daya manusia yang produktif.',
            ],
            2 => [
                'src'     => '/storage/course-images/ilustrasi-perencana-tenaga-kerja.jpg',
                'alt'     => 'Tim perencana dan analis ketenagakerjaan membahas data pasar kerja',
                'caption' => 'Gambar 2.1: Proses telaah data ketenagakerjaan dan penyusunan proyeksi indikator pasar kerja oleh tim perencana ketenagakerjaan.',
            ],
            3 => [
                'src'     => '/storage/course-images/ilustrasi-tenaga-kerja-terampil.jpg',
                'alt'     => 'Tenaga kerja terampil pada sektor manufaktur dan logistik',
                'caption' => 'Gambar 3.1: Tenaga kerja terampil pada sektor manufaktur dan logistik yang mencerminkan keselarasan kompetensi dengan kebutuhan pasar kerja.',
            ],
        ];

        $buildContentHtml = static function (array $img): string {
            $template = <<<'HTML'
<p class="ql-align-justify">Perencanaan Tenaga Kerja Makro (PTK Makro) merupakan proses penyusunan rencana ketenagakerjaan secara sistematis yang memuat upaya pendayagunaan tenaga kerja secara optimal dan produktif guna menopang pertumbuhan ekonomi maupun sosial, baik dalam cakupan nasional, daerah, maupun sektoral. Hasil akhir dari proses perencanaan sistematis ini dituangkan ke dalam dokumen resmi bernama <strong>Rencana Tenaga Kerja Makro (RTK Makro)</strong> yang berlaku untuk jangka waktu 5 (lima) tahun. Dalam arsitektur pembangunan nasional dan daerah, RTK Makro berfungsi sebagai kompas strategis agar laju investasi dan pertumbuhan ekonomi tidak berjalan sendiri tanpa kesiapan sumber daya manusia, sekaligus memastikan bahwa penciptaan lapangan kerja baru mampu mengimbangi pertambahan angkatan kerja setiap tahunnya.</p><p class="ql-align-center"><img src="__IMG_SRC__" alt="__IMG_ALT__" style="width: 720px; max-width: 100%; display: block; margin: auto;"></p><p class="ql-align-center"><em>__IMG_CAPTION__</em></p><p class="ql-align-justify">Penyusunan RTK Makro di Indonesia berdiri di atas pijakan regulasi yang berjenjang dan mengikat bagi instansi pembina ketenagakerjaan maupun sektor terkait. Payung hukum utamanya berakar pada Undang-Undang Nomor 13 Tahun 2003 tentang Ketenagakerjaan serta Peraturan Pemerintah Nomor 15 Tahun 2007 tentang Tata Cara Memperoleh Informasi Ketenagakerjaan dan Penyusunan serta Pelaksanaan Perencanaan Tenaga Kerja. Secara operasional, pedoman metodologisnya dijabarkan lebih rinci melalui Peraturan Menteri Tenaga Kerja dan Transmigrasi Nomor PER.16/MEN/XI/2010 tentang Perencanaan Tenaga Kerja Makro serta Keputusan Menteri Tenaga Kerja dan Transmigrasi Nomor 309 Tahun 2013 tentang Pedoman Penyusunan Perencanaan Tenaga Kerja Provinsi dan Kabupaten/Kota. Regulasi tersebut juga menegaskan batas pemisah yang jelas antara <strong>RTK Makro</strong> yang disusun oleh pemerintah untuk memetakan dinamika pasar kerja lintas wilayah atau lapangan usaha dengan <strong>RTK Mikro</strong>, yang disusun oleh korporasi, BUMN, BUMD, atau instansi tunggal untuk mengatur kebutuhan sumber daya manusia di lingkup internal organisasinya.</p><p class="ql-align-justify">Sebelum membedah formulasi matematis di balik proyeksi lima tahunan, pemahaman utuh mengenai anatomi pasar kerja dari hulu demografi hingga hilir penyerapan industri menjadi prasyarat mutlak bagi setiap perencana. Seluruh rangkaian analisis dalam RTK Makro pada hakikatnya bertumpu pada tiga pilar perhitungan yang saling mengunci, yaitu penghitungan persediaan tenaga kerja (<em>labor supply</em>), penghitungan kebutuhan atau kesempatan kerja (<em>labor demand</em>), serta penyusunan neraca tenaga kerja (<em>labor balance</em>). Gambaran menyeluruh mengenai bagaimana ketiga pilar tersebut berinteraksi dalam siklus pembangunan ketenagakerjaan dapat disimak terlebih dahulu melalui video materi pengantar berikut ini.</p><video controls controlslist="nodownload" playsinline preload="metadata" style="width: 760px; max-width: 100%; display: block; margin: auto; border-radius: 0.5rem;" src="/storage/course-videos/FAEDDLbhamrtTS1uaYH2J8ZynMym5IvfcE3KBps3.mp4"></video><p class="ql-align-center"><em>Video 1.1: Materi pengantar kerangka kerja tiga pilar Perencanaan Tenaga Kerja Makro (persediaan, kebutuhan, dan neraca tenaga kerja).</em></p><p class="ql-align-justify">Sebagaimana tergambar pada alur visual ketenagakerjaan, titik tolak analisis ketenagakerjaan selalu dimulai dari pemetaan struktur penduduk di suatu wilayah. Dalam standar statistik ketenagakerjaan nasional, populasi dibagi berdasarkan batas usia kerja untuk mengidentifikasi <strong>Penduduk Usia Kerja (PUK)</strong>, yakni seluruh penduduk yang telah menginjak usia 15 tahun ke atas. Kelompok PUK ini selanjutnya terbelah menjadi dua komponen besar: <strong>Angkatan Kerja (AK)</strong>, yang mencakup penduduk yang sudah bekerja maupun penganggur terbuka yang aktif mencari atau mempersiapkan usaha, serta <strong>Bukan Angkatan Kerja (BAK)</strong>, yang meliputi penduduk usia kerja yang masih bersekolah, mengurus rumah tangga, atau penerima pendapatan seperti pensiunan.</p><p class="ql-align-justify">Untuk mengukur seberapa besar proporsi penduduk usia kerja yang aktif terlibat di pasar kerja serta seberapa besar tekanan pengangguran pada tahun dasar (<em>baseline</em>), penyusunan RTK Makro menggunakan tiga persamaan indikator fundamental ketenagakerjaan:</p><p class="ql-align-center"><span class="ql-formula" data-value="PUK = P - P_{u15}"></span></p><p class="ql-align-center"><span class="ql-formula" data-value="TPAK = \frac{AK}{PUK} \times 100\%"></span></p><p class="ql-align-center"><span class="ql-formula" data-value="TPT = \frac{PT}{AK} \times 100\%"></span></p><p class="ql-align-justify">Melalui ketiga persamaan dasar tersebut, variabel <span class="ql-formula" data-value="P"></span> melambangkan total populasi penduduk keseluruhan dan <span class="ql-formula" data-value="P_{u15}"></span> menyatakan jumlah penduduk berusia di bawah 15 tahun. Indikator <strong>Tingkat Partisipasi Angkatan Kerja (<span class="ql-formula" data-value="TPAK"></span>)</strong> mengukur persentase penduduk usia kerja yang masuk ke dalam bursa kerja (<span class="ql-formula" data-value="AK"></span>), di mana nilai <strong><span class="ql-formula" data-value="TPAK"></span></strong> yang semakin tinggi mengindikasikan semakin besarnya pasokan tenaga kerja potensial yang siap berproduksi. Sebaliknya, <strong>Tingkat Pengangguran Terbuka (<span class="ql-formula" data-value="TPT"></span>)</strong> mengukur rasio jumlah penganggur terbuka (<span class="ql-formula" data-value="PT"></span>) terhadap total angkatan kerja (<span class="ql-formula" data-value="AK"></span>), yang menjadi tolok ukur utama keberhasilan daerah maupun nasional dalam menyerap pasokan tenaga kerja yang tersedia.</p><p class="ql-align-justify">Dengan mengintegrasikan data demografi, proyeksi pertumbuhan ekonomi sektoral, serta peta kompetensi tenaga kerja di lapangan, pemerintah daerah dan instansi pembina ketenagakerjaan dapat merumuskan kebijakan pelatihan vokasi dan penempatan tenaga kerja secara lebih presisi. Dokumen referensi resmi dan literatur pendukung pada bagian akhir topik ini dapat diunduh dan ditelaah lebih lanjut sebagai acuan penyusunan kertas kerja dan analisis lapangan.</p>
HTML;

            return str_replace(
                ['__IMG_SRC__', '__IMG_ALT__', '__IMG_CAPTION__'],
                [$img['src'], $img['alt'], $img['caption']],
                $template
            );
        };

        $availableDocs = collect([
            [
                'file_path' => 'course-documents/CrSSrBh6BvDBkKs8MwzdYYQQLCwU6kWw8Jdhoo9d.pdf',
                'file_name' => 'Pedoman Teknis Penyusunan Rencana Tenaga Kerja Makro (Kemnaker RI).pdf',
            ],
            [
                'file_path' => 'course-documents/8uOPZ8QvV4o2wZc8oyf8NVimRwqQiHI0S2fj8QWi.pdf',
                'file_name' => 'Peraturan Menteri Ketenagakerjaan tentang Perencanaan Tenaga Kerja.pdf',
            ],
            [
                'file_path' => 'assignments/soal/Template_Kertas_Kerja_Bimtek.xlsx',
                'file_name' => 'Template Kertas Kerja Proyeksi Angkatan Kerja dan Neraca Tenaga Kerja.xlsx',
            ],
        ])->filter(fn ($doc) => Storage::disk('public')->exists($doc['file_path']))
            ->map(function ($doc) {
                $doc['file_size'] = Storage::disk('public')->size($doc['file_path']);
                return $doc;
            })
            ->values();

        $libraryIds = Library::orderBy('title')->pluck('id')->values();

        foreach ($courses as $course) {
            $posSection = 1;
            foreach ($curriculum as $sectionTitle => $contentTitles) {
                $sectionIndex = $posSection;
                $section = CourseSection::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'name'      => $sectionTitle,
                    ],
                    [
                        'description' => 'Pembahasan modul mengenai ' . strtolower($sectionTitle),
                        'position'    => $posSection++,
                    ]
                );

                $imgConfig = $moduleImages[$sectionIndex] ?? $moduleImages[1];
                $contentHtml = $buildContentHtml($imgConfig);

                $posContent = 1;
                foreach ($contentTitles as $title) {
                    $sectionContent = SectionContent::updateOrCreate(
                        [
                            'course_section_id' => $section->id,
                            'name'              => $title,
                        ],
                        [
                            'content_text' => $contentHtml,
                            'position'     => $posContent++,
                        ]
                    );

                    // Bersihkan dokumen lampiran lama yang duplikat/tidak standar lalu sinkronkan referensi dokumen resmi
                    $docsToAttach = $sectionIndex === 1
                        ? $availableDocs->take(2)
                        : $availableDocs;

                    if ($docsToAttach->isNotEmpty()) {
                        $validPaths = $docsToAttach->pluck('file_path')->all();
                        SectionContentDocument::where('section_content_id', $sectionContent->id)
                            ->whereNotIn('file_path', $validPaths)
                            ->delete();

                        foreach ($docsToAttach as $doc) {
                            SectionContentDocument::updateOrCreate(
                                [
                                    'section_content_id' => $sectionContent->id,
                                    'file_path'          => $doc['file_path'],
                                ],
                                [
                                    'file_name' => $doc['file_name'],
                                    'file_size' => $doc['file_size'],
                                ]
                            );
                        }
                    }

                    // Tautkan 3 literatur Perpustakaan Digital SIRENATA sebagai referensi pendukung
                    if ($libraryIds->isNotEmpty()) {
                        $offset = (($sectionIndex - 1) * 2 + ($posContent - 2)) % $libraryIds->count();
                        $selectedLibs = $libraryIds->slice($offset, 3)->values();
                        if ($selectedLibs->count() < min(3, $libraryIds->count())) {
                            $selectedLibs = $selectedLibs
                                ->concat($libraryIds->take(min(3, $libraryIds->count()) - $selectedLibs->count()))
                                ->unique()
                                ->values();
                        }
                        $sectionContent->libraries()->sync($selectedLibs->all());
                    }
                }
            }
        }

        $this->command->info("CourseSectionSeeder materi (1 gambar, 1 video internal, rumus rapi & referensi) berhasil diperbarui 🚀");
    }
}

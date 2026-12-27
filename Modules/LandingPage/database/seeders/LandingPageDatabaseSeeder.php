<?php

namespace Modules\LandingPage\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Modules\LandingPage\Models\LandingGalleryItem;
use Modules\LandingPage\Models\LandingGalleryVideo;
use Modules\LandingPage\Models\LandingNews;

class LandingPageDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (LandingNews::count() === 0) {
            $seedNews = [
                [
                    'slug'         => 'kemnaker-perkuat-sinergi-penyusunan-rtk-makro-daerah-2026',
                    'title'        => 'Kemnaker Perkuat Sinergi Penyusunan Rencana Tenaga Kerja Makro Daerah Tahun 2026',
                    'category'     => 'Tim Makro',
                    'author_name'  => 'Tim Makro · Pusrenaker',
                    'image_path'   => 'storage/course-images/ilustrasi-perencana-tenaga-kerja.jpg',
                    'views'        => 1284,
                    'tags'         => 'RTK Makro, Pusrenaker, SIRENATA, Pemerintah Daerah',
                    'published_at' => now()->subDays(2)->toDateString(),
                    'excerpt'      => 'Kementerian Ketenagakerjaan RI mendorong percepatan penyusunan RTK Makro Provinsi dan Kabupaten/Kota berbasis data terintegrasi melalui platform SIRENATA.',
                    'content'      => '<p>Kementerian Ketenagakerjaan Republik Indonesia melalui Pusat Perencanaan Ketenagakerjaan terus memperkuat kolaborasi bersama pemerintah daerah provinsi dan kabupaten/kota dalam menyusun dokumen Rencana Tenaga Kerja Makro (RTK Makro) lima tahunan yang akurat dan berbasis bukti.</p><p>Melalui ekosistem digital SIRENATA, aparatur perencana di daerah kini dapat memetakan proyeksi persediaan tenaga kerja, kebutuhan kesempatan kerja sektoral, hingga neraca tenaga kerja secara terstandar dan terintegrasi langsung dengan data nasional.</p><p>Selain modul pelaporan perencanaan, SIRENATA juga menyediakan layanan Bimbingan Teknis daring berbasis gelombang (LMS by Event) untuk memastikan setiap perencana daerah menguasai metodologi penghitungan indikator ketenagakerjaan terkini.</p>',
                ],
                [
                    'slug'         => 'bimtek-nasional-pengukuran-ipk-untuk-aparatur-provinsi',
                    'title'        => 'Bimbingan Teknis Nasional Pengukuran Indeks Pembangunan Ketenagakerjaan (IPK)',
                    'category'     => 'Analisis Ketenagakerjaan',
                    'author_name'  => 'Analisis Ketenagakerjaan · Pusrenaker',
                    'image_path'   => 'storage/course-images/ilustrasi-pekerja-industri.jpg',
                    'views'        => 842,
                    'tags'         => 'IPK, Bimtek Nasional, Aparatur Provinsi',
                    'published_at' => now()->subDays(5)->toDateString(),
                    'excerpt'      => 'Ratusan peserta dari dinas ketenagakerjaan seluruh Indonesia mengikuti sesi tatap muka daring dan simulasi penghitungan indikator utama IPK.',
                    'content'      => '<p>Pelaksanaan Bimbingan Teknis Nasional Pengukuran Indeks Pembangunan Ketenagakerjaan (IPK) resmi dibuka melalui platform LMS SIRENATA dengan diikuti oleh perwakilan dinas ketenagakerjaan dari berbagai provinsi dan kabupaten/kota.</p><p>Materi pelatihan mencakup pemetaan sembilan indikator utama pembangunan ketenagakerjaan, validasi data sektoral, serta studi kasus penyusunan rekomendasi kebijakan peningkatan produktivitas tenaga kerja daerah.</p><p>Dengan pembekalan yang terstruktur, setiap daerah diharapkan mampu membaca capaian pembangunan ketenagakerjaan secara objektif dan merumuskan intervensi program yang tepat sasaran.</p>',
                ],
                [
                    'slug'         => 'transformasi-digital-pelatihan-perencanaan-tenaga-kerja-mikro',
                    'title'        => 'Transformasi Digital Pelatihan Perencanaan Tenaga Kerja Mikro bagi Sektor Industri',
                    'category'     => 'Tim Mikro',
                    'author_name'  => 'Tim Mikro · Pusrenaker',
                    'image_path'   => 'storage/course-images/ilustrasi-tenaga-kerja-terampil.jpg',
                    'views'        => 675,
                    'tags'         => 'RTK Mikro, Industri, Pelatihan Daring',
                    'published_at' => now()->subDays(9)->toDateString(),
                    'excerpt'      => 'Kolaborasi antara instansi pemerintah dan praktisi SDM perusahaan mempercepat pemetaan kebutuhan kompetensi tenaga kerja terampil di sektor manufaktur.',
                    'content'      => '<p>Penerapan Perencanaan Tenaga Kerja Mikro (RTK Mikro) menjadi langkah strategis bagi perusahaan dan instansi dalam memproyeksikan kebutuhan SDM secara terukur di tengah perubahan struktur industri dan adopsi teknologi.</p><p>Melalui kelas daring SIRENATA, peserta dari unsur perusahaan swasta dan BUMN memperoleh panduan praktis penyusunan neraca kompetensi internal serta akses ke Perpustakaan Digital Kemnaker.</p><p>Hasil pemetaan RTK Mikro yang dilaporkan secara berkala turut membantu pemerintah memetakan kebutuhan pelatihan vokasi yang relevan dengan permintaan nyata dunia usaha.</p>',
                ],
                [
                    'slug'         => 'pemutakhiran-proyeksi-kebutuhan-tenaga-kerja-sektoral-nasional',
                    'title'        => 'Pemutakhiran Proyeksi Kebutuhan Tenaga Kerja Sektoral Nasional pada Platform SIRENATA',
                    'category'     => 'Tim Makro',
                    'author_name'  => 'Tim Makro · Pusrenaker',
                    'image_path'   => 'images/onboarding_instansi_bg.jpg',
                    'views'        => 519,
                    'tags'         => 'Proyeksi Sektoral, RTKD, Data Ketenagakerjaan',
                    'published_at' => now()->subDays(14)->toDateString(),
                    'excerpt'      => 'Pemutakhiran proyeksi kebutuhan tenaga kerja lintas sektor mendukung keselarasan perencanaan ketenagakerjaan pusat dan daerah.',
                    'content'      => '<p>Pusat Perencanaan Ketenagakerjaan (Pusrenaker) memperbarui kerangka proyeksi kebutuhan tenaga kerja sektoral nasional untuk membantu pemerintah daerah dalam menyusun dokumen Rencana Tenaga Kerja Daerah (RTKD) secara lebih presisi.</p><p>Data proyeksi tersebut juga terhubung dengan katalog pembelajaran dan Perpustakaan Digital SIRENATA agar aparatur daerah dapat langsung mengakses pedoman metodologi terbaru.</p><p>Langkah ini menjadi bagian dari upaya jangka panjang menyelaraskan RPJMD, RTKD, serta kebijakan perluasan kesempatan kerja antarwilayah.</p>',
                ],
                [
                    'slug'         => 'kajian-dinamika-pasar-kerja-dan-transformasi-ekonomi-hijau-2026',
                    'title'        => 'Kajian Dinamika Pasar Kerja dan Kebutuhan Talenta Ekonomi Hijau Indonesia 2026',
                    'category'     => 'Analisis Ketenagakerjaan',
                    'author_name'  => 'Analisis Ketenagakerjaan · Pusrenaker',
                    'image_path'   => 'images/gedung_kemnaker_bg.webp',
                    'views'        => 612,
                    'tags'         => 'Ekonomi Hijau, Pasar Kerja, Kajian Pusrenaker',
                    'published_at' => now()->subDays(18)->toDateString(),
                    'excerpt'      => 'Divisi Analisis Ketenagakerjaan memetakan sektor pertumbuhan baru yang mendorong permintaan tenaga kerja berketerampilan hijau dan digital.',
                    'content'      => '<p>Transisi menuju ekonomi rendah karbon dan percepatan digitalisasi industri menciptakan kebutuhan jabatan baru di bidang energi terbarukan, efisiensi manufaktur, serta layanan berbasis data.</p><p>Kajian yang disusun Divisi Analisis Ketenagakerjaan Pusrenaker merangkum tren penyerapan tenaga kerja per sektor sekaligus rekomendasi penyesuaian kurikulum pelatihan kerja nasional.</p><p>Ringkasan eksekutif dan bahan paparan kajian kini tersedia bagi seluruh pengguna terdaftar di Perpustakaan Digital SIRENATA.</p>',
                ],
                [
                    'slug'         => 'pendampingan-penyusunan-rtk-mikro-perusahaan-sektor-logistik',
                    'title'        => 'Pendampingan Teknis Penyusunan RTK Mikro bagi Perusahaan Sektor Logistik dan Jasa',
                    'category'     => 'Tim Mikro',
                    'author_name'  => 'Tim Mikro · Pusrenaker',
                    'image_path'   => 'images/onboarding_swasta_bg.jpg',
                    'views'        => 488,
                    'tags'         => 'RTK Mikro, Logistik, Pendampingan Teknis',
                    'published_at' => now()->subDays(22)->toDateString(),
                    'excerpt'      => 'Tim Mikro Pusrenaker memfasilitasi penyusunan analisis beban kerja dan formasi jabatan bagi pelaku industri logistik dan layanan modern.',
                    'content'      => '<p>Pertumbuhan sektor logistik, pergudangan, dan layanan digital menuntut perusahaan memiliki perencanaan kebutuhan pegawai yang adaptif terhadap fluktuasi permintaan.</p><p>Dalam sesi pendampingan teknis, Tim Mikro memaparkan langkah praktis penyusunan profil kompetensi jabatan, analisis rasio produktivitas, serta mekanisme pelaporan dokumen RTK Mikro.</p><p>Perusahaan peserta juga dibekali akses simulasi template lembar kerja yang dapat langsung diterapkan pada unit SDM masing-masing.</p>',
                ],
                [
                    'slug'         => 'sinkronisasi-data-rtkd-provinsi-dan-kabupaten-kota-wilayah-timur',
                    'title'        => 'Sinkronisasi Data RTKD Provinsi dan Kabupaten/Kota Wilayah Tengah dan Timur',
                    'category'     => 'Tim Makro',
                    'author_name'  => 'Tim Makro · Pusrenaker',
                    'image_path'   => 'storage/course-images/ilustrasi-perencana-tenaga-kerja.jpg',
                    'views'        => 431,
                    'tags'         => 'RTKD, Sinkronisasi Data, Daerah',
                    'published_at' => now()->subDays(27)->toDateString(),
                    'excerpt'      => 'Forum koordinasi lintas daerah memperkuat konsistensi indikator demografi, angkatan kerja, dan target penyerapan tenaga kerja daerah.',
                    'content'      => '<p>Tim Makro Pusrenaker menggelar forum sinkronisasi bersama perwakilan dinas ketenagakerjaan provinsi dan kabupaten/kota wilayah tengah dan timur Indonesia.</p><p>Kegiatan berfokus pada penyelarasan sumber data kependudukan, proyeksi PDRB sektoral, serta standardisasi format dokumen RTKD yang diunggah melalui portal SIRENATA.</p><p>Melalui konsolidasi data yang konsisten, pemantauan capaian perencanaan ketenagakerjaan nasional dapat dilakukan lebih cepat dan transparan.</p>',
                ],
                [
                    'slug'         => 'evaluasi-sembilan-indikator-utama-ipk-semester-berjalan',
                    'title'        => 'Evaluasi Sembilan Indikator Utama Indeks Pembangunan Ketenagakerjaan Semester Berjalan',
                    'category'     => 'Analisis Ketenagakerjaan',
                    'author_name'  => 'Analisis Ketenagakerjaan · Pusrenaker',
                    'image_path'   => 'storage/course-images/ilustrasi-pekerja-industri.jpg',
                    'views'        => 546,
                    'tags'         => 'IPK, Evaluasi, Indikator Ketenagakerjaan',
                    'published_at' => now()->subDays(33)->toDateString(),
                    'excerpt'      => 'Pemantauan berkala indikator IPK membantu daerah mengidentifikasi dimensi prioritas peningkatan kualitas dan perlindungan tenaga kerja.',
                    'content'      => '<p>Indeks Pembangunan Ketenagakerjaan (IPK) menjadi tolok ukur komprehensif untuk menilai keberhasilan pembangunan ketenagakerjaan di tingkat nasional maupun provinsi.</p><p>Divisi Analisis Ketenagakerjaan memfasilitasi telaah sembilan dimensi utama mulai dari perencanaan tenaga kerja, penduduk dan tenaga kerja, kesempatan kerja, hingga jaminan sosial tenaga kerja.</p><p>Hasil evaluasi digunakan sebagai masukan strategis bagi penyusunan rencana kerja pemerintah daerah pada periode berikutnya.</p>',
                ],
                [
                    'slug'         => 'panduan-pemetaan-kompetensi-sdm-industri-manufaktur-berbasis-rtk-mikro',
                    'title'        => 'Panduan Pemetaan Kompetensi SDM Industri Manufaktur Berbasis Instrumen RTK Mikro',
                    'category'     => 'Tim Mikro',
                    'author_name'  => 'Tim Mikro · Pusrenaker',
                    'image_path'   => 'storage/course-images/ilustrasi-tenaga-kerja-terampil.jpg',
                    'views'        => 394,
                    'tags'         => 'Kompetensi SDM, Manufaktur, RTK Mikro',
                    'published_at' => now()->subDays(40)->toDateString(),
                    'excerpt'      => 'Instrumen RTK Mikro membantu perusahaan menyelaraskan rencana rekrutmen, pelatihan internal, dan pengembangan karier tenaga kerja.',
                    'content'      => '<p>Perubahan teknologi produksi di sektor manufaktur memerlukan pemetaan ulang kesenjangan kompetensi tenaga kerja secara berkala agar produktivitas perusahaan tetap terjaga.</p><p>Tim Mikro Pusrenaker menerbitkan panduan operasional yang memadukan standar kompetensi kerja nasional dengan proyeksi formasi jabatan lima tahunan di tingkat perusahaan.</p><p>Panduan lengkap beserta contoh studi kasus dapat dipelajari melalui kursus daring RTK Mikro pada LMS SIRENATA.</p>',
                ],
            ];

            foreach ($seedNews as $row) {
                LandingNews::create(array_merge($row, [
                    'status' => LandingNews::STATUS_PUBLISHED,
                ]));
            }
        }

        if (LandingGalleryVideo::count() === 0) {
            LandingGalleryVideo::create([
                'title'       => 'Mengenal Ekosistem SIRENATA Kemnaker RI',
                'description' => 'Saksikan pengenalan singkat layanan perencanaan tenaga kerja nasional, bimbingan teknis berbasis gelombang, dan integrasi data ketenagakerjaan daerah.',
                'video_path'  => 'images/contoh_video.mp4',
                'is_active'   => true,
            ]);
        }

        if (LandingGalleryItem::count() === 0) {
            $seedPhotos = [
                ['category' => 'Rencana Tenaga Kerja', 'image_path' => 'storage/course-images/ilustrasi-perencana-tenaga-kerja.jpg', 'days_ago' => 2,  'likes' => 84,  'aspect' => 'aspect-[4/3]'],
                ['category' => 'Seminar & Forum',      'image_path' => 'storage/course-images/ilustrasi-pekerja-industri.jpg',        'days_ago' => 4,  'likes' => 112, 'aspect' => 'aspect-[4/5]'],
                ['category' => 'Bimbingan Teknis',     'image_path' => 'storage/course-images/ilustrasi-tenaga-kerja-terampil.jpg',   'days_ago' => 6,  'likes' => 96,  'aspect' => 'aspect-square'],
                ['category' => 'Rencana Tenaga Kerja', 'image_path' => 'images/onboarding_instansi_bg.jpg',                           'days_ago' => 9,  'likes' => 73,  'aspect' => 'aspect-[4/5]'],
                ['category' => 'Seminar & Forum',      'image_path' => 'images/onboarding_swasta_bg.jpg',                             'days_ago' => 12, 'likes' => 65,  'aspect' => 'aspect-[4/3]'],
                ['category' => 'Bimbingan Teknis',     'image_path' => 'images/login.jpg',                                            'days_ago' => 15, 'likes' => 128, 'aspect' => 'aspect-[4/5]'],
                ['category' => 'Rencana Tenaga Kerja', 'image_path' => 'images/gedung_kemnaker_bg.webp',                              'days_ago' => 18, 'likes' => 145, 'aspect' => 'aspect-[16/10]'],
                ['category' => 'Bimbingan Teknis',     'image_path' => 'storage/zoom-proofs/demo_zoom_bimtek_screenshot.jpg',         'days_ago' => 21, 'likes' => 91,  'aspect' => 'aspect-[4/3]'],
                ['category' => 'Seminar & Forum',      'image_path' => 'images/cta_pekerja_bg.webp',                                  'days_ago' => 25, 'likes' => 78,  'aspect' => 'aspect-square'],
                ['category' => 'Rencana Tenaga Kerja', 'image_path' => 'storage/course-images/ilustrasi-perencana-tenaga-kerja.jpg',  'days_ago' => 29, 'likes' => 59,  'aspect' => 'aspect-[4/5]'],
                ['category' => 'Seminar & Forum',      'image_path' => 'storage/course-images/ilustrasi-tenaga-kerja-terampil.jpg',   'days_ago' => 33, 'likes' => 67,  'aspect' => 'aspect-[4/3]'],
                ['category' => 'Bimbingan Teknis',     'image_path' => 'images/onboarding_instansi_bg.jpg',                           'days_ago' => 38, 'likes' => 82,  'aspect' => 'aspect-square'],
            ];

            foreach ($seedPhotos as $p) {
                LandingGalleryItem::create([
                    'category'      => $p['category'],
                    'category_slug' => Str::slug($p['category']),
                    'image_path'    => $p['image_path'],
                    'aspect'        => $p['aspect'],
                    'status'        => LandingGalleryItem::STATUS_PUBLISHED,
                    'taken_at'      => now()->subDays($p['days_ago'])->toDateString(),
                    'likes'         => $p['likes'],
                ]);
            }
        }
    }
}

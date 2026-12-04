<?php

namespace Modules\LMS\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\LMS\Models\BimtekEvent;
use Modules\LMS\Models\BimtekInstructorEvaluation;
use Modules\LMS\Models\BimtekSessionAttendance;
use Modules\LMS\Models\Course;
use Modules\LMS\Models\PostTest;
use Modules\LMS\Models\SectionZoomProof;
use Modules\LMS\Models\StudentContentProgress;
use Modules\LMS\Services\PostTestService;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        // 16 Kursus Realistis: 4 Kursus Saya (Enrolled) & 12 Katalog (Un-enrolled)
        $courseData = [
            // =========================================================================
            // 5 KURSUS SAYA (TERDAFTAR)
            // =========================================================================
            [
                'name'        => 'Rencana Tenaga Kerja Mikro Perusahaan',
                'category'    => 'Perencanaan',
                'audience'    => 'swasta',
                'description' => 'Panduan penyusunan dokumen Rencana Tenaga Kerja (RTK) Mikro perusahaan meliputi pemetaan jabatan, proyeksi kebutuhan SDM, dan pelaporan berkala.',
                'is_enrolled' => true,
                'target_pct'  => 0, // Sedang Berlangsung, 0% (belum ada materi dibaca / belum mulai belajar)
                'bimtek'      => [
                    'batch_name'               => 'Penyusunan Rencana Tenaga Kerja Mikro Wilayah Barat & Timur',
                    'batch_code'               => 'RTK-MIKRO-DEMO-2026-I',
                    'wave_number'              => 1,
                    'wave_year'                => 2026,
                    'execution_type'           => 'online',
                    'status'                   => 'ongoing',
                    'start_date'               => now()->setTime(8, 30),
                    'end_date'                 => now()->addDays(2)->setTime(16, 0),
                    'registration_start_at'    => now()->subDays(10)->setTime(8, 0),
                    'registration_end_at'      => now()->subDays(1)->setTime(23, 59),
                    'assessment_start_at'      => now()->addDays(3)->setTime(8, 0),
                    'assessment_end_at'        => now()->addDays(6)->setTime(23, 59),
                    'zoom_url'                 => 'https://zoom.us/j/1234567800',
                    'zoom_meeting_id'          => '891 2345 6700',
                    'zoom_passcode'            => 'MIKRO2026',
                    'zoom_attendance_code'     => 'MIKRO01',
                    'zoom_scheduled_at'        => now()->subMinutes(30)->second(0),
                    'zoom_end_at'              => now()->addHours(6)->second(0),
                    'zoom_attendance_start_at' => now()->subMinutes(45)->second(0),
                    'zoom_attendance_end_at'   => now()->addHours(6)->addMinutes(25)->second(0),
                    'quota'                    => 100,
                    'description'              => 'Pelatihan teknis penyusunan Rencana Tenaga Kerja Mikro perusahaan berbasis kompetensi.',
                ],
            ],
            [
                'name'        => 'Perencanaan Tenaga Kerja Makro',
                'category'    => 'Perencanaan',
                'description' => 'Mempelajari metodologi penyusunan rencana tenaga kerja makro pada level nasional dan daerah dengan indikator demografi dan ketenagakerjaan komprehensif.',
                'is_enrolled' => true,
                'target_pct'  => 50,
                'bimtek'      => [
                    'batch_name'               => 'Perencanaan Tenaga Kerja Makro Wilayah Barat & Tengah',
                    'batch_code'               => 'PTK-MAKRO-2026-I',
                    'wave_number'              => 1,
                    'wave_year'                => 2026,
                    'execution_type'           => 'online',
                    'status'                   => 'ongoing',
                    'start_date'               => now()->subDays(4)->setTime(8, 30),
                    'end_date'                 => now()->addDays(4)->setTime(16, 0),
                    'registration_start_at'    => now()->subDays(14)->setTime(8, 0),
                    'registration_end_at'      => now()->subDays(5)->setTime(23, 59),
                    'assessment_start_at'      => now()->addDays(5)->setTime(8, 0),
                    'assessment_end_at'        => now()->addDays(8)->setTime(23, 59),
                    'zoom_url'                 => 'https://zoom.us/j/1234567890',
                    'zoom_meeting_id'          => '891 2345 6789',
                    'zoom_passcode'            => 'MAKRO2026',
                    'zoom_attendance_code'     => 'MAKRO99',
                    'zoom_scheduled_at'        => now()->subMinutes(30)->second(0),
                    'zoom_end_at'              => now()->addHours(6)->second(0),
                    'zoom_attendance_start_at' => now()->subMinutes(45)->second(0),
                    'zoom_attendance_end_at'   => now()->addHours(6)->addMinutes(25)->second(0),
                    'quota'                    => 100,
                    'description'              => 'Pelatihan intensif penyusunan dokumen perencanaan tenaga kerja makro lima tahunan.',
                ],
            ],
            [
                'name'             => 'Indeks Pembangunan Ketenagakerjaan (IPK)',
                'category'         => 'Perkiraan',
                'description'      => 'Kajian mendalam mengenai pengukuran performa indikator pembangunan ketenagakerjaan secara komprehensif antarprovinsi dan kabupaten/kota.',
                'is_enrolled'      => true,
                'target_pct'       => 80, // Sedang memasuki Masa Evaluasi (semua agenda harian tuntas, Evaluasi Akhir & Narasumber belum dikerjakan)
                'evaluation_ready' => true,
                'bimtek'           => [
                    'batch_name'            => 'Penilaian Indeks Pembangunan Ketenagakerjaan Wilayah Tengah & Timur',
                    'batch_code'            => 'IPK-DAERAH-2026-II',
                    'wave_number'           => 2,
                    'wave_year'             => 2026,
                    'execution_type'        => 'online',
                    'status'                => 'ongoing',
                    'start_date'            => now()->subDays(12)->setTime(8, 30),
                    'end_date'              => now()->subDays(1)->setTime(16, 0),
                    'registration_start_at' => now()->subDays(22)->setTime(8, 0),
                    'registration_end_at'   => now()->subDays(13)->setTime(23, 59),
                    'assessment_start_at'   => now()->subDays(1)->setTime(16, 1),
                    'assessment_end_at'     => now()->addDays(4)->setTime(23, 59),
                    'zoom_url'              => 'https://zoom.us/j/9876543210',
                    'zoom_meeting_id'       => '987 6543 2100',
                    'zoom_passcode'         => 'IPK2026',
                    'zoom_attendance_code'  => 'IPK88',
                    'zoom_scheduled_at'     => now()->subDays(3)->setTime(9, 0),
                    'zoom_end_at'           => now()->subDays(3)->setTime(11, 30),
                    'quota'                 => 100,
                    'description'           => 'Panduan pengukuran 9 indikator utama penyusun Indeks Pembangunan Ketenagakerjaan.',
                ],
            ],
            [
                'name'        => 'Implementasi Sistem Merit dalam Manajemen ASN',
                'category'    => 'Perpres',
                'description' => 'Penerapan kualifikasi, kompetensi, dan kinerja secara adil dalam pengembangan karier dan penataan talenta aparatur sipil negara.',
                'is_enrolled' => true,
                'target_pct'  => 0,
                'bimtek'      => [
                    'batch_name'            => 'Implementasi Sistem Merit dalam Manajemen ASN Wilayah Barat & Timur',
                    'batch_code'            => 'MERIT-ASN-2026',
                    'wave_number'           => 1,
                    'wave_year'             => 2026,
                    'execution_type'        => 'online',
                    'status'                => 'open_registration',
                    'start_date'            => now()->addDays(7)->setTime(8, 30),
                    'end_date'              => now()->addDays(21)->setTime(16, 0),
                    'registration_start_at' => now()->subDays(3)->setTime(8, 0),
                    'registration_end_at'   => now()->addDays(6)->setTime(23, 59),
                    'zoom_url'              => 'https://zoom.us/j/5551234567',
                    'zoom_meeting_id'       => '555 1234 5678',
                    'zoom_passcode'         => 'MERIT26',
                    'zoom_attendance_code'  => 'MERIT77',
                    'zoom_scheduled_at'     => now()->addDays(9)->setTime(9, 0),
                    'zoom_end_at'           => now()->addDays(9)->setTime(12, 0),
                    'quota'                 => 100,
                    'description'           => 'Sosialisasi dan asistensi penerapan 8 aspek sistem merit di instansi pemerintah daerah.',
                ],
            ],
            [
                'name'        => 'Audit dan Pengawasan Ketenagakerjaan Sektoral',
                'category'    => 'Praktik',
                'description' => 'Standar operasional prosedur pengawasan norma kerja, Keselamatan dan Kesehatan Kerja (K3) serta penegakan hukum ketenagakerjaan di berbagai sektor.',
                'is_enrolled' => true,
                'target_pct'  => 100, // Selesai / Lulus
                'bimtek'      => [
                    'batch_name'            => 'Audit dan Pengawasan Ketenagakerjaan Sektoral Wilayah Timur',
                    'batch_code'            => 'AUDIT-K3-2026-I',
                    'wave_number'           => 1,
                    'wave_year'             => 2026,
                    'execution_type'        => 'online',
                    'status'                => 'completed',
                    'start_date'            => now()->subDays(20)->setTime(8, 30),
                    'end_date'              => now()->subDays(5)->setTime(16, 0),
                    'registration_start_at' => now()->subDays(30)->setTime(8, 0),
                    'registration_end_at'   => now()->subDays(21)->setTime(23, 59),
                    'assessment_start_at'   => now()->subDays(4)->setTime(8, 0),
                    'assessment_end_at'     => now()->subDays(1)->setTime(23, 59),
                    'zoom_url'              => 'https://zoom.us/j/9998887776',
                    'zoom_meeting_id'       => '999 8887 7776',
                    'zoom_passcode'         => 'AUDIT2026',
                    'quota'                 => 100,
                    'description'           => 'Pelatihan pengawasan norma kerja dan SMK3 sektor industri manufaktur dan jasa.',
                ],
            ],

            // =========================================================================
            // 9 EVENT KATALOG FOKUS: RTK MAKRO, RTK MIKRO & PENILAIAN IPK
            // =========================================================================

            // --- 6 Event Bimtek Online (Pendaftaran Buka - 3 Agenda = 3 Hari Pelaksanaan Konsisten) ---
            [
                'name'        => 'Penyusunan Rencana Tenaga Kerja Makro Daerah',
                'category'    => 'Perencanaan',
                'audience'    => 'instansi',
                'description' => 'Panduan perumusan dokumen Rencana Tenaga Kerja (RTK) Makro provinsi dan kabupaten/kota berbasis proyeksi demografi, angkatan kerja, dan struktur ekonomi daerah.',
                'is_enrolled' => false,
                'bimtek'      => [
                    'batch_name'            => 'Penyusunan Rencana Tenaga Kerja Makro Wilayah Barat & Tengah',
                    'batch_code'            => 'RTK-MAKRO-JWA-2026-I',
                    'wave_number'           => 1,
                    'wave_year'             => 2026,
                    'execution_type'        => 'online',
                    'status'                => 'open_registration',
                    'start_date'            => now()->addDays(10)->setTime(8, 30),
                    'end_date'              => now()->addDays(12)->setTime(16, 0),
                    'registration_start_at' => now()->subDays(2)->setTime(8, 0),
                    'registration_end_at'   => now()->addDays(9)->setTime(23, 59),
                    'zoom_url'              => 'https://zoom.us/j/1112223334',
                    'zoom_meeting_id'       => '111 2223 3344',
                    'zoom_passcode'         => 'RTKMAKRO1',
                    'zoom_attendance_code'  => 'RTKM11',
                    'zoom_scheduled_at'     => now()->addDays(10)->setTime(9, 0),
                    'zoom_end_at'           => now()->addDays(12)->setTime(11, 0),
                    'quota'                 => 60,
                    'description'           => 'Bimbingan teknis penyusunan dokumen Rencana Tenaga Kerja Makro bagi Disnaker dan Bappeda.',
                ],
            ],
            [
                'name'        => 'Proyeksi Persediaan dan Kebutuhan Tenaga Kerja Makro',
                'category'    => 'Perencanaan',
                'audience'    => 'instansi',
                'description' => 'Metodologi penghitungan proyeksi persediaan dan kebutuhan tenaga kerja makro sektoral lima tahunan sebagai acuan kebijakan daerah.',
                'is_enrolled' => false,
                'bimtek'      => [
                    'batch_name'            => 'Penyusunan Rencana Tenaga Kerja Makro Wilayah Tengah & Timur',
                    'batch_code'            => 'RTK-MAKRO-SMT-2026-II',
                    'wave_number'           => 2,
                    'wave_year'             => 2026,
                    'execution_type'        => 'online',
                    'status'                => 'open_registration',
                    'start_date'            => now()->addDays(12)->setTime(8, 30),
                    'end_date'              => now()->addDays(14)->setTime(16, 0),
                    'registration_start_at' => now()->subDays(1)->setTime(8, 0),
                    'registration_end_at'   => now()->addDays(11)->setTime(23, 59),
                    'zoom_url'              => 'https://zoom.us/j/2223334445',
                    'zoom_meeting_id'       => '222 3334 4455',
                    'zoom_passcode'         => 'RTKMAKRO2',
                    'zoom_attendance_code'  => 'RTKM22',
                    'zoom_scheduled_at'     => now()->addDays(12)->setTime(9, 0),
                    'zoom_end_at'           => now()->addDays(14)->setTime(11, 0),
                    'quota'                 => 50,
                    'description'           => 'Pendalaman teknis pemodelan proyeksi tenaga kerja makro sektoral di wilayah Sumatera.',
                ],
            ],
            [
                'name'        => 'Penyusunan Rencana Tenaga Kerja Mikro Perusahaan',
                'category'    => 'Perencanaan',
                'audience'    => 'swasta',
                'description' => 'Tata cara penyusunan dokumen Rencana Tenaga Kerja (RTK) Mikro perusahaan mencakup pemetaan jabatan, kebutuhan SDM, pelatihan, dan pelaporan berkala.',
                'is_enrolled' => false,
                'bimtek'      => [
                    'batch_name'            => 'Penyusunan Rencana Tenaga Kerja Mikro Wilayah Barat & Tengah',
                    'batch_code'            => 'RTK-MIKRO-JKB-2026-I',
                    'wave_number'           => 1,
                    'wave_year'             => 2026,
                    'execution_type'        => 'online',
                    'status'                => 'open_registration',
                    'start_date'            => now()->addDays(14)->setTime(8, 30),
                    'end_date'              => now()->addDays(16)->setTime(16, 0),
                    'registration_start_at' => now()->subDays(3)->setTime(8, 0),
                    'registration_end_at'   => now()->addDays(13)->setTime(23, 59),
                    'zoom_url'              => 'https://zoom.us/j/3334445556',
                    'zoom_meeting_id'       => '333 4445 5566',
                    'zoom_passcode'         => 'RTKMIKRO1',
                    'zoom_attendance_code'  => 'MIKRO11',
                    'zoom_scheduled_at'     => now()->addDays(14)->setTime(9, 0),
                    'zoom_end_at'           => now()->addDays(16)->setTime(11, 0),
                    'quota'                 => 80,
                    'description'           => 'Asistensi penyusunan dan pelaporan Rencana Tenaga Kerja Mikro bagi perusahaan dan instansi pembina.',
                ],
            ],
            [
                'name'        => 'Perencanaan Kebutuhan dan Kompetensi Tenaga Kerja Mikro',
                'category'    => 'Perencanaan',
                'audience'    => 'swasta',
                'description' => 'Analisis beban kerja, proyeksi kebutuhan formasi jabatan, dan strategi pengembangan kompetensi SDM dalam penyusunan RTK Mikro.',
                'is_enrolled' => false,
                'bimtek'      => [
                    'batch_name'            => 'Penyusunan Rencana Tenaga Kerja Mikro Wilayah Tengah & Timur',
                    'batch_code'            => 'RTK-MIKRO-JBN-2026-II',
                    'wave_number'           => 2,
                    'wave_year'             => 2026,
                    'execution_type'        => 'online',
                    'status'                => 'open_registration',
                    'start_date'            => now()->addDays(16)->setTime(8, 30),
                    'end_date'              => now()->addDays(18)->setTime(16, 0),
                    'registration_start_at' => now()->subDays(2)->setTime(8, 0),
                    'registration_end_at'   => now()->addDays(15)->setTime(23, 59),
                    'zoom_url'              => 'https://zoom.us/j/4445556667',
                    'zoom_meeting_id'       => '444 5556 6677',
                    'zoom_passcode'         => 'RTKMIKRO2',
                    'zoom_attendance_code'  => 'MIKRO22',
                    'zoom_scheduled_at'     => now()->addDays(16)->setTime(9, 0),
                    'zoom_end_at'           => now()->addDays(18)->setTime(11, 0),
                    'quota'                 => 70,
                    'description'           => 'Penguatan penyusunan RTK Mikro berbasis kompetensi dan proyeksi jabatan perusahaan.',
                ],
            ],
            [
                'name'        => 'Penilaian Indeks Pembangunan Ketenagakerjaan (IPK) Tingkat Provinsi',
                'category'    => 'Perkiraan',
                'audience'    => 'instansi',
                'description' => 'Panduan teknis penghitungan dan penilaian 9 indikator utama Indeks Pembangunan Ketenagakerjaan (IPK) secara akurat dan terverifikasi.',
                'is_enrolled' => false,
                'bimtek'      => [
                    'batch_name'            => 'Penilaian Indeks Pembangunan Ketenagakerjaan Wilayah Barat & Timur',
                    'batch_code'            => 'IPK-NILAI-SLW-2026-I',
                    'wave_number'           => 1,
                    'wave_year'             => 2026,
                    'execution_type'        => 'online',
                    'status'                => 'open_registration',
                    'start_date'            => now()->addDays(18)->setTime(8, 30),
                    'end_date'              => now()->addDays(20)->setTime(16, 0),
                    'registration_start_at' => now()->subDays(3)->setTime(8, 0),
                    'registration_end_at'   => now()->addDays(17)->setTime(23, 59),
                    'zoom_url'              => 'https://zoom.us/j/5556667778',
                    'zoom_meeting_id'       => '555 6667 7788',
                    'zoom_passcode'         => 'IPKNILAI1',
                    'zoom_attendance_code'  => 'IPK11',
                    'zoom_scheduled_at'     => now()->addDays(18)->setTime(9, 0),
                    'zoom_end_at'           => now()->addDays(20)->setTime(11, 0),
                    'quota'                 => null,
                    'description'           => 'Bimbingan teknis penilaian dan penghitungan skor Indeks Pembangunan Ketenagakerjaan daerah.',
                ],
            ],
            [
                'name'        => 'Verifikasi Indikator Utama Indeks Pembangunan Ketenagakerjaan (IPK)',
                'category'    => 'Perkiraan',
                'audience'    => 'instansi',
                'description' => 'Teknik validasi data dukung, pembobotan indikator, dan penyusunan rekomendasi perbaikan capaian Penilaian IPK tahunan.',
                'is_enrolled' => false,
                'bimtek'      => [
                    'batch_name'            => 'Penilaian Indeks Pembangunan Ketenagakerjaan Wilayah Tengah & Timur',
                    'batch_code'            => 'IPK-NILAI-JWA-2026-II',
                    'wave_number'           => 2,
                    'wave_year'             => 2026,
                    'execution_type'        => 'online',
                    'status'                => 'open_registration',
                    'start_date'            => now()->addDays(20)->setTime(8, 30),
                    'end_date'              => now()->addDays(22)->setTime(16, 0),
                    'registration_start_at' => now()->subDays(4)->setTime(8, 0),
                    'registration_end_at'   => now()->addDays(19)->setTime(23, 59),
                    'zoom_url'              => 'https://zoom.us/j/6667778889',
                    'zoom_meeting_id'       => '666 7778 8899',
                    'zoom_passcode'         => 'IPKNILAI2',
                    'zoom_attendance_code'  => 'IPK22',
                    'zoom_scheduled_at'     => now()->addDays(20)->setTime(9, 0),
                    'zoom_end_at'           => now()->addDays(22)->setTime(11, 0),
                    'quota'                 => 60,
                    'description'           => 'Verifikasi dan validasi indikator penyusun Penilaian Indeks Pembangunan Ketenagakerjaan.',
                ],
            ],

            // --- 3 Event Bimtek Online (Sedang Berlangsung - 3 Agenda = 3 Hari Pelaksanaan Konsisten) ---
            [
                'name'        => 'Monitoring dan Evaluasi Rencana Tenaga Kerja Makro Daerah',
                'category'    => 'Perencanaan',
                'audience'    => 'instansi',
                'description' => 'Mekanisme pemantauan ketercapaian target Rencana Tenaga Kerja Makro serta penyelarasan data ketenagakerjaan antarperangkat daerah.',
                'is_enrolled' => false,
                'bimtek'      => [
                    'batch_name'            => 'Monitoring Rencana Tenaga Kerja Makro Wilayah Barat & Timur',
                    'batch_code'            => 'RTK-MAKRO-KLM-2026-I',
                    'wave_number'           => 1,
                    'wave_year'             => 2026,
                    'execution_type'        => 'online',
                    'status'                => 'ongoing',
                    'start_date'            => now()->subDays(1)->setTime(8, 30),
                    'end_date'              => now()->addDays(1)->setTime(16, 0),
                    'registration_start_at' => now()->subDays(10)->setTime(8, 0),
                    'registration_end_at'   => now()->subDays(2)->setTime(23, 59),
                    'zoom_url'              => 'https://zoom.us/j/7771112223',
                    'zoom_meeting_id'       => '777 1112 2233',
                    'zoom_passcode'         => 'RTKMKL1',
                    'zoom_attendance_code'  => 'KL77',
                    'zoom_scheduled_at'     => now()->subDays(1)->setTime(9, 0),
                    'zoom_end_at'           => now()->addDays(1)->setTime(11, 0),
                    'quota'                 => 50,
                    'description'           => 'Bimbingan teknis monitoring dan evaluasi capaian Rencana Tenaga Kerja Makro wilayah Kalimantan.',
                ],
            ],
            [
                'name'        => 'Asistensi Pelaporan Rencana Tenaga Kerja Mikro Sektoral',
                'category'    => 'Perencanaan',
                'audience'    => 'swasta',
                'description' => 'Panduan verifikasi dokumen Rencana Tenaga Kerja Mikro perusahaan serta integrasi pelaporan tahunan melalui platform SIRENATA.',
                'is_enrolled' => false,
                'bimtek'      => [
                    'batch_name'            => 'Pelaporan Rencana Tenaga Kerja Mikro Wilayah Barat & Timur',
                    'batch_code'            => 'RTK-MIKRO-SMR-2026-I',
                    'wave_number'           => 1,
                    'wave_year'             => 2026,
                    'execution_type'        => 'online',
                    'status'                => 'ongoing',
                    'start_date'            => now()->subDays(1)->setTime(8, 30),
                    'end_date'              => now()->addDays(1)->setTime(16, 0),
                    'registration_start_at' => now()->subDays(10)->setTime(8, 0),
                    'registration_end_at'   => now()->subDays(2)->setTime(23, 59),
                    'zoom_url'              => 'https://zoom.us/j/8882223334',
                    'zoom_meeting_id'       => '888 2223 3344',
                    'zoom_passcode'         => 'RTKMSMR1',
                    'zoom_attendance_code'  => 'SMR88',
                    'zoom_scheduled_at'     => now()->subDays(1)->setTime(9, 0),
                    'zoom_end_at'           => now()->addDays(1)->setTime(11, 0),
                    'quota'                 => 60,
                    'description'           => 'Asistensi pelaporan Rencana Tenaga Kerja Mikro perusahaan lintas sektor di wilayah Sumatera.',
                ],
            ],
            [
                'name'        => 'Evaluasi dan Validasi Data Penilaian Indeks Pembangunan Ketenagakerjaan',
                'category'    => 'Perkiraan',
                'audience'    => 'instansi',
                'description' => 'Standar audit kualitas data indikator Penilaian IPK serta penyusunan laporan evaluasi kinerja pembangunan ketenagakerjaan daerah.',
                'is_enrolled' => false,
                'bimtek'      => [
                    'batch_name'            => 'Validasi Penilaian Indeks Pembangunan Ketenagakerjaan Wilayah Barat & Tengah',
                    'batch_code'            => 'IPK-NILAI-TMP-2026-I',
                    'wave_number'           => 1,
                    'wave_year'             => 2026,
                    'execution_type'        => 'online',
                    'status'                => 'ongoing',
                    'start_date'            => now()->subDays(1)->setTime(8, 30),
                    'end_date'              => now()->addDays(1)->setTime(16, 0),
                    'registration_start_at' => now()->subDays(10)->setTime(8, 0),
                    'registration_end_at'   => now()->subDays(2)->setTime(23, 59),
                    'zoom_url'              => 'https://zoom.us/j/9993334445',
                    'zoom_meeting_id'       => '999 3334 4455',
                    'zoom_passcode'         => 'IPKTMP1',
                    'zoom_attendance_code'  => 'TMP99',
                    'zoom_scheduled_at'     => now()->subDays(1)->setTime(9, 0),
                    'zoom_end_at'           => now()->addDays(1)->setTime(11, 0),
                    'quota'                 => 45,
                    'description'           => 'Evaluasi dan validasi data Penilaian Indeks Pembangunan Ketenagakerjaan kawasan timur Indonesia.',
                ],
            ],
        ];

        // Arsipkan event katalog lama dari seeder sebelumnya agar katalog fokus pada RTK Makro, RTK Mikro & Penilaian IPK
        $legacyCatalogBatchCodes = [
            'AKPK-B1-2026',
            'RTKD-2026-I',
            'SMK3-A3-2026',
            'SIPKERJA-2026',
            'HKM-HI-B2',
            'PPMI-LTSA-2026',
            'PROD-NAS-2026-I',
            'BIGDATA-2026-I',
            'IKK-ERGO-2026-I',
            'PASAR-KERJA-2026-I',
        ];
        BimtekEvent::whereIn('batch_code', $legacyCatalogBatchCodes)->update([
            'status'            => 'completed',
            'end_date'          => now()->subDays(5)->setTime(16, 0),
            'assessment_end_at' => now()->subDays(2)->setTime(23, 59),
        ]);

        // 4 Palet Warna Utama untuk Thumbnail UI Avatars
        $brandColors = [
            '13416B', // Navy
            '547996', // Slate Blue
            '8BB1CC', // Light Blue
            '79A736', // Muted Green
        ];

        // 1. Simpan Data Kursus & Bimtek Events
        foreach ($courseData as $index => $item) {
            $bgColor = $brandColors[$index % count($brandColors)];

            $words = explode(' ', trim($item['name']));
            $safeName = $words[0] . ' ' . ($words[1] ?? '');

            $course = Course::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'name'        => $item['name'],
                    'audience'    => $item['audience'] ?? 'instansi',
                    'thumbnail'   => 'https://ui-avatars.com/api/?name=' . urlencode($safeName) . '&background=' . $bgColor . '&color=fff&size=512&bold=true&length=2',
                    'description' => $item['description'],
                ]
            );

            // Buat atau perbarui Bimtek Event jika kursus ini memiliki program Bimtek
            if (!empty($item['bimtek'])) {
                $bimtekPayload = $item['bimtek'];
                $execStart = $bimtekPayload['start_date'] ?? null;
                $execEnd = $bimtekPayload['end_date'] ?? $execStart;

                // Pastikan urutan fase selalu konsisten: Pendaftaran < Pelaksanaan < Evaluasi & PPSDM
                if ($execStart && empty($bimtekPayload['registration_start_at'])) {
                    $bimtekPayload['registration_start_at'] = $execStart->copy()->subDays(10)->setTime(8, 0);
                }
                if ($execStart && empty($bimtekPayload['registration_end_at'])) {
                    $bimtekPayload['registration_end_at'] = $execStart->copy()->subDay()->setTime(23, 59);
                }
                if ($execEnd && empty($bimtekPayload['assessment_start_at'])) {
                    $bimtekPayload['assessment_start_at'] = $execEnd->copy()->addDay()->setTime(8, 0);
                }
                if ($execEnd && empty($bimtekPayload['assessment_end_at'])) {
                    $bimtekPayload['assessment_end_at'] = $execEnd->copy()->addDays(4)->setTime(23, 59);
                }

                BimtekEvent::updateOrCreate(
                    [
                        'batch_code' => $bimtekPayload['batch_code'],
                    ],
                    array_merge($bimtekPayload, [
                        'course_id' => $course->id,
                    ])
                );
            }
        }

        // 2. Jalankan Seeder Modul & Soal Evaluasi agar seluruh materi tersedia
        $this->call([
            CourseSectionSeeder::class,
            PostTestSeeder::class,
        ]);

        // 3. Logika Pendaftaran (Enrollment) User (Hanya local / testing)
        if (! app()->environment('local', 'testing')) {
            $this->command->info('CourseSeeder: katalog diperbarui, enrollment dilewati (production).');
            return;
        }

        $allCourses = Course::with(['sections.contents'])->get();
        $users = User::role('user')->get();
        if ($users->isEmpty()) {
            $users = User::all();
        }

        if ($users->isEmpty()) {
            $this->command->warn('Tidak ada user untuk di-enroll.');
            return;
        }

        // Mentor default untuk setiap kursus
        $firstUser = $users->first();
        foreach ($allCourses as $c) {
            $c->mentors()->syncWithoutDetaching([
                $firstUser->id => [
                    'is_active'  => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        // Pastikan file dummy jawaban tugas peserta tersedia untuk link pratinjau admin
        Storage::disk('public')->makeDirectory('assignments/demo');
        if (!Storage::disk('public')->exists('assignments/demo/Contoh_Jawaban_Tugas_Peserta.pdf')) {
            Storage::disk('public')->put(
                'assignments/demo/Contoh_Jawaban_Tugas_Peserta.pdf',
                "%PDF-1.4\n1 0 obj\n<< /Title (Contoh Lembar Jawaban Tugas Peserta) /Author (Peserta Bimtek) >>\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF"
            );
        }

        // Targetkan seluruh akun seeder role 'user' (agar akun manual uji coba tidak ikut ter-overwrite)
        $seededUsers = $users->filter(function ($u) {
            $email = strtolower((string) $u->email);
            return in_array($email, ['pusat@gmail.com', 'pusat2@gmail.com', 'pusat3@gmail.com'], true)
                || str_starts_with($email, 'user.');
        })->values();

        if ($seededUsers->isEmpty()) {
            $seededUsers = $users;
        }
        $seededUserIds = $seededUsers->pluck('id')->all();

        foreach ($courseData as $item) {
            $course = Course::where('slug', Str::slug($item['name']))->with(['sections.contents'])->first();
            if (!$course) {
                continue;
            }

            $orderedSections = $course->sections->sortBy('position')->values();
            $allSectionIds = $orderedSections->pluck('id')->toArray();
            $allContents = $orderedSections->flatMap->contents;
            $allContentIds = $allContents->pluck('id')->toArray();
            $allPostTests = PostTest::with('questions')->where('course_id', $course->id)->get();
            $allPostTestIds = $allPostTests->pluck('id')->toArray();

            $activeBimtek = !empty($item['bimtek']['batch_code'])
                ? BimtekEvent::where('batch_code', $item['bimtek']['batch_code'])->first()
                : null;
            if (!$activeBimtek && !empty($item['bimtek'])) {
                $activeBimtek = BimtekEvent::where('course_id', $course->id)->latest()->first();
            }
            $bimtekEventId = $activeBimtek?->id;

            if ($item['is_enrolled']) {
                // =============================================================
                // ENROLL KE KURSUS SAYA (1 Berlangsung: RTK Makro Nasional, 1 Masa Evaluasi: IPK, 1 Menunggu, 1 Selesai)
                // =============================================================
                $targetPct = $item['target_pct'] ?? 0;
                $isEvaluationReady = !empty($item['evaluation_ready']);

                if (!empty($allSectionIds)) {
                    SectionZoomProof::whereIn('course_section_id', $allSectionIds)
                        ->whereIn('user_id', $seededUserIds)
                        ->delete();
                }

                if ($isEvaluationReady && $bimtekEventId) {
                    BimtekInstructorEvaluation::where('bimtek_event_id', $bimtekEventId)
                        ->whereIn('user_id', $seededUserIds)
                        ->delete();
                }

                foreach ($seededUsers as $studentIdx => $student) {
                    // Reset status lama di pivot & progress konten untuk kursus ini
                    if (!empty($allContentIds)) {
                        StudentContentProgress::where('user_id', $student->id)
                            ->whereIn('section_content_id', $allContentIds)
                            ->delete();
                    }
                    if (!empty($allPostTestIds)) {
                        DB::table('post_test_results')
                            ->where('user_id', $student->id)
                            ->whereIn('post_test_id', $allPostTestIds)
                            ->delete();
                    }

                    $zoomAttended = 0;
                    $completedAt = null;

                    if ($isEvaluationReady) {
                        // Sedang Memasuki Masa Evaluasi: seluruh materi & evaluasi harian tuntas + Zoom hadir,
                        // namun Evaluasi Akhir & Evaluasi Narasumber sengaja belum dikerjakan
                        $status = 'in_progress';
                        $zoomAttended = 1;

                        foreach ($allContents as $content) {
                            StudentContentProgress::create([
                                'user_id'            => $student->id,
                                'section_content_id' => $content->id,
                                'completed_at'       => now()->subDays(2),
                            ]);
                        }

                        // Bukti Hadir Zoom terunggah di seluruh agenda
                        foreach ($orderedSections as $sec) {
                            SectionZoomProof::create([
                                'course_section_id' => $sec->id,
                                'user_id'           => $student->id,
                                'file_path'         => 'zoom-proofs/demo_zoom_bimtek_screenshot.jpg',
                                'notes'             => 'Hadir mengikuti sesi tatap muka Zoom hingga selesai.',
                                'status'            => 'verified',
                                'submitted_at'      => now()->subDays(2),
                            ]);
                        }

                        $sectionPostTests = $allPostTests->whereNotNull('course_section_id');
                        $postTestService = app(PostTestService::class);
                        foreach ($sectionPostTests as $pt) {
                            $row = [
                                'id'             => (string) Str::uuid(),
                                'user_id'        => $student->id,
                                'post_test_id'   => $pt->id,
                                'score'          => 88,
                                'ai_score'       => 88,
                                'final_score'    => 88,
                                'is_passed'      => 1,
                                'status'         => 'graded',
                                'grading_status' => 'PUBLISHED',
                                'graded_at'      => now()->subDays(2),
                                'completed_at'   => now()->subDays(2),
                                'created_at'     => now()->subDays(2),
                                'updated_at'     => now()->subDays(2),
                            ];

                            if ($pt->is_essay) {
                                $essayResponses = $pt->questions->values()->map(function ($q, $qIdx) use ($course) {
                                    return $qIdx === 0
                                        ? "Pada implementasi {$course->name}, instansi kami melakukan pemetaan regulasi, pengumpulan data primer lintas unit, analisis kebutuhan kompetensi, serta validasi indikator lapangan secara berkala."
                                        : "Mitigasi risiko ketidaksesuaian diterapkan melalui sinkronisasi data, koordinasi lintas unit, standardisasi SOP pelaporan, serta audit kepatuhan berkala.";
                                })->all();
                                $autoEval = $postTestService->autoGradeEssay($pt, $essayResponses);
                                $row['answers'] = json_encode($essayResponses);
                                $row['score'] = $autoEval['score'];
                                $row['ai_score'] = $autoEval['score'];
                                $row['final_score'] = $autoEval['score'];
                                $row['is_passed'] = $autoEval['is_passed'] ? 1 : 0;
                                $row['notes'] = $autoEval['notes'];
                            } elseif ($pt->is_file_upload) {
                                $samplePath = 'assignments/demo/Jawaban_Peserta_Sempurna_100.xlsx';
                                $autoEval = $postTestService->autoGradeFileUpload($pt, $samplePath);
                                $row['file_path'] = $samplePath;
                                $row['file_name'] = 'Kertas_Kerja_' . Str::slug(Str::limit($course->name, 20, ''), '_') . '.xlsx';
                                $row['score'] = $autoEval['score'];
                                $row['ai_score'] = $autoEval['score'];
                                $row['final_score'] = $autoEval['score'];
                                $row['is_passed'] = $autoEval['is_passed'] ? 1 : 0;
                                $row['notes'] = $autoEval['notes'];
                            }

                            DB::table('post_test_results')->insert($row);
                        }
                    } elseif ($targetPct >= 100) {
                        // Selesai / Lulus 100%
                        $status = 'completed';
                        $completedAt = now()->subDay();

                        // Selesaikan semua materi
                        foreach ($allContents as $content) {
                            StudentContentProgress::create([
                                'user_id'            => $student->id,
                                'section_content_id' => $content->id,
                                'completed_at'       => now()->subDays(2),
                            ]);
                        }

                        // Bukti Hadir Zoom terunggah di seluruh agenda
                        foreach ($orderedSections as $sec) {
                            SectionZoomProof::create([
                                'course_section_id' => $sec->id,
                                'user_id'           => $student->id,
                                'file_path'         => 'zoom-proofs/demo_zoom_bimtek_screenshot.jpg',
                                'notes'             => 'Hadir mengikuti sesi tatap muka Zoom hingga selesai.',
                                'status'            => 'verified',
                                'submitted_at'      => now()->subDays(2),
                            ]);
                        }

                        // Luluskan semua post test modul & evaluasi akhir menggunakan mesin koreksi otomatis
                        $postTestService = app(PostTestService::class);
                        foreach ($allPostTests as $pt) {
                            $row = [
                                'id'             => (string) Str::uuid(),
                                'user_id'        => $student->id,
                                'post_test_id'   => $pt->id,
                                'score'          => 90,
                                'ai_score'       => 90,
                                'final_score'    => 90,
                                'is_passed'      => 1,
                                'status'         => 'graded',
                                'grading_status' => 'PUBLISHED',
                                'graded_at'      => now()->subDay(),
                                'completed_at'   => now()->subDay(),
                                'created_at'     => now()->subDay(),
                                'updated_at'     => now()->subDay(),
                            ];

                            if ($pt->is_essay) {
                                $essayResponses = $pt->questions->values()->map(function ($q, $qIdx) use ($course) {
                                    return $qIdx === 0
                                        ? "Pada implementasi {$course->name}, instansi kami melakukan pemetaan regulasi, pengumpulan data primer lintas unit, analisis kebutuhan kompetensi, serta validasi indikator lapangan secara berkala."
                                        : "Mitigasi risiko ketidaksesuaian diterapkan melalui sinkronisasi data, koordinasi lintas unit, standardisasi SOP pelaporan, serta audit kepatuhan berkala.";
                                })->all();
                                $autoEval = $postTestService->autoGradeEssay($pt, $essayResponses);
                                $row['answers'] = json_encode($essayResponses);
                                $row['score'] = $autoEval['score'];
                                $row['ai_score'] = $autoEval['score'];
                                $row['final_score'] = $autoEval['score'];
                                $row['is_passed'] = $autoEval['is_passed'] ? 1 : 0;
                                $row['status'] = 'graded';
                                $row['grading_status'] = 'PUBLISHED';
                                $row['notes'] = $autoEval['notes'];
                            } elseif ($pt->is_file_upload) {
                                $samplePath = 'assignments/demo/Jawaban_Peserta_Sempurna_100.xlsx';
                                $autoEval = $postTestService->autoGradeFileUpload($pt, $samplePath);
                                $row['file_path'] = $samplePath;
                                $row['file_name'] = 'Kertas_Kerja_' . Str::slug(Str::limit($course->name, 20, ''), '_') . '.xlsx';
                                $row['score'] = $autoEval['score'];
                                $row['ai_score'] = $autoEval['score'];
                                $row['final_score'] = $autoEval['score'];
                                $row['is_passed'] = $autoEval['is_passed'] ? 1 : 0;
                                $row['status'] = 'graded';
                                $row['grading_status'] = 'PUBLISHED';
                                $row['notes'] = $autoEval['notes'];
                            }

                            DB::table('post_test_results')->insert($row);
                        }

                        $zoomAttended = $activeBimtek ? 1 : 0;
                    } elseif ($targetPct > 0) {
                        // Sedang Berjalan (In Progress):
                        // - Agenda 1 (4 hari lalu): materi + presensi Zoom + bukti hadir selesai
                        // - Agenda 2 (Hari Ini): Materi Mandiri selesai sehingga langsung memasuki tahap Sesi Tatap Muka Zoom & tombol Konfirmasi Kehadiran aktif untuk diuji coba
                        $status = 'in_progress';
                        $firstSection = $orderedSections->first();
                        $secondSection = $orderedSections->get(1);
                        $firstSectionContents = $firstSection ? $firstSection->contents : $allContents->take(max(1, (int) round(($targetPct / 100) * $allContents->count())));

                        foreach ($firstSectionContents as $content) {
                            StudentContentProgress::create([
                                'user_id'            => $student->id,
                                'section_content_id' => $content->id,
                                'completed_at'       => now()->subDays(3),
                            ]);
                        }

                        if ($secondSection) {
                            foreach ($secondSection->contents as $content) {
                                StudentContentProgress::create([
                                    'user_id'            => $student->id,
                                    'section_content_id' => $content->id,
                                    'completed_at'       => now()->subMinutes(45),
                                ]);
                            }
                        }

                        if ($firstSection) {
                            SectionZoomProof::create([
                                'course_section_id' => $firstSection->id,
                                'user_id'           => $student->id,
                                'file_path'         => 'zoom-proofs/demo_zoom_bimtek_screenshot.jpg',
                                'notes'             => 'Hadir mengikuti sesi tatap muka Zoom Agenda 1.',
                                'status'            => 'verified',
                                'submitted_at'      => now()->subDays(3),
                            ]);
                        }

                        // Jika bimtek online makro, sesi zoom Agenda 1 sudah dihadiri & sebagian peserta sudah submit evaluasi Agenda 1 (6 belum dinilai + 2 sudah dinilai sebagai pembanding)
                        if ($item['bimtek'] && $item['bimtek']['batch_code'] === 'PTK-MAKRO-2026-I') {
                            $zoomAttended = 1;
                            $postTestService = app(PostTestService::class);

                            if ($studentIdx < 8 && $firstSection) {
                                $isUngradedDummy = $studentIdx < 6;
                                $sampleEvaluationTests = $allPostTests
                                    ->where('course_section_id', $firstSection->id);

                                foreach ($sampleEvaluationTests as $pt) {
                                    if ($pt->is_essay) {
                                        if ($studentIdx === 0) {
                                            $essayResponses = [
                                                'Langkah strategis pertama dalam perencanaan ini adalah melakukan pemetaan regulasi di tingkat pusat dan daerah, dilanjutkan dengan pengumpulan data primer dari sektor prioritas, analisis kebutuhan kompetensi, validasi indikator, serta penyusunan proyeksi tenaga kerja lima tahunan.',
                                                'Mitigasi risiko terhadap kendala lapangan ditempuh melalui sinkronisasi data antarinstansi, koordinasi lintas unit secara berkala, standardisasi SOP pelaporan, audit kepatuhan rutin, serta langkah mitigasi risiko sejak tahap awal.',
                                            ];
                                            $studentNote = 'Jawaban seluruh soal sudah saya lengkapi sesuai materi modul. Mohon koreksinya.';
                                        } elseif ($studentIdx === 1) {
                                            $essayResponses = [
                                                'Tahap awal implementasi berfokus pada pemetaan regulasi yang berlaku, pengumpulan data primer langsung dari daerah, analisis kebutuhan sektoral, serta validasi indikator capaian program.',
                                                'Untuk mengatasi kendala di lapangan diperlukan sinkronisasi data terpadu, koordinasi lintas unit kerja, standardisasi SOP kerja, serta audit kepatuhan secara berkala.',
                                            ];
                                            $studentNote = 'Saya sudah menyelesaikan seluruh soal uraian, mohon arahan jika ada poin yang masih perlu dilengkapi.';
                                        } elseif ($studentIdx === 2) {
                                            $essayResponses = [
                                                'Strategi implementasi dimulai dari inventarisasi peraturan daerah yang relevan, survei langsung kepada pelaku usaha, telaah keperluan SDM sektoral, pengecekan tolok ukur kinerja, dan estimasi kebutuhan angkatan kerja jangka menengah.',
                                                'Penanganan hambatan operasional dilakukan melalui penyelarasan basis data antarlembaga, sinergi antarbidang teknis, penyusunan prosedur baku layanan, pemeriksaan kepatuhan berkala, serta pengendalian potensi kendala di daerah.',
                                            ];
                                            $studentNote = 'Jawaban saya susun menggunakan bahasa dan istilah dari pengalaman kerja di instansi kami.';
                                        } elseif ($studentIdx === 3) {
                                            $essayResponses = [
                                                'Implementasi dilakukan dengan melakukan pemetaan regulasi terlebih dahulu lalu melanjutkan pengumpulan data primer sesuai panduan modul.',
                                                'Kendala koordinasi di lapangan dapat dikurangi dengan sinkronisasi data berkala serta koordinasi lintas unit.',
                                            ];
                                            $studentNote = 'Mohon maaf, uraian saya buat ringkas pada poin-poin utama karena keterbatasan waktu.';
                                        } elseif ($studentIdx === 4) {
                                            $essayResponses = [
                                                'Kami telah mempelajari materi pembelajaran dan mendiskusikan rencana penerapannya bersama rekan tim di kantor.',
                                                'Semua kendala yang muncul sebaiknya dibicarakan dalam rapat evaluasi bulanan agar segera selesai.',
                                            ];
                                            $studentNote = 'Saya sudah berusaha menjawab sesuai pemahaman saya dari sesi diskusi kelas.';
                                        } elseif ($studentIdx === 5) {
                                            $essayResponses = [
                                                'pemetaan regulasi, pengumpulan data primer, analisis kebutuhan, validasi indikator, proyeksi tenaga kerja',
                                                'sinkronisasi data, koordinasi lintas unit, standardisasi SOP, audit kepatuhan, mitigasi risiko',
                                            ];
                                            $studentNote = 'Saya menuliskan poin-poin inti jawaban secara ringkas. Mohon masukannya.';
                                        } elseif ($studentIdx === 6) {
                                            $essayResponses = [
                                                'Langkah strategis implementasi dimulai dari pemetaan regulasi, pengumpulan data primer, analisis kebutuhan tenaga kerja, validasi indikator, serta penyusunan proyeksi tenaga kerja yang akurat.',
                                                'Rekomendasi mitigasi risiko meliputi sinkronisasi data, koordinasi lintas unit, standardisasi SOP, audit kepatuhan, serta evaluasi mitigasi risiko berkala.',
                                            ];
                                            $studentNote = null;
                                        } else {
                                            $essayResponses = [
                                                'Pelaksanaan program memerlukan pemetaan regulasi daerah.',
                                                'Koordinasi lintas unit perlu diperkuat di masa mendatang.',
                                            ];
                                            $studentNote = null;
                                        }

                                        if ($isUngradedDummy) {
                                            DB::table('post_test_results')->insert([
                                                'id'             => (string) Str::uuid(),
                                                'user_id'        => $student->id,
                                                'post_test_id'   => $pt->id,
                                                'answers'        => json_encode($essayResponses),
                                                'score'          => 0,
                                                'is_passed'      => 0,
                                                'status'         => 'submitted',
                                                'grading_status' => 'PENDING',
                                                'notes'          => $studentNote,
                                                'completed_at'   => now()->subHours(2 + $studentIdx),
                                                'created_at'     => now()->subHours(2 + $studentIdx),
                                                'updated_at'     => now()->subHours(2 + $studentIdx),
                                            ]);
                                        } else {
                                            $autoEval = $postTestService->autoGradeEssay($pt, $essayResponses);
                                            DB::table('post_test_results')->insert([
                                                'id'             => (string) Str::uuid(),
                                                'user_id'        => $student->id,
                                                'post_test_id'   => $pt->id,
                                                'answers'        => json_encode($essayResponses),
                                                'score'          => $autoEval['score'],
                                                'ai_score'       => $autoEval['score'],
                                                'final_score'    => $autoEval['score'],
                                                'is_passed'      => $autoEval['is_passed'] ? 1 : 0,
                                                'status'         => 'graded',
                                                'grading_status' => 'PUBLISHED',
                                                'notes'          => $autoEval['notes'],
                                                'graded_at'      => now()->subHour(),
                                                'completed_at'   => now()->subHours(2 + $studentIdx),
                                                'created_at'     => now()->subHours(2 + $studentIdx),
                                                'updated_at'     => now()->subHours(2 + $studentIdx),
                                            ]);
                                        }
                                    } elseif ($pt->is_file_upload) {
                                        if ($studentIdx === 0) {
                                            $sampleFile = 'assignments/demo/Jawaban_Peserta_Sempurna_100.xlsx';
                                            $displayFile = 'Uji_1_Sempurna_10_dari_10.xlsx';
                                            $studentNote = 'Berkas perhitungan Excel sudah saya lengkapi seluruhnya sesuai template. Mohon koreksinya.';
                                        } elseif ($studentIdx === 1) {
                                            $sampleFile = 'assignments/demo/Jawaban_Peserta_Format_Berbeda.xlsx';
                                            $displayFile = 'Uji_2_Beda_Kapital_Spasi_DesimalKoma.xlsx';
                                            $studentNote = 'Data perhitungan sudah saya isi semua, namun format angka desimal pada komputer saya menggunakan tanda koma.';
                                        } elseif ($studentIdx === 2) {
                                            $sampleFile = 'assignments/demo/Jawaban_Peserta_Sebagian_80.xlsx';
                                            $displayFile = 'Uji_3_Sebagian_80_Lulus.xlsx';
                                            $studentNote = 'Seluruh kolom tabel telah diisi, mohon koreksinya apabila masih ada kekeliruan pada beberapa baris perhitungan.';
                                        } elseif ($studentIdx === 3) {
                                            $sampleFile = 'assignments/demo/Jawaban_Peserta_Sebagian_70.xlsx';
                                            $displayFile = 'Uji_4_Ambang_KKM_70_Revisi.xlsx';
                                            $studentNote = 'Saya sudah mengisi tabel perhitungan, namun masih ragu pada beberapa sel terakhir. Mohon review dari fasilitator.';
                                        } elseif ($studentIdx === 4) {
                                            $sampleFile = 'assignments/demo/Jawaban_Peserta_Sinonim.xlsx';
                                            $displayFile = 'Uji_5_Teks_Sinonim_50.xlsx';
                                            $studentNote = 'Angka perhitungan sudah saya sesuaikan dengan data soal dan keterangan saya tulis dengan bahasa sendiri.';
                                        } elseif ($studentIdx === 5) {
                                            $sampleFile = 'assignments/demo/Jawaban_Peserta_Kosong.xlsx';
                                            $displayFile = 'Uji_6_Template_Kosong_0.xlsx';
                                            $studentNote = 'Mohon maaf, saya terlanjur mengunggah file template sebelum isian tabelnya tersimpan.';
                                        } elseif ($studentIdx === 6) {
                                            $sampleFile = 'assignments/demo/Jawaban_Peserta_Sempurna_100.xlsx';
                                            $displayFile = 'Pembanding_SudahDinilai_100.xlsx';
                                            $studentNote = null;
                                        } else {
                                            $sampleFile = 'assignments/demo/Jawaban_Peserta_Perlu_Revisi_50.xlsx';
                                            $displayFile = 'Pembanding_SudahDinilai_50.xlsx';
                                            $studentNote = null;
                                        }

                                        if ($isUngradedDummy) {
                                            DB::table('post_test_results')->insert([
                                                'id'             => (string) Str::uuid(),
                                                'user_id'        => $student->id,
                                                'post_test_id'   => $pt->id,
                                                'file_path'      => $sampleFile,
                                                'file_name'      => $displayFile,
                                                'score'          => 0,
                                                'is_passed'      => 0,
                                                'status'         => 'submitted',
                                                'grading_status' => 'PENDING',
                                                'notes'          => $studentNote,
                                                'completed_at'   => now()->subHours(1 + $studentIdx),
                                                'created_at'     => now()->subHours(1 + $studentIdx),
                                                'updated_at'     => now()->subHours(1 + $studentIdx),
                                            ]);
                                        } else {
                                            $autoEval = $postTestService->autoGradeFileUpload($pt, $sampleFile);
                                            DB::table('post_test_results')->insert([
                                                'id'             => (string) Str::uuid(),
                                                'user_id'        => $student->id,
                                                'post_test_id'   => $pt->id,
                                                'file_path'      => $sampleFile,
                                                'file_name'      => $displayFile,
                                                'score'          => $autoEval['score'],
                                                'ai_score'       => $autoEval['score'],
                                                'final_score'    => $autoEval['score'],
                                                'is_passed'      => $autoEval['is_passed'] ? 1 : 0,
                                                'status'         => 'graded',
                                                'grading_status' => 'PUBLISHED',
                                                'notes'          => $autoEval['notes'],
                                                'graded_at'      => now()->subHour(),
                                                'completed_at'   => now()->subHours(1 + $studentIdx),
                                                'created_at'     => now()->subHours(1 + $studentIdx),
                                                'updated_at'     => now()->subHours(1 + $studentIdx),
                                            ]);
                                        }
                                    }
                                }
                            }
                        }
                    } else {
                        // Belum Mulai (0%)
                        $status = 'enrolled';
                    }

                    // Sinkronisasi pivot course_student
                    DB::table('course_student')->updateOrInsert(
                        [
                            'course_id' => $course->id,
                            'user_id'   => $student->id,
                        ],
                        [
                            'bimtek_event_id' => $bimtekEventId,
                            'status'          => $status,
                            'progress'        => $targetPct,
                            'zoom_attended'   => $zoomAttended,
                            'completed_at'    => $completedAt,
                            'created_at'      => now()->subDays(5),
                            'updated_at'      => now(),
                        ]
                    );
                }
            } else {
                // =============================================================
                // KATALOG (PASTIKAN SELURUH AKUN SEEDER BELUM TERDAFTAR — HANYA DI KATALOG)
                // =============================================================
                DB::table('course_student')
                    ->where('course_id', $course->id)
                    ->whereIn('user_id', $seededUserIds)
                    ->delete();

                if (!empty($allContentIds)) {
                    StudentContentProgress::whereIn('section_content_id', $allContentIds)
                        ->whereIn('user_id', $seededUserIds)
                        ->delete();
                }

                if (!empty($allPostTestIds)) {
                    DB::table('post_test_results')
                        ->whereIn('post_test_id', $allPostTestIds)
                        ->whereIn('user_id', $seededUserIds)
                        ->delete();
                }
                if (!empty($allSectionIds)) {
                    SectionZoomProof::whereIn('course_section_id', $allSectionIds)
                        ->whereIn('user_id', $seededUserIds)
                        ->delete();
                }
            }
        }

        // Sinkronkan jadwal sesi Live Zoom agar sesuai tanggal tiap agenda (date-gated)
        $this->call(NearestSessionDemoSeeder::class);

        // Sinkronkan presensi per-sesi Zoom (BimtekSessionAttendance) agar konsisten dengan progres tiap agenda
        $syncAttendanceEvents = BimtekEvent::with(['sessions' => fn ($q) => $q->orderBy('session_number')])
            ->whereIn('batch_code', ['RTK-MIKRO-DEMO-2026-I', 'PTK-MAKRO-2026-I', 'IPK-DAERAH-2026-II', 'MERIT-ASN-2026'])
            ->get()
            ->keyBy('batch_code');

        foreach ($syncAttendanceEvents as $batchCode => $ev) {
            BimtekSessionAttendance::where('bimtek_event_id', $ev->id)
                ->whereIn('user_id', $seededUserIds)
                ->delete();

            if (in_array($batchCode, ['RTK-MIKRO-DEMO-2026-I', 'MERIT-ASN-2026'], true)) {
                continue;
            }

            $sessionsToAttend = $batchCode === 'PTK-MAKRO-2026-I'
                ? $ev->sessions->where('session_number', 1)
                : $ev->sessions;

            $rows = [];
            foreach ($sessionsToAttend as $sess) {
                $attendedTime = $sess->start_time ? $sess->start_time->copy()->addMinutes(20) : now()->subDays(2);
                foreach ($seededUserIds as $uid) {
                    $rows[] = [
                        'id'                      => (string) Str::uuid(),
                        'bimtek_event_session_id' => $sess->id,
                        'bimtek_event_id'         => $ev->id,
                        'user_id'                 => $uid,
                        'course_id'               => $ev->course_id,
                        'attended_at'             => $attendedTime,
                        'created_at'              => now(),
                        'updated_at'              => now(),
                    ];
                }
            }
            if (!empty($rows)) {
                foreach (array_chunk($rows, 200) as $chunk) {
                    DB::table('bimtek_session_attendances')->insert($chunk);
                }
            }
        }

        // Seed notifikasi katalog gelombang event terbaru (open_registration di katalog) untuk seluruh akun seeder
        \Modules\Dashboard\Models\Notification::whereIn('user_id', $seededUserIds)
            ->whereIn('type', [
                \Modules\Dashboard\Services\NotificationService::BIMTEK_PUBLISHED,
                \Modules\Dashboard\Services\NotificationService::COURSE_PUBLISHED,
            ])
            ->delete();

        $catalogNotifEvents = BimtekEvent::with('course')
            ->where('status', 'open_registration')
            ->whereNotIn('batch_code', ['RTK-MIKRO-DEMO-2026-I', 'PTK-MAKRO-2026-I', 'IPK-DAERAH-2026-II', 'MERIT-ASN-2026', 'AUDIT-K3-2026-I'])
            ->orderBy('start_date')
            ->take(4)
            ->get();

        $notifService = app(\Modules\Dashboard\Services\NotificationService::class);
        foreach ($catalogNotifEvents as $nIdx => $cEvent) {
            $notifService->bimtekEventPublished(
                $cEvent,
                $seededUserIds,
                now()->subHours(($nIdx + 1) * 3)
            );
        }

        $this->command->info("CourseSeeder berhasil mengonfigurasi 4 Kursus Saya (1 Berlangsung RTK Makro Nasional, 1 Masa Evaluasi IPK, 1 Menunggu, 1 Selesai) dan 12 Kursus Katalog untuk seluruh akun seeder!");
    }
}

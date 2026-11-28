<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the portfolio home page.
     */
    public function __invoke(): View
    {
        $profile = config('profile');

        $stats = [
            [
                'tag' => 'Akademik',
                'badge' => 'Pujian',
                'value' => '3,53',
                'label' => 'IPK Kelulusan',
                'description' => 'D-IV Promosi Kesehatan, Poltekkes Kemenkes Bandung',
            ],
            [
                'tag' => 'Pengalaman',
                'badge' => null,
                'value' => '04',
                'label' => 'Institusi Praktik',
                'description' => 'Dinas Kesehatan, RSU Bandung Kiwari, 2 Puskesmas',
            ],
            [
                'tag' => 'Produksi Media',
                'badge' => null,
                'value' => '19',
                'label' => 'Media Edukasi',
                'description' => '14 media cetak & 5 media video di Puskesmas Cimahi Selatan',
            ],
            [
                'tag' => 'Jangkauan',
                'badge' => null,
                'value' => '1.000+',
                'label' => 'Siswa Terskrining',
                'description' => 'Entry data Active Case Finding TBC di SMKN 1 Cimahi',
            ],
        ];

        $education = [
            'institution' => 'Politeknik Kesehatan Kementerian Kesehatan Bandung',
            'program' => 'Sarjana Terapan Promosi Kesehatan',
            'period' => '2022 — 2026',
            'gpa' => '3,53',
            'thesis' => 'Pengembangan Media Video Animasi Aktivitas Fisik Sebagai Upaya Pencegahan Diabetes Melitus Tipe 2 Pada Remaja',
            'courses' => [
                'Kesehatan Masyarakat & Epidemiologi',
                'Pengantar Promosi Kesehatan',
                'Pemasaran Sosial & Advokasi Kesehatan',
                'Perencanaan—Implementasi—Evaluasi Program',
                'Pemberdayaan & Pengorganisasian Masyarakat',
                'Strategi Perubahan Perilaku',
                'Pengembangan Media, Animasi & Video Grafis',
                'Broadcasting & Public Speaking',
            ],
            'image' => 'images/kegiatan/praktik-lapangan.jpg',
            'image_alt' => 'Penyuluhan kesehatan dengan poster Cegah Stunting',
        ];

        $experiences = [
            [
                'index' => '01',
                'year' => '2026',
                'role' => 'Team Promosi Kesehatan',
                'org' => 'Dinas Kesehatan',
                'division' => 'Bidang Kesehatan Masyarakat',
                'location' => 'Jawa Barat',
                'summary' => 'Mendukung pelaksanaan program promosi kesehatan daerah, mulai dari pengelolaan hasil diskusi kelompok terarah hingga produksi konten edukasi.',
                'points' => [
                    'Transkripsi dan dokumentasi hasil forum grup discussion.',
                    'Mengembangkan konten edukasi kesehatan: penyusunan konsep, penulisan naskah, produksi video, hingga sebagai talent.',
                    'Berkolaborasi antar tim kerja dalam pelaksanaan program.',
                ],
                'tags' => ['FGD', 'Produksi Konten', 'Kolaborasi Tim'],
                'image' => 'images/kegiatan/tim-promosi-kesehatan.jpg',
                'image_alt' => 'Aulia bersama rekan tim Promosi Kesehatan Dinas Kesehatan',
            ],
            [
                'index' => '02',
                'year' => '2026',
                'role' => 'Praktik Kerja Nyata Lapangan',
                'org' => 'Puskesmas Cimareme',
                'division' => 'Pemberdayaan Kader & Masyarakat',
                'location' => 'Bandung Barat',
                'summary' => 'Mengoordinasikan pelaksanaan praktik lapangan lintas divisi, dari perizinan hingga pengukuran capaian keterampilan kader.',
                'points' => [
                    'Mengoordinir dan memastikan seluruh divisi berjalan sesuai rencana dari awal hingga akhir.',
                    'Berkoordinasi perizinan dengan pihak puskesmas, kader, kepala desa, dan ketua RW setempat.',
                    'Survei capaian tingkat 25 indikator keterampilan kader.',
                    'Praktik komunikasi efektif kepada masyarakat bersama kader.',
                ],
                'tags' => ['Koordinasi Program', '25 Indikator Kader', 'Komunikasi Efektif'],
                'image' => 'images/kegiatan/praktik-kerja-lapangan.jpg',
                'image_alt' => 'Penyuluhan pencegahan Diabetes Melitus Tipe 2 di Puskesmas Cimareme',
            ],
            [
                'index' => '03',
                'year' => '2025',
                'role' => 'Instalasi Promosi Kesehatan Rumah Sakit',
                'org' => 'Rumah Sakit Umum Bandung Kiwari',
                'division' => 'PKRS',
                'location' => 'Bandung',
                'summary' => 'Menjalankan kegiatan promosi kesehatan rumah sakit secara menyeluruh: edukasi pasien, produksi media, siaran audio, hingga monitoring dan evaluasi layanan.',
                'points' => [
                    'Edukasi Keliling — edukasi kesehatan di dalam dan di luar gedung rumah sakit.',
                    'Podcast — operator podcast, mulai dari setting kamera dan peralatan hingga mengoperasikan vMix saat kegiatan berlangsung.',
                    'Membuat media promosi kesehatan visual dan audio visual.',
                    'Monev — mengolah dan merekap data layanan sebagai bahan monitoring dan evaluasi perbaikan mutu pelayanan.',
                    'Audio Central — siaran audio rumah sakit untuk menyampaikan tren berita kesehatan dan edukasi kesehatan.',
                    'Sekretaris kelompok — menyusun laporan praktik lapangan, presensi 6 anggota, dan logbook harian.',
                ],
                'tags' => ['PKRS', 'Podcast & vMix', 'Audio Central', 'Monev'],
                'image' => 'images/kegiatan/rsu-bandung-kiwari.jpg',
                'image_alt' => 'Penutupan peserta didik PKRS RSUD Bandung Kiwari',
            ],
            [
                'index' => '04',
                'year' => '2024',
                'role' => 'Promosi Kesehatan',
                'org' => 'Puskesmas Cimahi Selatan',
                'division' => 'Promosi Kesehatan & Program SADULUR',
                'location' => 'Cimahi',
                'summary' => 'Praktik lapangan promosi kesehatan tingkat puskesmas, termasuk produksi media edukasi dan program pencegahan diabetes melitus berbasis masyarakat.',
                'points' => [
                    'Penyuluhan di dalam dan luar gedung dua kali sehari.',
                    'Entry data status gizi menggunakan Excel di 5 sekolah wilayah kerja Puskesmas Cimahi Selatan.',
                    'Skrining BPJS saat jam operasional pelayanan puskesmas.',
                    'Entry data Active Case Finding (ACF) skrining TBC di SMKN 1 Cimahi untuk 1.000+ siswa.',
                    'Perancangan dan produksi media edukasi kesehatan: 14 media cetak dan 5 media video.',
                    'Dokumentasi kegiatan posyandu dan pembuatan video konten pasca kegiatan.',
                    'Input data PHBS di wilayah kerja Puskesmas Cimahi Selatan.',
                    'Sekretaris kelompok — laporan praktik, presensi 7 anggota, dan logbook harian.',
                ],
                'tags' => ['Media Cetak & Video', 'Skrining ACF', 'PHBS', 'SADULUR'],
                'image' => 'images/kegiatan/penyuluhan-sekolah-cimahi-selatan.jpg',
                'image_alt' => 'Kegiatan promosi kesehatan dan pembinaan siswa sekolah di wilayah kerja Puskesmas Cimahi Selatan',
                'image_position' => 'center 32%',
            ],
        ];

        $organizations = [
            [
                'role' => 'Koordinator Bidang Multimedia',
                'org' => 'Himpunan Mahasiswa Jurusan Promosi Kesehatan',
                'period' => '2023 — 2024',
                'points' => [
                    'Mengoordinasikan tim multimedia dalam produksi konten visual dan audiovisual untuk mendukung publikasi program kerja himpunan.',
                    'Merancang konsep dan mengawasi proses produksi media promosi seperti poster, video, dan konten media sosial agar konsisten dengan identitas organisasi.',
                    'Mengatur jadwal produksi dan pembagian tugas anggota bidang serta memastikan setiap karya terselesaikan sesuai tenggat waktu.',
                    'Membangun kolaborasi dengan UKM Adolesens Promosi Kesehatan.',
                ],
            ],
            [
                'role' => 'Sekretaris 2',
                'org' => 'Paduan Suara Mahasiswa Poltekkes Kemenkes Bandung',
                'period' => '2023 — 2024',
                'points' => [
                    'Mengelola administrasi dan kearsipan organisasi: notulensi rapat, surat-menyurat, pendataan anggota, serta koordinasi kegiatan selama satu periode.',
                    'Menyusun laporan kegiatan dan program kerja serta mendokumentasikan agenda latihan.',
                    'Berkoordinasi dengan pengurus lain untuk memastikan informasi dan undangan tersampaikan tepat waktu.',
                ],
            ],
        ];

        $skillGroups = [
            [
                'title' => 'Administrasi & Data',
                'icon' => 'clipboard',
                'items' => [
                    'Administrasi dan pengelolaan dokumen',
                    'Pengolahan dan rekapitulasi data',
                    'Microsoft Office (Word, PowerPoint, Excel)',
                    'Monitoring & evaluasi layanan',
                ],
            ],
            [
                'title' => 'Komunikasi & Kolaborasi',
                'icon' => 'users',
                'items' => [
                    'Komunikasi publik & public speaking',
                    'Kerja sama tim lintas divisi',
                    'Penyuluhan & edukasi masyarakat',
                    'Koordinasi kegiatan',
                ],
            ],
            [
                'title' => 'Media & Kreatif',
                'icon' => 'sparkles',
                'items' => [
                    'Canva & CapCut',
                    'Produksi video & editing',
                    'Audio visual & broadcasting',
                    'Desain media KIE cetak',
                ],
            ],
            [
                'title' => 'Sikap Kerja',
                'icon' => 'check',
                'items' => [
                    'Teliti dan detail',
                    'Manajemen waktu',
                    'Problem solving',
                    'Inisiatif & mandiri',
                ],
            ],
        ];

        $works = [
            [
                'badge' => 'Skripsi',
                'category' => 'Media Video Animasi',
                'title' => 'Video Animasi Aktivitas Fisik untuk Pencegahan Diabetes Melitus Tipe 2 pada Remaja',
                'desc' => 'Mengembangkan media edukasi berbasis animasi untuk meningkatkan kesadaran remaja terhadap aktivitas fisik sebagai upaya preventif diabetes melitus tipe 2, mulai dari analisis kebutuhan, naskah, storyboard, hingga produksi akhir.',
                'outcome' => 'Fokus: Remaja',
                'year' => '2026',
                'image' => 'images/kegiatan/video-animasi-diabetes.jpg',
            ],
            [
                'badge' => 'Program',
                'category' => 'Pencegahan Diabetes Melitus',
                'title' => 'SADULUR — Intervensi Komunitas Berbasis PRECEDE-PROCEED',
                'desc' => 'Melakukan Survei Mawas Diri kepada pasien diabetes melitus, menyusun perencanaan program dengan model PRECEDE-PROCEED, lalu mengimplementasikan penyuluhan kesehatan, CKG, dan senam bersama masyarakat Kelurahan Utama.',
                'outcome' => 'Model PRECEDE-PROCEED',
                'year' => '2026',
                'image' => 'images/kegiatan/gebyar-sadulur.jpg',
                'image_alt' => 'Gebyar SADULUR 2026 — kegiatan senam dan edukasi pencegahan diabetes melitus bersama warga Kelurahan Utama',
                'image_position' => 'center 55%',
            ],
            [
                'badge' => 'Produksi Media',
                'category' => 'Media KIE Puskesmas',
                'title' => 'Paket Media Edukasi Kesehatan Puskesmas Cimahi Selatan',
                'desc' => 'Merancang dan memproduksi 14 media cetak serta 5 media video edukasi kesehatan, dilengkapi dokumentasi posyandu dan video konten pasca kegiatan untuk mendukung penyuluhan harian.',
                'outcome' => '14 cetak & 5 video',
                'year' => '2024',
                'image' => 'images/kegiatan/ckg-cimahi-selatan.jpg',
                'image_position' => 'center 42%',
            ],
            [
                'badge' => 'Siaran',
                'category' => 'Podcast & Audio Rumah Sakit',
                'title' => 'Podcast dan Audio Central PKRS RSU Bandung Kiwari',
                'desc' => 'Mengoperasikan podcast mulai dari penataan kamera dan peralatan hingga vMix, sekaligus mengisi siaran Audio Central untuk menyampaikan tren berita kesehatan terbaru dan edukasi kesehatan bagi pengunjung rumah sakit.',
                'outcome' => 'Podcast & Radio RS',
                'year' => '2025',
                'image' => 'images/kegiatan/podcast-pkrs-rsu.jpg',
                'image_alt' => 'Pengoperasian vMix dan penataan peralatan podcast PKRS RSU Bandung Kiwari',
                'image_position' => 'center 45%',
            ],
        ];

        $gallery = [
            [
                'label' => 'Penutupan PKRS',
                'meta' => 'RSU Bandung Kiwari',
                'image' => 'images/kegiatan/rsu-bandung-kiwari.jpg',
            ],
            [
                'label' => 'Penyuluhan Puskesmas',
                'meta' => 'Cimahi Selatan',
                'image' => 'images/kegiatan/puskesmas-cimahi-selatan.jpg',
            ],
            [
                'label' => 'Edukasi Diabetes Melitus',
                'meta' => 'Praktik Kerja Lapangan',
                'image' => 'images/kegiatan/praktik-kerja-lapangan.jpg',
            ],
            [
                'label' => 'Penyuluhan Stunting',
                'meta' => 'Kegiatan Lapangan',
                'image' => 'images/kegiatan/praktik-lapangan.jpg',
            ],
        ];

        $designGallery = [
            [
                'title' => 'Banner Imunisasi Campak',
                'category' => 'Banner Digital',
                'image' => 'images/desain/banner-imunisasi-campak.jpg',
                'alt' => 'Banner digital Manfaat Imunisasi Campak berisi lima manfaat vaksin dan jadwal pemberian imunisasi anak',
                'width' => 1200,
                'height' => 720,
            ],
            [
                'title' => 'Leaflet Asi Eksklusif',
                'category' => 'Leaflet',
                'image' => 'images/desain/leaflet-asi-eksklusif.jpg',
                'alt' => 'Leaflet tiga panel berisi mitos dan fakta ASI eksklusif serta persiapan menyusui bagi ibu hamil',
                'width' => 1149,
                'height' => 808,
            ],
            [
                'title' => 'Leaflet Isi Piringku',
                'category' => 'Leaflet',
                'image' => 'images/desain/leaflet-isi-piringku.jpg',
                'alt' => 'Leaflet Isi Piringku berisi sepuluh pesan gizi seimbang untuk mencegah stunting',
                'width' => 946,
                'height' => 604,
            ],
            [
                'title' => 'Poster Anemia',
                'category' => 'Poster Edukasi',
                'image' => 'images/desain/poster-anemia.jpg',
                'alt' => 'Poster Say No to Anemia tentang gejala, penyebab, dan solusi pencegahan anemia pada remaja putri',
                'width' => 1080,
                'height' => 1080,
            ],
            [
                'title' => 'Poster Mental Health',
                'category' => 'Poster Edukasi',
                'image' => 'images/desain/poster-mental-health.jpg',
                'alt' => 'Poster kesehatan mental bertema stop cyberbullying',
                'width' => 1200,
                'height' => 1698,
            ],
            [
                'title' => 'Poster Penyakit Infeksi',
                'category' => 'Poster Edukasi',
                'image' => 'images/desain/poster-penyakit-infeksi.jpg',
                'alt' => 'Poster edukasi pengenalan dan pencegahan penyakit infeksi',
                'width' => 1080,
                'height' => 1080,
            ],
            [
                'title' => 'X-Banner Aktivitas Fisik',
                'category' => 'Media Cetak',
                'image' => 'images/desain/x-banner-aktivitas-fisik.jpg',
                'alt' => 'X-banner Hidup Sehat dengan Aktivitas Fisik berisi jenis dan manfaat aktivitas fisik bagi remaja',
                'width' => 943,
                'height' => 2001,
            ],
        ];

        $philosophy = [
            'quote' => 'Promosi kesehatan bukan sekadar membagikan selebaran imbauan, melainkan seni memahami kebutuhan sasaran dan merancang media yang membuat perilaku sehat menjadi pilihan paling mudah diakses.',
            'collaboration' => 'Terbuka untuk posisi di bidang PKRS, Pelayanan, Pemasaran, Komunikasi, atau bidang terkait — siap berkontribusi penuh waktu.',
        ];

        return view('home', compact(
            'profile',
            'stats',
            'education',
            'experiences',
            'organizations',
            'skillGroups',
            'works',
            'gallery',
            'designGallery',
            'philosophy',
        ));
    }
}

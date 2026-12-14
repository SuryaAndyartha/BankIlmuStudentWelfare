<?php

return [

    /*
    | Organisasi pengelola. "organization" dipakai di tempat sempit (navbar, judul tab),
    | "organization_full" di footer, sertifikat, dan laporan PDF.
    */
    'organization' => env('BANKILMU_ORGANIZATION', 'Student Welfare HMTC'),
    'organization_full' => env('BANKILMU_ORGANIZATION_FULL', 'Student Welfare Himpunan Mahasiswa Teknik Computer-Informatika ITS'),
    'himpunan' => env('BANKILMU_HIMPUNAN', 'HMTC ITS'),

    // Kanal video tutorial; tampil sebagai TV kecil di ujung rak semester. Kosongkan untuk menyembunyikan.
    'youtube_url' => env('BANKILMU_YOUTUBE_URL', 'https://www.youtube.com/@SWRT-HMTC'),

    /*
    | Program studi anggota HMTC. Empat digit pertama NRP adalah kode prodi.
    | "short" dipakai untuk label ringkas seperti "RPL 2023".
    */
    'programs' => [
        '5025' => ['name' => 'Teknik Informatika', 'short' => 'IF'],
        '5053' => ['name' => 'Rekayasa Perangkat Lunak', 'short' => 'RPL'],
        '5054' => ['name' => 'Rekayasa Kecerdasan Artifisial', 'short' => 'RKA'],
    ],

    /*
    | Prodi yang boleh mendaftar (subset dari "programs"), dipisah koma.
    */
    'allowed_program_codes' => array_values(array_filter(array_map('trim', explode(',', (string) env('ALLOWED_PROGRAM_CODES', '5025,5053,5054'))))),

    /*
    | Registrasi hanya untuk email mahasiswa ITS: NRP@student.its.ac.id.
    | NRP 10 digit = 4 digit kode prodi + 2 digit angkatan + 4 digit nomor urut.
    */
    'email_domain' => 'student.its.ac.id',

    /*
    | Bila false, akun baru langsung dianggap terverifikasi (demo / tanpa SMTP).
    */
    'require_email_verification' => (bool) env('REQUIRE_EMAIL_VERIFICATION', true),

    /*
    | Unggahan berkas. Berkas lebih besar dari batas ini dibagikan sebagai link Google Drive.
    */
    'max_upload_kb' => (int) env('MAX_UPLOAD_KB', 10240),

    'allowed_extensions' => [
        'pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'csv',
        'txt', 'md', 'zip', 'rar', '7z', 'png', 'jpg', 'jpeg', 'ipynb',
    ],

    'storage_disk' => 'local',
    'storage_dir' => 'materials',

    /*
    | Alasan pelaporan materi.
    */
    'report_reasons' => [
        'rusak' => 'Berkas rusak atau tidak bisa dibuka',
        'salah_matkul' => 'Salah mata kuliah atau jenis',
        'duplikat' => 'Duplikat materi lain',
        'hak_cipta' => 'Keberatan pemilik materi',
        'lainnya' => 'Lainnya',
    ],

    /*
    | Sertifikat kontributor: minimal jumlah materi yang disetujui.
    */
    'certificate_min_materials' => 3,

    /*
    | Seeder. Data inti (role, jenis materi, mata kuliah, akun admin) selalu diisi.
    | Data demo (mahasiswa fiktif, materi, unduhan, ulasan, permintaan) hanya bila
    | SEED_DEMO_DATA=true; matikan untuk instalasi yang dipakai sungguhan.
    | NRP demo memakai nomor urut 09xx agar tidak bentrok dengan NRP mahasiswa asli.
    */
    'seed_demo_data' => (bool) env('SEED_DEMO_DATA', true),
    'seed_demo_password' => env('SEED_DEMO_PASSWORD', 'bankilmu-demo'),
    'seed_admin_email' => env('SEED_ADMIN_EMAIL', 'admin@bankilmu.test'),
    'seed_admin_password' => env('SEED_ADMIN_PASSWORD'),
];

<?php

namespace Database\Seeders\Data;

/**
 * Kurikulum contoh untuk seeder: mata kuliah bersama (TPB) dan mata kuliah tiap prodi HMTC.
 *
 * CATATAN: nama dan sebaran semester hanya perkiraan. KODE mata kuliah adalah placeholder
 * (UM234XYY bersama, IF234XYY Teknik Informatika, RP234XYY Rekayasa Perangkat Lunak,
 * RK234XYY Rekayasa Kecerdasan Artifisial) dan perlu diganti dengan kurikulum resmi,
 * misalnya lewat menu Admin > Mata kuliah > Impor Excel/CSV.
 *
 * Format baris: [kode, nama, semester, sks, pilihan?, [topik...], kode prodi|null]
 */
class Curriculum
{
    /**
     * @return array<int, array{0: string, 1: string, 2: int, 3: int, 4: bool, 5: array<int, string>, 6: string|null}>
     */
    public static function courses(): array
    {
        $tag = fn (array $rows, ?string $program) => array_map(fn ($row) => [...$row, $program], $rows);

        return array_merge(
            $tag(self::shared(), null),
            $tag(self::informatika(), '5025'),
            $tag(self::rekayasaPerangkatLunak(), '5053'),
            $tag(self::rekayasaKecerdasanArtifisial(), '5054'),
        );
    }

    /** Mata kuliah bersama (TPB), muncul di katalog ketiga prodi. */
    private static function shared(): array
    {
        return [
            ['UM234101', 'Kalkulus 1', 1, 3, false, ['Limit dan kekontinuan', 'Turunan dan aplikasinya', 'Integral tak tentu']],
            ['UM234102', 'Fisika 1', 1, 3, false, ['Kinematika partikel', 'Hukum Newton', 'Usaha dan energi']],
            ['UM234103', 'Bahasa Inggris', 1, 2, false, ['Academic reading', 'Technical writing', 'Presentation skills']],
            ['UM234201', 'Kalkulus 2', 2, 3, false, ['Teknik integrasi', 'Deret tak hingga', 'Turunan parsial']],
            ['UM234202', 'Fisika 2', 2, 3, false, ['Medan listrik', 'Rangkaian arus searah', 'Induksi elektromagnetik']],
            ['UM234203', 'Pancasila', 2, 2, false, ['Pancasila sebagai dasar negara', 'Etika politik', 'Studi kasus kebangsaan']],
        ];
    }

    /** S1 Teknik Informatika (5025). */
    private static function informatika(): array
    {
        return [
            ['IF234103', 'Dasar Pemrograman', 1, 4, false, ['Percabangan dan perulangan', 'Fungsi dan rekursi', 'Array dan string']],
            ['IF234104', 'Sistem Digital', 1, 3, false, ['Aljabar Boolean', 'Rangkaian kombinasional', 'Flip-flop dan counter']],
            ['IF234105', 'Pengantar Teknologi Informasi', 1, 2, false, ['Sejarah komputasi', 'Etika profesi TI', 'Peta karier informatika']],
            ['IF234203', 'Struktur Data', 2, 4, false, ['Linked list', 'Pohon biner dan AVL', 'Graf dan traversal']],
            ['IF234204', 'Matematika Diskrit', 2, 3, false, ['Logika proposisi', 'Induksi matematika', 'Relasi dan fungsi']],
            ['IF234205', 'Organisasi Komputer', 2, 3, false, ['Arsitektur set instruksi', 'Pipelining', 'Hierarki memori']],
            ['IF234301', 'Aljabar Linear', 3, 3, false, ['Matriks dan determinan', 'Ruang vektor', 'Nilai dan vektor eigen']],
            ['IF234302', 'Pemrograman Berorientasi Objek', 3, 4, false, ['Enkapsulasi dan pewarisan', 'Polimorfisme', 'Design pattern dasar']],
            ['IF234303', 'Sistem Basis Data', 3, 4, false, ['Model relasional dan ERD', 'Normalisasi', 'SQL lanjut']],
            ['IF234304', 'Teori Graf', 3, 3, false, ['Graf Euler dan Hamilton', 'Pohon merentang minimum', 'Pewarnaan graf']],
            ['IF234305', 'Probabilitas dan Statistik', 3, 3, false, ['Variabel acak', 'Distribusi peluang', 'Uji hipotesis']],
            ['IF234306', 'Sistem Operasi', 3, 4, false, ['Penjadwalan proses', 'Sinkronisasi dan deadlock', 'Manajemen memori']],
            ['IF234401', 'Perancangan dan Analisis Algoritma', 4, 4, false, ['Divide and conquer', 'Pemrograman dinamis', 'Algoritma greedy']],
            ['IF234402', 'Jaringan Komputer', 4, 4, false, ['Model OSI dan TCP/IP', 'Routing', 'Subnetting']],
            ['IF234403', 'Pemrograman Web', 4, 3, false, ['HTML, CSS, dan DOM', 'HTTP dan REST', 'Autentikasi sesi']],
            ['IF234404', 'Otomata', 4, 3, false, ['Automata hingga', 'Tata bahasa bebas konteks', 'Mesin Turing']],
            ['IF234405', 'Komputasi Numerik', 4, 3, false, ['Akar persamaan', 'Interpolasi', 'Integrasi numerik']],
            ['IF234406', 'Interaksi Manusia dan Komputer', 4, 3, false, ['Prinsip usability', 'Prototyping', 'Evaluasi heuristik']],
            ['IF234501', 'Pemrograman Berbasis Kerangka Kerja', 5, 4, false, ['Arsitektur MVC', 'ORM dan migrasi', 'Autentikasi dan otorisasi']],
            ['IF234502', 'Rekayasa Perangkat Lunak', 5, 3, false, ['Rekayasa kebutuhan', 'Diagram UML', 'Pengujian perangkat lunak']],
            ['IF234503', 'Kecerdasan Artifisial', 5, 3, false, ['Pencarian heuristik', 'Representasi pengetahuan', 'Sistem pakar']],
            ['IF234504', 'Manajemen Basis Data', 5, 3, false, ['Transaksi dan konkurensi', 'Indeks dan optimasi kueri', 'Backup dan recovery']],
            ['IF234505', 'Keamanan Informasi', 5, 3, false, ['Kriptografi simetris', 'Infrastruktur kunci publik', 'Keamanan aplikasi web']],
            ['IF234506', 'Grafika Komputer', 5, 3, false, ['Transformasi geometri', 'Proyeksi dan kamera', 'Shading dan tekstur']],
            ['IF234601', 'Pembelajaran Mesin', 6, 3, false, ['Regresi dan klasifikasi', 'Evaluasi model', 'Jaringan saraf tiruan']],
            ['IF234602', 'Komputasi Awan', 6, 3, false, ['Virtualisasi dan kontainer', 'Layanan IaaS/PaaS', 'Skalabilitas']],
            ['IF234603', 'Pemrograman Perangkat Bergerak', 6, 3, false, ['Siklus hidup aplikasi', 'Penyimpanan lokal', 'Konsumsi API']],
            ['IF234604', 'Manajemen Proyek Perangkat Lunak', 6, 3, false, ['Scrum dan sprint', 'Estimasi biaya', 'Manajemen risiko']],
            ['IF234605', 'Penambangan Data', 6, 3, true, ['Praproses data', 'Clustering', 'Association rule']],
            ['IF234606', 'Pengolahan Citra Digital', 6, 3, true, ['Filter spasial', 'Segmentasi', 'Ekstraksi fitur']],
            ['IF234701', 'Kerja Praktik', 7, 2, false, ['Penyusunan proposal KP', 'Laporan kemajuan', 'Presentasi hasil']],
            ['IF234702', 'Metodologi Penelitian', 7, 2, false, ['Tinjauan pustaka', 'Perumusan masalah', 'Metode eksperimen']],
            ['IF234703', 'Teknopreneur', 7, 2, false, ['Model bisnis kanvas', 'Validasi pasar', 'Pitching']],
            ['IF234704', 'Big Data', 7, 3, true, ['Ekosistem Hadoop', 'Pemrosesan stream', 'Data lake']],
            ['IF234705', 'Pemrosesan Bahasa Alami', 7, 3, true, ['Tokenisasi dan stemming', 'Word embedding', 'Klasifikasi teks']],
            ['IF234801', 'Tugas Akhir', 8, 6, false, ['Proposal tugas akhir', 'Penulisan buku TA', 'Persiapan sidang']],
            ['IF234802', 'Etika Profesi', 8, 2, false, ['Kode etik profesi', 'Hak kekayaan intelektual', 'Privasi data']],
        ];
    }

    /** S1 Rekayasa Perangkat Lunak (5053). */
    private static function rekayasaPerangkatLunak(): array
    {
        return [
            ['RP234101', 'Pengantar Rekayasa Perangkat Lunak', 1, 3, false, ['Siklus hidup perangkat lunak', 'Peran rekayasawan perangkat lunak', 'Studi kasus kegagalan proyek']],
            ['RP234102', 'Algoritma dan Pemrograman', 1, 4, false, ['Pseudokode dan flowchart', 'Fungsi dan rekursi', 'Array dan string']],
            ['RP234201', 'Konstruksi Perangkat Lunak', 2, 3, false, ['Clean code', 'Refactoring', 'Version control dengan Git']],
            ['RP234202', 'Struktur Data dan Algoritma', 2, 4, false, ['Stack dan queue', 'Pohon dan heap', 'Hashing']],
            ['RP234301', 'Analisis dan Spesifikasi Kebutuhan', 3, 3, false, ['Elisitasi kebutuhan', 'Use case dan user story', 'Dokumen SRS']],
            ['RP234302', 'Desain Perangkat Lunak', 3, 3, false, ['Prinsip SOLID', 'Design pattern', 'Diagram kelas dan sekuen']],
            ['RP234401', 'Pengujian Perangkat Lunak', 4, 3, false, ['Unit testing', 'Black box dan white box', 'Test-driven development']],
            ['RP234402', 'Arsitektur Perangkat Lunak', 4, 3, false, ['Gaya arsitektur', 'Microservices', 'Architecture decision record']],
            ['RP234501', 'Penjaminan Mutu Perangkat Lunak', 5, 3, false, ['Metrik kualitas', 'Code review', 'Standar ISO 25010']],
            ['RP234502', 'DevOps', 5, 3, false, ['Continuous integration', 'Kontainer dan orkestrasi', 'Monitoring']],
            ['RP234601', 'Pemeliharaan dan Evolusi Perangkat Lunak', 6, 3, false, ['Legacy code', 'Reverse engineering', 'Migrasi sistem']],
            ['RP234602', 'Proyek Perangkat Lunak', 6, 4, false, ['Perencanaan rilis', 'Kolaborasi tim', 'Demo ke klien']],
            ['RP234701', 'Keamanan Perangkat Lunak', 7, 3, true, ['Secure coding', 'Threat modeling', 'Analisis kerentanan']],
        ];
    }

    /** S1 Rekayasa Kecerdasan Artifisial (5054). */
    private static function rekayasaKecerdasanArtifisial(): array
    {
        return [
            ['RK234101', 'Pengantar Kecerdasan Artifisial', 1, 3, false, ['Sejarah kecerdasan artifisial', 'Agen cerdas', 'Etika kecerdasan artifisial']],
            ['RK234102', 'Pemrograman Python untuk AI', 1, 4, false, ['Sintaks dasar Python', 'NumPy dan pandas', 'Visualisasi data']],
            ['RK234201', 'Aljabar Linear untuk AI', 2, 3, false, ['Vektor dan matriks', 'Dekomposisi matriks', 'Analisis komponen utama']],
            ['RK234202', 'Statistika dan Probabilitas', 2, 3, false, ['Distribusi peluang', 'Inferensi Bayes', 'Uji hipotesis']],
            ['RK234301', 'Pembelajaran Mesin', 3, 4, false, ['Regresi linear dan logistik', 'Pohon keputusan', 'Validasi silang']],
            ['RK234302', 'Optimasi', 3, 3, false, ['Gradient descent', 'Optimasi konveks', 'Algoritma genetika']],
            ['RK234401', 'Pembelajaran Mendalam', 4, 4, false, ['Jaringan saraf tiruan', 'Convolutional neural network', 'Regularisasi']],
            ['RK234402', 'Representasi Pengetahuan dan Penalaran', 4, 3, false, ['Logika predikat', 'Ontologi', 'Penalaran probabilistik']],
            ['RK234501', 'Visi Komputer', 5, 3, false, ['Deteksi objek', 'Segmentasi citra', 'Augmentasi data']],
            ['RK234502', 'Pemrosesan Bahasa Alami', 5, 3, false, ['Tokenisasi', 'Word embedding', 'Arsitektur transformer']],
            ['RK234601', 'Pembelajaran Penguatan', 6, 3, false, ['Proses keputusan Markov', 'Q-learning', 'Policy gradient']],
            ['RK234602', 'MLOps', 6, 3, false, ['Pelacakan eksperimen', 'Deployment model', 'Pemantauan drift']],
            ['RK234701', 'Etika dan Tata Kelola AI', 7, 2, true, ['Bias dan keadilan', 'Explainable AI', 'Regulasi kecerdasan artifisial']],
        ];
    }
}

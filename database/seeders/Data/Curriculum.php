<?php

namespace Database\Seeders\Data;

/**
 * Kurikulum resmi tiga prodi HMTC ITS: mata kuliah bersama (MKWU/TPB) dan
 * mata kuliah masing-masing prodi (Teknik Informatika 5025, RPL 5053, RKA 5054).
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

    /** Mata kuliah bersama (MKWU / lintas prodi), muncul di katalog ketiga prodi. */
    private static function shared(): array
    {
        return [
            ['SM234101', 'Kalkulus 1', 1, 3, false, ['Limit dan kekontinuan', 'Turunan dan aplikasinya', 'Integral tak tentu']],
            ['SM234201', 'Kalkulus 2', 2, 3, false, ['Teknik integrasi', 'Deret tak hingga', 'Turunan parsial']],
            ['EF234305', 'Matematika Diskrit', 3, 3, false, ['Logika proposisi', 'Induksi matematika', 'Relasi dan fungsi']],
            ['ER234307', 'Perancangan Perangkat Lunak', 3, 3, false, ['Prinsip SOLID', 'Design pattern', 'Diagram kelas dan sekuen']],
            ['UG23490X', 'Agama', 6, 2, false, ['Etika beragama', 'Moderasi beragama', 'Nilai kemanusiaan']],
            ['UG234913', 'Kewarganegaraan', 6, 2, false, ['Identitas nasional', 'Demokrasi dan HAM', 'Wawasan nusantara']],
            ['UG234914', 'Bahasa Inggris', 6, 2, false, ['Academic reading', 'Technical writing', 'Presentation skills']],
            ['UG234915', 'Kewirausahaan Berbasis Teknologi', 6, 2, false, ['Model bisnis kanvas', 'Validasi pasar', 'Pitching produk']],
            ['UG234911', 'Pancasila', 7, 2, false, ['Pancasila sebagai dasar negara', 'Etika politik', 'Studi kasus kebangsaan']],
            ['UG234912', 'Bahasa Indonesia', 7, 2, false, ['Tata tulis ilmiah', 'Paragraf efektif', 'Penyuntingan karya ilmiah']],
            ['UG234916', 'Aplikasi Teknologi dan Transformasi Digital', 7, 3, false, ['Transformasi digital', 'Inovasi layanan', 'Tata kelola teknologi']],
        ];
    }

    /** S1 Teknik Informatika (5025). */
    private static function informatika(): array
    {
        return [
            // Semester 1
            ['EF234101', 'Dasar Pemrograman', 1, 4, false, ['Percabangan dan perulangan', 'Fungsi dan rekursi', 'Array dan string']],
            ['EF234102', 'Sistem Digital', 1, 3, false, ['Aljabar Boolean', 'Rangkaian kombinasional', 'Flip-flop dan counter']],
            ['EF234103', 'Aljabar Linier', 1, 3, false, ['Matriks dan determinan', 'Ruang vektor', 'Nilai dan vektor eigen']],
            ['EF234104', 'Sistem Basis Data', 1, 4, false, ['Model relasional dan ERD', 'Normalisasi', 'SQL dasar dan lanjut']],
            // Semester 2
            ['EF234201', 'Struktur Data', 2, 4, false, ['Linked list', 'Pohon biner dan AVL', 'Graf dan traversal']],
            ['EF234202', 'Sistem Operasi', 2, 4, false, ['Penjadwalan proses', 'Sinkronisasi dan deadlock', 'Manajemen memori']],
            ['EF234203', 'Organisasi Komputer', 2, 3, false, ['Arsitektur set instruksi', 'Pipelining', 'Hierarki memori']],
            ['EF234204', 'Komputasi Numerik', 2, 3, false, ['Akar persamaan', 'Interpolasi', 'Integrasi numerik']],
            ['EW234201', 'Pengenalan Teknologi Elektro dan Informatika Cerdas', 2, 2, false, ['Pengantar FTEIC', 'Etika rekayasa', 'Peta bidang informatika']],
            // Semester 3
            ['EF234301', 'Pemrograman Web', 3, 3, false, ['HTML, CSS, dan DOM', 'HTTP dan REST', 'Autentikasi sesi']],
            ['EF234302', 'Pemrograman Berorientasi Objek', 3, 3, false, ['Enkapsulasi dan pewarisan', 'Polimorfisme', 'Design pattern dasar']],
            ['EF234303', 'Jaringan Komputer', 3, 4, false, ['Model OSI dan TCP/IP', 'Routing', 'Subnetting']],
            ['EF234304', 'Teori Graf', 3, 3, false, ['Graf Euler dan Hamilton', 'Pohon merentang minimum', 'Pewarnaan graf']],
            ['EK234201', 'Konsep Kecerdasan Artifisial', 3, 3, false, ['Pencarian heuristik', 'Representasi pengetahuan', 'Penalaran probabilistik']],
            ['EF234307', 'Prinsip Pengembangan Perangkat Lunak', 3, 2, false, ['Siklus hidup perangkat lunak', 'Clean code', 'Kolaborasi Git']],
            // Semester 4
            ['EF234401', 'Pemrograman Jaringan', 4, 3, false, ['Socket TCP dan UDP', 'Protokol aplikasi', 'Server konkuren']],
            ['EF234402', 'Probabilitas dan Statistik', 4, 3, false, ['Variabel acak', 'Distribusi peluang', 'Uji hipotesis']],
            ['EF234403', 'Otomata', 4, 2, false, ['Automata hingga', 'Tata bahasa bebas konteks', 'Mesin Turing']],
            ['EF234404', 'Manajemen Basis Data', 4, 3, false, ['Transaksi dan konkurensi', 'Indeks dan optimasi kueri', 'Backup dan recovery']],
            ['EF234405', 'Perancangan dan Analisis Algoritma', 4, 3, false, ['Divide and conquer', 'Pemrograman dinamis', 'Algoritma greedy']],
            ['EF234406', 'Pembelajaran Mesin', 4, 3, false, ['Regresi dan klasifikasi', 'Evaluasi model', 'Jaringan saraf tiruan']],
            // Semester 5
            ['EF234501', 'Pemrograman Berbasis Kerangka Kerja', 5, 3, false, ['Arsitektur MVC', 'ORM dan migrasi', 'Autentikasi dan otorisasi']],
            ['EF234502', 'Keamanan Informasi', 5, 3, false, ['Kriptografi simetris', 'Infrastruktur kunci publik', 'Keamanan aplikasi web']],
            ['EF234503', 'Pemodelan dan Simulasi', 5, 3, false, ['Model sistem diskrit', 'Simulasi Monte Carlo', 'Validasi model']],
            ['EF234504', 'Grafika Komputer', 5, 3, false, ['Transformasi geometri', 'Proyeksi dan kamera', 'Shading dan tekstur']],
            ['EF234505', 'Rekayasa Berbasis Pengetahuan', 5, 3, false, ['Ontologi', 'Mesin inferensi', 'Sistem pakar']],
            // Semester 6
            ['EF234601', 'Pemrograman Perangkat Bergerak', 6, 3, false, ['Siklus hidup aplikasi', 'Penyimpanan lokal', 'Konsumsi API']],
            ['EF234602', 'Interaksi Manusia dan Komputer', 6, 3, false, ['Prinsip usability', 'Prototyping', 'Evaluasi heuristik']],
            ['EF234622', 'Capstone Project', 6, 3, false, ['Perancangan sistem terpadu', 'Implementasi tim', 'Presentasi prototipe']],
            ['EF234603', 'Kerja Praktik', 6, 4, false, ['Penyusunan proposal KP', 'Laporan kemajuan', 'Presentasi hasil']],
            // Semester 7
            ['EF234701', 'Etika Profesi', 7, 2, false, ['Kode etik profesi', 'Hak kekayaan intelektual', 'Privasi data']],
            ['EF234702', 'Pra Tugas Akhir', 7, 2, false, ['Tinjauan pustaka', 'Perumusan masalah', 'Proposal penelitian']],
            // Semester 8
            ['EF234801', 'Tugas Akhir', 8, 5, false, ['Eksperimen dan evaluasi', 'Penulisan buku TA', 'Persiapan sidang']],
            // Pilihan populer (pilihan lain bisa ditambah sewaktu-waktu lewat menu Admin)
            ['EF234508', 'Sistem Terdistribusi', 5, 3, true, ['Konsensus terdistribusi', 'Replikasi data', 'Toleransi kesalahan']],
            ['EF234509', 'Pemrograman Kompetitif', 5, 3, true, ['Struktur data lanjut', 'Graf dan aliran maksimum', 'Strategi penyelesaian soal']],
            ['EF234517', 'Pengolahan Citra dan Visi Komputer', 5, 3, true, ['Filter spasial', 'Segmentasi citra', 'Ekstraksi fitur']],
            ['EF234518', 'Penambangan Data', 5, 3, true, ['Praproses data', 'Clustering', 'Association rule']],
            ['EF234606', 'Keamanan Jaringan', 6, 3, true, ['Firewall dan IDS', 'VPN dan TLS', 'Analisis paket']],
            ['EF234614', 'Desain Pengalaman Pengguna', 6, 3, true, ['Riset pengguna', 'Arsitektur informasi', 'Usability testing']],
            ['EF234619', 'Deep Learning', 6, 3, true, ['Convolutional neural network', 'Recurrent network', 'Regularisasi']],
            ['EF234703', 'Teknologi IoT', 7, 3, true, ['Sensor dan aktuator', 'Protokol MQTT', 'Integrasi cloud IoT']],
            ['EF234704', 'Komputasi Awan', 7, 3, true, ['Virtualisasi dan kontainer', 'Layanan IaaS/PaaS', 'Skalabilitas']],
            ['EF234712', 'Big Data', 7, 3, true, ['Ekosistem Hadoop', 'Pemrosesan stream', 'Data lake']],
        ];
    }

    /** S1 Rekayasa Perangkat Lunak (5053). */
    private static function rekayasaPerangkatLunak(): array
    {
        return [
            // Semester 1
            ['ER234101', 'Pengembangan Perangkat Lunak', 1, 3, false, ['Siklus hidup perangkat lunak', 'Peran rekayasawan', 'Kolaborasi tim']],
            ['ER234102', 'Dasar Pemrograman', 1, 4, false, ['Percabangan dan perulangan', 'Fungsi dan rekursi', 'Array dan string']],
            ['ER234103', 'Sistem Digital dan Organisasi Komputer', 1, 3, false, ['Aljabar Boolean', 'Arsitektur prosesor', 'Hierarki memori']],
            ['ER234104', 'Sistem Basis Data', 1, 4, false, ['Model relasional dan ERD', 'Normalisasi', 'SQL dasar']],
            ['ER234105', 'Aljabar Linier', 1, 3, false, ['Matriks dan determinan', 'Ruang vektor', 'Transformasi linier']],
            // Semester 2
            ['ER234201', 'Rekayasa Kebutuhan', 2, 3, false, ['Elisitasi kebutuhan', 'Use case dan user story', 'Dokumen SRS']],
            ['ER234202', 'Pemrograman Berorientasi Objek', 2, 3, false, ['Enkapsulasi dan pewarisan', 'Polimorfisme', 'Prinsip OOP']],
            ['ER234203', 'Struktur Data', 2, 4, false, ['Linked list', 'Pohon dan heap', 'Hashing']],
            ['ER234204', 'Komputasi Numerik', 2, 3, false, ['Akar persamaan', 'Interpolasi', 'Integrasi numerik']],
            ['EE234101', 'Pengenalan Teknologi Elektro dan Informatika Cerdas', 2, 2, false, ['Pengantar FTEIC', 'Etika rekayasa', 'Peta bidang RPL']],
            // Semester 3
            ['ER234301', 'Sistem Operasi dan Jaringan Komputer', 3, 4, false, ['Manajemen proses dan memori', 'Model TCP/IP', 'Routing dasar']],
            ['ER234302', 'Pemrograman Web', 3, 3, false, ['HTML, CSS, dan DOM', 'HTTP dan REST', 'Autentikasi sesi']],
            ['ER234303', 'Konsep Kecerdasan Artifisial', 3, 3, false, ['Pencarian heuristik', 'Representasi pengetahuan', 'Pembelajaran dasar']],
            ['ER234304', 'Perancangan dan Analisis Algoritma', 3, 3, false, ['Divide and conquer', 'Pemrograman dinamis', 'Algoritma greedy']],
            ['ER234305', 'Pemrograman Perangkat Bergerak', 3, 3, false, ['Siklus hidup aplikasi', 'Penyimpanan lokal', 'Konsumsi API']],
            ['ER234306', 'Teori Graf', 3, 3, false, ['Graf Euler dan Hamilton', 'Pohon merentang minimum', 'Pewarnaan graf']],
            // Semester 4
            ['ER234401', 'Analisis dan Perancangan Sistem Informasi', 4, 3, false, ['Pemodelan proses bisnis', 'Diagram UML', 'Spesifikasi sistem']],
            ['ER234402', 'Konstruksi Perangkat Lunak', 4, 3, false, ['Clean code', 'Refactoring', 'Defensive programming']],
            ['ER234403', 'Arsitektur Perangkat Lunak', 4, 3, false, ['Gaya arsitektur', 'Microservices', 'Architecture decision record']],
            ['ER234404', 'Otomata', 4, 2, false, ['Automata hingga', 'Tata bahasa bebas konteks', 'Mesin Turing']],
            ['ER234405', 'Probabilitas dan Statistik', 4, 3, false, ['Variabel acak', 'Distribusi peluang', 'Uji hipotesis']],
            ['ER234406', 'Interaksi Manusia dan Komputer', 4, 3, false, ['Prinsip usability', 'Prototyping', 'Evaluasi heuristik']],
            ['ER234407', 'Pemrograman Berbasis Kerangka Kerja', 4, 3, false, ['Arsitektur MVC', 'ORM dan migrasi', 'Autentikasi dan otorisasi']],
            // Semester 5
            ['ER234501', 'Metode Formal', 5, 3, false, ['Logika spesifikasi', 'Verifikasi model', 'Pembuktian kebenaran']],
            ['ER234502', 'Pengujian Perangkat Lunak', 5, 3, false, ['Unit testing', 'Black box dan white box', 'Test-driven development']],
            ['ER234503', 'Kualitas Perangkat Lunak', 5, 3, false, ['Metrik kualitas', 'Code review', 'Standar ISO 25010']],
            ['ER234504', 'Manajemen Proyek Perangkat Lunak', 5, 3, false, ['Scrum dan sprint', 'Estimasi biaya', 'Manajemen risiko']],
            ['ER234505', 'Evolusi Perangkat Lunak', 5, 3, false, ['Legacy code', 'Reverse engineering', 'Migrasi sistem']],
            // Semester 6
            ['ER234601', 'Proyek Perangkat Lunak', 6, 3, false, ['Perencanaan rilis', 'Kolaborasi tim', 'Demo ke klien']],
            ['ER234602', 'Kerja Praktik', 6, 4, false, ['Penyusunan proposal KP', 'Laporan kemajuan', 'Presentasi hasil']],
            // Semester 7
            ['ER234701', 'Etika Profesi', 7, 2, false, ['Kode etik profesi', 'Hak kekayaan intelektual', 'Privasi data']],
            ['ER234702', 'Pra Tugas Akhir', 7, 2, false, ['Tinjauan pustaka', 'Perumusan masalah', 'Proposal penelitian']],
            // Semester 8
            ['ER234801', 'Tugas Akhir', 8, 5, false, ['Implementasi dan evaluasi', 'Penulisan buku TA', 'Persiapan sidang']],
        ];
    }

    /** S1 Rekayasa Kecerdasan Artifisial (5054). */
    private static function rekayasaKecerdasanArtifisial(): array
    {
        return [
            // Semester 1
            ['EA234101', 'Aljabar Linier', 1, 3, false, ['Vektor dan matriks', 'Dekomposisi matriks', 'Nilai dan vektor eigen']],
            ['EW234101', 'Pengenalan Teknologi Elektro dan Informatika Cerdas', 1, 2, false, ['Pengantar FTEIC', 'Etika kecerdasan artifisial', 'Peta bidang RKA']],
            ['EA234102', 'Dasar Pemrograman', 1, 4, false, ['Percabangan dan perulangan', 'Fungsi dan rekursi', 'Struktur data dasar']],
            ['EA234103', 'Matematika Diskrit', 1, 3, false, ['Logika proposisi', 'Induksi matematika', 'Relasi dan fungsi']],
            ['EA234104', 'Sistem Operasi', 1, 3, false, ['Manajemen proses', 'Sinkronisasi', 'Manajemen memori']],
            ['EA234105', 'Basis Data', 1, 3, false, ['Model relasional dan ERD', 'Normalisasi', 'SQL dasar']],
            // Semester 2
            ['EA234201', 'Probabilitas dan Statistik', 2, 3, false, ['Distribusi peluang', 'Inferensi Bayes', 'Uji hipotesis']],
            ['EA234202', 'Konsep Kecerdasan Artifisial', 2, 3, false, ['Agen cerdas', 'Pencarian heuristik', 'Representasi pengetahuan']],
            ['EA234203', 'Struktur Data', 2, 4, false, ['Linked list', 'Pohon dan graf', 'Hashing']],
            ['EA234204', 'Jaringan Komputer', 2, 3, false, ['Model TCP/IP', 'Routing', 'Subnetting']],
            ['EA234205', 'Teori Graf', 2, 3, false, ['Graf Euler dan Hamilton', 'Pohon merentang minimum', 'Pewarnaan graf']],
            // Semester 3
            ['EA234301', 'Keamanan Informasi', 3, 3, false, ['Kriptografi dasar', 'Keamanan sistem', 'Privasi data']],
            ['EA234302', 'Perancangan dan Analisis Algoritma', 3, 3, false, ['Divide and conquer', 'Pemrograman dinamis', 'Algoritma greedy']],
            ['EA234303', 'Pemrograman Berorientasi Objek', 3, 3, false, ['Enkapsulasi dan pewarisan', 'Polimorfisme', 'Design pattern']],
            ['EA234304', 'Pembelajaran Mesin', 3, 3, false, ['Regresi dan klasifikasi', 'Pohon keputusan', 'Validasi silang']],
            ['EA234305', 'Kecerdasan Komputasional', 3, 3, false, ['Logika fuzzy', 'Algoritma genetika', 'Swarm intelligence']],
            ['EA234306', 'Penambangan Data', 3, 3, false, ['Praproses data', 'Clustering', 'Association rule']],
            // Semester 4
            ['EA234401', 'Dasar Pengembangan dan Perancangan Perangkat Lunak', 4, 3, false, ['Rekayasa kebutuhan', 'Diagram UML', 'Pengujian dasar']],
            ['EA234402', 'Grafika Komputer', 4, 3, false, ['Transformasi geometri', 'Proyeksi dan kamera', 'Shading']],
            ['EA234403', 'Interaksi Manusia dan Komputer', 4, 3, false, ['Prinsip usability', 'Prototyping', 'Evaluasi antarmuka']],
            ['EA234404', 'Pemrograman Web', 4, 3, false, ['HTML, CSS, dan DOM', 'HTTP dan REST', 'Integrasi layanan']],
            ['EA234405', 'Deep Learning', 4, 3, false, ['Convolutional neural network', 'Sequence model', 'Regularisasi']],
            ['EA234406', 'Pengolahan Citra Digital', 4, 3, false, ['Filter spasial', 'Segmentasi', 'Morfologi citra']],
            ['EA234501', 'Pemrosesan Bahasa Natural', 4, 3, false, ['Tokenisasi', 'Word embedding', 'Arsitektur transformer']],
            // Semester 5
            ['EA234502', 'Pemodelan 3D', 5, 3, false, ['Mesh modeling', 'Texturing', 'Rendering 3D']],
            ['EA234503', 'Visi Komputer', 5, 3, false, ['Deteksi objek', 'Segmentasi semantik', 'Estimasi pose']],
            ['EA234504', 'Gim Cerdas', 5, 3, false, ['Pathfinding', 'Behavior tree', 'Procedural content']],
            ['EA234505', 'Realitas X', 5, 3, false, ['Augmented reality', 'Virtual reality', 'Interaksi spasial']],
            ['EA234506', 'Visualisasi Informasi', 5, 3, false, ['Persepsi visual', 'Pemetaan data', 'Dasbor interaktif']],
            ['EA234508', 'Komputasi Biomedik', 5, 3, false, ['Sinyal biomedis', 'Citra medis', 'Analisis klinis']],
            ['EA234509', 'Kecerdasan Bisnis', 5, 3, false, ['Data warehouse', 'OLAP', 'Analitik keputusan']],
            ['EA234603', 'Temu Kembali Informasi', 5, 3, false, ['Inverted index', 'TF-IDF dan BM25', 'Evaluasi pencarian']],
            // Semester 6
            ['EA234601', 'Capstone Project', 6, 3, false, ['Perancangan sistem cerdas', 'Implementasi tim', 'Evaluasi prototipe']],
            ['EA234604', 'Robotika', 6, 3, false, ['Kinematika robot', 'SLAM', 'Kendali otonom']],
            ['EA234605', 'Visi Komputer 3D', 6, 3, false, ['Geometri epipolar', 'Rekonstruksi 3D', 'Point cloud']],
            ['EA234606', 'Perancangan dan Pengembangan Gim', 6, 3, false, ['Game loop', 'Fisika gim', 'Desain level']],
            ['EA234607', 'Pemrograman XR', 6, 3, false, ['SDK AR/VR', 'Tracking spasial', 'Optimasi frame rate']],
            ['EA234701', 'Etika Profesi', 6, 2, false, ['Kode etik profesi', 'Etika AI', 'Privasi data']],
            // Semester 7
            ['EA234602', 'Kerja Praktik', 7, 4, false, ['Penyusunan proposal KP', 'Laporan kemajuan', 'Presentasi hasil']],
            ['EA234702', 'Proposal Tugas Akhir', 7, 2, false, ['Tinjauan pustaka', 'Perumusan masalah', 'Metodologi penelitian']],
            ['EA234704', 'Komputasi Sosial', 7, 3, false, ['Analisis jejaring sosial', 'Difusi informasi', 'Deteksi komunitas']],
            // Semester 8
            ['EA234801', 'Tugas Akhir', 8, 5, false, ['Eksperimen dan evaluasi', 'Penulisan buku TA', 'Persiapan sidang']],
        ];
    }
}

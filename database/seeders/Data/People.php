<?php

namespace Database\Seeders\Data;

/**
 * Nama fiktif untuk akun contoh (tanpa Faker, supaya seeder tetap jalan di produksi `--no-dev`).
 */
class People
{
    /**
     * @return array<int, string>
     */
    public static function students(): array
    {
        return [
            'Raka Aditya Pratama', 'Nadia Kirana Putri', 'Bagas Wicaksono', 'Salsabila Rahmadani',
            'Fikri Maulana Akbar', 'Dewi Anggraeni Lestari', 'Yoga Prasetyo', 'Alya Nur Fadhilah',
            'Rizky Ramadhan Hakim', 'Putu Ayu Wulandari', 'Kevin Christian Halim', 'Anisa Zahra Maharani',
            'Dimas Arya Nugroho', 'Gita Permata Sari', 'Hendra Saputra', 'Intan Maharani Siregar',
            'Joko Susilo Wibowo', 'Kadek Bayu Mahendra', 'Laras Ayuningtyas', 'Muhammad Faris Al Ghifari',
            'Nabila Khairunnisa', 'Oktavianus Lumbantobing', 'Rahma Aulia Safitri', 'Satria Bimantara',
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function lecturers(): array
    {
        return [
            'Dr. Arini Kusumawardani', 'Ir. Bambang Hartono, M.Kom.', 'Dr. Eng. Citra Rahmawati',
            'Dimas Haryanto, S.Kom., M.T.', 'Prof. Endang Suryani', 'Fajar Nugraha, Ph.D.',
        ];
    }
}

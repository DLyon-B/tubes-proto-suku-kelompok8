<?php

namespace Database\Seeders;

use App\Models\Suku;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin ProtoSuku',
                'email' => 'admin@protosuku.test',
                'password' => Hash::make('admin123'),
            ]
        );

        $dataSuku = [
            [
                'nama_suku' => 'Minangkabau',
                'pulau' => 'Sumatera',
                'provinsi' => 'Sumatera Barat',
                'latitude' => -0.9471,
                'longitude' => 100.4172,
                'deskripsi' => 'Suku Minangkabau merupakan kelompok etnis yang mendiami dataran tinggi Bukit Barisan di Sumatera Barat, menganut sistem kekerabatan matrilineal terbesar di dunia dengan ikon arsitektur Rumah Gadang dan filosofi Adat basandi syarak, syarak basandi Kitabullah.',
            ],
            [
                'nama_suku' => 'Batak Toba',
                'pulau' => 'Sumatera',
                'provinsi' => 'Sumatera Utara',
                'latitude' => 2.6500,
                'longitude' => 98.8750,
                'deskripsi' => 'Suku Batak Toba berasal dari kawasan sekitar Danau Toba di Sumatera Utara, dikenal dengan sistem marga, kain tenun Ulos, rumah adat Bolon, serta seni musik Gondang Sabangunan.',
            ],
            [
                'nama_suku' => 'Jawa',
                'pulau' => 'Jawa',
                'provinsi' => 'Jawa Tengah',
                'latitude' => -7.1500,
                'longitude' => 110.1400,
                'deskripsi' => 'Suku Jawa merupakan kelompok etnis terbesar di Indonesia yang mendiami bagian tengah dan timur Pulau Jawa, memiliki warisan budaya wayang kulit, gamelan, batik, serta arsitektur rumah Joglo.',
            ],
            [
                'nama_suku' => 'Bali',
                'pulau' => 'Bali',
                'provinsi' => 'Bali',
                'latitude' => -8.4095,
                'longitude' => 115.1889,
                'deskripsi' => 'Suku Bali mendiami Pulau Bali dengan tradisi seni tari (Kecak, Pendet, Barong), sistem pengairan tradisional Subak, serta arsitektur pura dan rumah adat berkonsep Tri Hita Karana.',
            ],
            [
                'nama_suku' => 'Dayak',
                'pulau' => 'Kalimantan',
                'provinsi' => 'Kalimantan Barat',
                'latitude' => 0.0000,
                'longitude' => 110.0000,
                'deskripsi' => 'Dayak merupakan sebutan bagi masyarakat adat asli Pulau Kalimantan yang hidup selaras dengan hutan hujan tropis, dikenal melalui rumah panjang Betang, ukiran perisai, dan senjata tradisional Mandau.',
            ],
            [
                'nama_suku' => 'Asmat',
                'pulau' => 'Papua',
                'provinsi' => 'Papua Selatan',
                'latitude' => -5.5000,
                'longitude' => 138.5000,
                'deskripsi' => 'Suku Asmat berasal dari wilayah pesisir selatan Papua dan terkenal secara internasional atas tradisi seni ukir kayu yang sangat halus serta rumah bujang Jew.',
            ],
        ];

        foreach ($dataSuku as $item) {
            $suku = Suku::updateOrCreate(['nama_suku' => $item['nama_suku']], $item);

            if ($suku->nama_suku === 'Minangkabau') {
                $suku->bahasas()->firstOrCreate(['nama_bahasa' => 'Minang']);
                $suku->budayas()->firstOrCreate(
                    ['nama_budaya' => 'Rumah Gadang'],
                    [
                        'kategori' => 'Rumah adat',
                        'deskripsi' => 'Rumah Gadang merupakan simbol utama arsitektur Minangkabau dengan bentuk atap melengkung menyerupai tanduk kerbau.',
                    ]
                );
                $suku->referensis()->firstOrCreate(
                    ['judul_sumber' => 'Filosofi Sistem Kekerabatan Matrilineal sebagai Perlindungan Sosial Keluarga pada Masyarakat Minangkabau'],
                    [
                        'tahun' => '2019',
                        'tautan' => 'https://journal.uinjkt.ac.id/index.php/empati/article/download/164',
                    ]
                );
            }
        }
    }
}
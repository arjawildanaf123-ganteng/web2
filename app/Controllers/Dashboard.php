<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    /** Data mahasiswa (dipakai bersama oleh topbar, sidebar, dashboard, profil). */
    private function mahasiswa(): array
    {
        return [
            'nama'     => 'Arja Wildana F',
            'nim'      => '25.240.0005',
            'prodi'    => 'Teknik Informatika',
            'jenjang'  => 'Sarjana (S1)',
            'kampus'   => 'IWIMA Pekalongan',
            'kelas'    => '3P41',
            'semester' => 3,
            'tahun'    => '2026/2027',
            'periode'  => 'Gasal',
            'foto'     => 'assets/img/foto-profil.svg',
            // Ubah data di bawah ini sesuai biodata asli Anda
            'ttl'      => 'Isi tempat, tanggal lahir',
            'gender'   => 'Laki-laki',
            'alamat'   => 'Isi alamat domisili',
            'email'    => 'isi.email@contoh.ac.id',
            'minat'    => ['Web Development', 'Backend CI4', 'Data Science', 'Basis Data'],
            'skill'    => ['PHP', 'CodeIgniter 4', 'HTML/CSS', 'Bootstrap', 'MySQL', 'Git'],
        ];
    }

    private function jadwal(): array
    {
        return [
            ['Senin',  '07:30', '09:10', 'D1.1',  'KB214', 'Pemrograman Berbasis Web II',  'Taufiqurrohman',            'Teori'],
            ['Senin',  '09:15', '10:55', 'LAB 5', 'KB214', 'Pemrograman Berbasis Web II',  'Taufiqurrohman',            'Praktek'],
            ['Senin',  '11:00', '12:40', 'C.6',   'KB338', 'Desain Sistem Informasi',      'Tri Agus Setiawan, M.Kom',  'Teori'],
            ['Selasa', '09:15', '10:55', 'C.4',   'KB217', 'Kecerdasan Buatan',            'Taryadi, M.Cs',             'Teori'],
            ['Selasa', '11:00', '12:40', 'C.4',   'KB217', 'Kecerdasan Buatan',            'Taryadi, M.Cs',             'Teori'],
            ['Selasa', '13:00', '14:40', 'D1.1',  'KB347', 'Data Science',                 'Ari Putra Wibowo, S.Kom',   'Teori'],
            ['Selasa', '15:00', '16:40', 'LAB 1', 'KB347', 'Data Science',                 'Ari Putra Wibowo, S.Kom',   'Praktek'],
            ['Rabu',   '11:00', '12:40', 'B1.3',  'KB355', 'Big Data',                     'Arief Soma, ST, M.Kom',     'Teori'],
            ['Rabu',   '13:00', '14:40', 'LAB 1', 'KB349', 'Pemrograman Berorientasi Objek', 'Anas Syaifudin, S.Kom',  'Praktek'],
            ['Jumat',  '07:30', '09:10', 'A1.2',  'KB212', 'Statistik',                    'Era Yunianto, M.Kom',       'Teori'],
            ['Jumat',  '09:15', '10:55', 'A1.2',  'KB187', 'Sistem Operasi',               'Mosses Aidjilli, M.Kom',    'Teori'],
        ];
    }

    private function dataBersama(string $title, string $active): array
    {
        return [
            'title'  => $title,
            'active' => $active,
            'mhs'    => $this->mahasiswa(),
        ];
    }

    public function index(): string
    {
        $jadwal  = $this->jadwal();
        $hari    = array_unique(array_column($jadwal, 0));
        $matkul  = array_unique(array_column($jadwal, 5));
        $praktek = count(array_filter($jadwal, static fn ($j) => $j[7] === 'Praktek'));

        $data = $this->dataBersama('Dashboard', 'dashboard') + [
            'jumlahMatkul'  => count($matkul),
            'jumlahHari'    => count($hari),
            'jumlahSesi'    => count($jadwal),
            'jumlahPraktek' => $praktek,
            'jadwal'        => $jadwal,
        ];

        return view('dashboard', $data);
    }

    public function profil(): string
    {
        $data = $this->dataBersama('Profil Mahasiswa', 'profil') + [
            'jadwal' => $this->jadwal(),
        ];

        return view('profil', $data);
    }
}

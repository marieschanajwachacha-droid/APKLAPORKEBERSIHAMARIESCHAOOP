<?php
namespace App\Controllers;

class LandingController
{
    public function view(string $page = 'home'): string
    {
        $views = [
            'home' => 'views/landing/home.php',
            'daftarlaporan' => 'views/landing/daftarlaporan.php',
            'detillaporan' => 'views/landing/detillaporan.php',
            'daftarkategori' => 'views/landing/daftarkategori.php',
            'detilkategori' => 'views/landing/detilkategori.php',
            'daftarlokasi' => 'views/landing/daftarlokasi.php',
            'tentang' => 'views/landing/tentang.php',
            'kontak' => 'views/landing/kontak.php',
            'daftarisi' => 'views/landing/daftarisi.php',
        ];

        if (!isset($views[$page])) {
            throw new \InvalidArgumentException('Halaman publik tidak ditemukan.');
        }

        return $views[$page];
    }
}

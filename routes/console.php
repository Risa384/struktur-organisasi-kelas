<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about-kelas', function () {
    $this->info('Aplikasi Struktur Organisasi Kelas - Laravel 12');
})->purpose('Menampilkan informasi aplikasi');

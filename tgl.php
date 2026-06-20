<?php
$date = date('Y-m-d');
$bulanIndonesia = [
    'January' => 'Januari',
    'February' => 'Februari',
    'March' => 'Maret',
    'April' => 'April',
    'May' => 'Mei',
    'June' => 'Juni',
    'July' => 'Juli',
    'August' => 'Agustus',
    'September' => 'September',
    'October' => 'Oktober',
    'November' => 'November',
    'December' => 'Desember'
];

// Fungsi untuk mengubah tanggal menjadi format Indonesia
function tglIndonesia($tanggal) {
    global $bulanIndonesia;
    $timestamp = strtotime($tanggal);
    $bulan = date('F', $timestamp); // Ambil bulan dalam bahasa Inggris
    $bulan = $bulanIndonesia[$bulan]; // Ganti dengan bulan dalam bahasa Indonesia
    return date('d', $timestamp) . ' ' . $bulan . ' ' . date('Y', $timestamp);
}

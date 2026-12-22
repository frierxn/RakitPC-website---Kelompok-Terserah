<?php

if (!function_exists('rp')) {
    /**
     * Format angka menjadi rupiah.
     * Contoh: rp(5499000) => "Rp5.499.000"
     */
    function rp($n): string
    {
        return 'Rp' . number_format((float) $n, 0, ',', '.');
    }
}

if (!function_exists('stars')) {
    /**
     * Render bintang rating 1-5.
     * Contoh: stars(4) => "★★★★☆"
     */
    function stars(float $n): string
    {
        $full = (int) round($n);
        return str_repeat('★', $full) . str_repeat('☆', 5 - $full);
    }
}

if (!function_exists('tgl_id')) {
    /**
     * Format tanggal ke format Indonesia.
     * Contoh: tgl_id('2026-11-26') => "26 Nov 2026"
     */
    function tgl_id($date): string
    {
        return \Carbon\Carbon::parse($date)->locale('id')->isoFormat('D MMM YYYY');
    }
}
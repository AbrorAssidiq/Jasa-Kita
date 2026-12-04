<?php

function homepage_category_icon(string $slug): string
{
    $paths = [
        'rumah-bangunan' => '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
        'kebersihan' => '<path d="m12 3 2.2 6.8L21 12l-6.8 2.2L12 21l-2.2-6.8L3 12l6.8-2.2z"/>',
        'teknologi' => '<rect x="4" y="5" width="16" height="12" rx="2"/><path d="M8 21h8m-4-4v4"/>',
        'kendaraan' => '<path d="m5 11 2-5h10l2 5 2 2v5h-3v-2H6v2H3v-5z"/><path d="M5 11h14"/><circle cx="7.5" cy="15" r=".7"/><circle cx="16.5" cy="15" r=".7"/>',
        'acara-hiburan' => '<path d="M12 3v18m-9-9h18M5.6 5.6l12.8 12.8m0-12.8L5.6 18.4"/>',
        'kecantikan-perawatan-diri' => '<circle cx="12" cy="12" r="8"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01"/>',
        'kesehatan-kebugaran' => '<path d="M20.8 8.6c0 4.2-8.8 10-8.8 10s-8.8-5.8-8.8-10A4.6 4.6 0 0 1 12 6.1a4.6 4.6 0 0 1 8.8 2.5z"/>',
        'pendidikan-kursus' => '<path d="M3 5.5A2.5 2.5 0 0 1 5.5 3H12v18H5.5A2.5 2.5 0 0 0 3 23z"/><path d="M21 5.5A2.5 2.5 0 0 0 18.5 3H12v18h6.5a2.5 2.5 0 0 1 2.5 2z"/>',
        'makanan-katering' => '<path d="M4 11h16l-2 9H6zM7 7V4m5 3V3m5 4V4"/>',
        'pindahan-logistik' => '<path d="M3 7h11v11H3zM14 11h4l3 3v4h-7z"/><circle cx="7" cy="19" r="2"/><circle cx="18" cy="19" r="2"/>',
    ];
    $path = $paths[$slug] ?? '<circle cx="12" cy="12" r="9"/><path d="m16 8-2.5 5.5L8 16l2.5-5.5z"/>';

    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
}

<?php

namespace App\Support;

use DOMComment;
use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;

/**
 * Pembersih HTML berbasis daftar putih untuk isi berita/pengumuman.
 * Hanya tag pemformatan teks yang dipertahankan; skrip, bingkai, formulir, gaya,
 * penangan peristiwa (onclick, onerror, ...), dan tautan javascript: dibuang.
 */
class HtmlBersih
{
    /** Tag yang dipertahankan (pemformatan teks dasar). */
    private const TAG_DIIZINKAN = [
        'p', 'br', 'hr', 'strong', 'b', 'em', 'i', 'u', 'ul', 'ol', 'li',
        'h2', 'h3', 'h4', 'blockquote', 'a',
        'table', 'thead', 'tbody', 'tr', 'th', 'td',
    ];

    /** Tag yang dibuang beserta seluruh isinya. */
    private const TAG_BUANG_PENUH = [
        'script', 'style', 'iframe', 'frame', 'frameset', 'object', 'embed', 'applet',
        'noscript', 'template', 'form', 'input', 'button', 'textarea', 'select', 'option',
        'svg', 'math', 'link', 'meta', 'base', 'head', 'title', 'audio', 'video', 'canvas',
    ];

    public static function bersihkan(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        $dokumen = new DOMDocument('1.0', 'UTF-8');
        $sebelumnya = libxml_use_internal_errors(true);
        $dokumen->loadHTML(
            '<?xml encoding="UTF-8"><div id="__akar">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($sebelumnya);

        $akar = (new DOMXPath($dokumen))->query('//div[@id="__akar"]')->item(0);
        if (!$akar) {
            return e($html); // gagal diurai: tampilkan sebagai teks biasa
        }

        self::bersihkanAnak($akar);

        $hasil = '';
        foreach ($akar->childNodes as $anak) {
            $hasil .= $dokumen->saveHTML($anak);
        }

        return trim($hasil);
    }

    private static function bersihkanAnak(DOMNode $induk): void
    {
        foreach (iterator_to_array($induk->childNodes) as $anak) {
            if ($anak instanceof DOMComment) {
                $induk->removeChild($anak);
                continue;
            }

            if (!$anak instanceof DOMElement) {
                continue; // teks
            }

            $tag = strtolower($anak->nodeName);

            if (in_array($tag, self::TAG_BUANG_PENUH, true)) {
                $induk->removeChild($anak);
                continue;
            }

            self::bersihkanAnak($anak);

            if (!in_array($tag, self::TAG_DIIZINKAN, true)) {
                // Tag tak dikenal: buang tag-nya, pertahankan isinya.
                while ($anak->firstChild) {
                    $induk->insertBefore($anak->firstChild, $anak);
                }
                $induk->removeChild($anak);
                continue;
            }

            self::bersihkanAtribut($anak, $tag);
        }
    }

    private static function bersihkanAtribut(DOMElement $elemen, string $tag): void
    {
        $href = $tag === 'a' ? self::hrefAman($elemen) : null;

        // Buang semua atribut (class, style, on*, dst.); hanya href aman pada tautan yang dipulihkan.
        foreach (iterator_to_array($elemen->attributes) as $atribut) {
            $elemen->removeAttribute($atribut->nodeName);
        }

        if ($href !== null) {
            $elemen->setAttribute('href', $href);
            $elemen->setAttribute('rel', 'noopener noreferrer');
            if (preg_match('#^https?:#i', $href)) {
                $elemen->setAttribute('target', '_blank');
            }
        }
    }

    /** Kembalikan href hanya jika skemanya aman (http, https, mailto, tel, path internal, atau anchor). */
    private static function hrefAman(DOMElement $elemen): ?string
    {
        $nilai = trim($elemen->getAttribute('href'));
        // Hilangkan spasi/karakter kontrol yang dipakai untuk menyamarkan skema ("java\tscript:").
        $ringkas = preg_replace('/[\x00-\x20]+/', '', $nilai);

        if (preg_match('#^(https?:|mailto:|tel:)#i', $ringkas)
            || preg_match('#^/(?!/)#', $ringkas)
            || str_starts_with($ringkas, '#')) {
            return $nilai;
        }

        return null;
    }
}

<?php

namespace App\Models\Concerns;

/**
 * Buang warna teks/latar inline dari HTML rich-text sebelum disimpan.
 *
 * Situs publik memakai latar navy gelap dengan teks terang (diwarisi dari
 * .news-detail-prose/.about-prose), sedangkan editor admin berlatar putih.
 * Teks hasil paste dari Word/Google Docs/web membawa style="color:..." hitam
 * yang menang atas CSS pewarisan dan menjadi tak terlihat di halaman publik.
 */
trait StripsRichTextColors
{
    public static function bootStripsRichTextColors(): void
    {
        static::saving(function (self $model): void {
            if (filled($model->body)) {
                $model->body = static::stripRichTextColors((string) $model->body);
            }
        });
    }

    public static function stripRichTextColors(string $html): string
    {
        $html = preg_replace_callback(
            '/\bstyle\s*=\s*("([^"]*)"|\'([^\']*)\')/i',
            function (array $matches): string {
                $quote = $matches[1][0];
                $value = $matches[2] !== '' ? $matches[2] : ($matches[3] ?? '');
                $value = preg_replace('/(?<![\w-])(?:background-color|background|color)\s*:[^;]+;?/i', '', $value) ?? $value;
                $value = trim(trim(preg_replace('/;{2,}/', ';', $value) ?? $value), '; ');

                return $value === '' ? '' : 'style='.$quote.$value.$quote;
            },
            $html
        ) ?? $html;

        $html = preg_replace('/(<font\b[^>]*?)\scolor\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '$1', $html) ?? $html;

        $html = preg_replace_callback(
            '/\bclass\s*=\s*("([^"]*)"|\'([^\']*)\')/i',
            function (array $matches): string {
                $quote = $matches[1][0];
                $value = $matches[2] !== '' ? $matches[2] : ($matches[3] ?? '');
                $value = trim(preg_replace('/\s+/', ' ', preg_replace('/\bql-(?:color|bg)-[^\s]+/', '', $value) ?? $value) ?? '');

                return $value === '' ? '' : 'class='.$quote.$value.$quote;
            },
            $html
        ) ?? $html;

        return $html;
    }
}

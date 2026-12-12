<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\ActivityFactory;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class Activity extends Model
{
    /** @use HasFactory<ActivityFactory> */
    use HasFactory, HasUniqueSlug;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'thumbnail',
        'drive_url',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->latest('id');
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        if (blank($this->thumbnail)) {
            return null;
        }

        return str_starts_with((string) $this->thumbnail, 'http')
            ? $this->thumbnail
            : asset($this->thumbnail);
    }

    /**
     * Google Drive file or folder ID taken from the link shared by the admin.
     */
    public function getDriveIdAttribute(): ?string
    {
        return self::extractDriveId($this->drive_url);
    }

    public function getDriveIsFolderAttribute(): bool
    {
        $url = (string) $this->drive_url;

        if (str_contains($url, '/folders/')) {
            return true;
        }

        if (str_contains($url, '/file/') || str_contains($url, 'docs.google.com')) {
            return false;
        }

        // Tautan "open?id=..." umumnya dipakai untuk folder yang dibagikan.
        return true;
    }

    /**
     * URL aman untuk ditempel di dalam iframe.
     */
    public function getDriveEmbedUrlAttribute(): ?string
    {
        if (blank($this->drive_id)) {
            return null;
        }

        return $this->drive_is_folder
            ? 'https://drive.google.com/embeddedfolderview?id='.$this->drive_id.'#grid'
            : 'https://drive.google.com/file/d/'.$this->drive_id.'/preview';
    }

    /**
     * Seluruh isi album Google Drive, diambil langsung dari folder publik
     * agar galeri dapat ditampilkan dengan tampilan situs sendiri. Isi
     * subfolder di dalamnya ikut dimuat dan menyatu di galeri yang sama,
     * begitu juga berkas selain foto/video.
     *
     * @return array<int, array{id: string, title: string, type: string, thumbnail: string, full: string, url: string}>
     */
    public function getDrivePhotosAttribute(): array
    {
        $driveId = $this->drive_id;

        if (blank($driveId)) {
            return [];
        }

        if (! $this->drive_is_folder) {
            $type = self::driveMediaType($this->title) ?? 'image';

            return [self::makeDrivePhoto($driveId, $this->title, $type)];
        }

        $cacheKey = 'activity-drive-photos:v3:'.$driveId;
        $cached = Cache::get($cacheKey);

        if (is_array($cached)) {
            return $cached;
        }

        $visited = [];
        $seenFiles = [];
        $photos = self::collectDriveFolderPhotos($driveId, $visited, $seenFiles, 0);

        if ($photos === []) {
            Log::warning('Halaman folder Google Drive tidak berisi konten yang dapat dibaca.', [
                'drive_id' => $driveId,
            ]);
        }

        // Album dibaca ulang secara berkala supaya penambahan dan penghapusan
        // file di Google Drive ikut terlihat tanpa mengubah data di website.
        Cache::put($cacheKey, $photos, $photos === [] ? now()->addSeconds(15) : now()->addSeconds(30));

        return $photos;
    }

    private const DRIVE_MAX_FOLDER_DEPTH = 10;

    /**
     * Isi satu folder beserta seluruh subfolder di dalamnya, diratakan
     * menjadi satu daftar sesuai urutan tampil di Google Drive.
     *
     * @param  array<string, bool>  $visited  Folder yang sudah dikunjungi, pelindung siklus antar-folder.
     * @param  array<string, bool>  $seenFiles  Berkas yang sudah masuk, pelindung duplikat.
     * @return array<int, array{id: string, title: string, type: string, thumbnail: string, full: string, url: string}>
     */
    private static function collectDriveFolderPhotos(string $folderId, array &$visited, array &$seenFiles, int $depth): array
    {
        if (isset($visited[$folderId]) || $depth > self::DRIVE_MAX_FOLDER_DEPTH) {
            return [];
        }

        $visited[$folderId] = true;

        $html = self::fetchDriveFolderHtml($folderId);

        if ($html === null) {
            return [];
        }

        $photos = [];

        foreach (self::parseDriveFolderEntries($html) as $entry) {
            if ($entry['kind'] === 'folder') {
                $photos = array_merge(
                    $photos,
                    self::collectDriveFolderPhotos($entry['id'], $visited, $seenFiles, $depth + 1),
                );

                continue;
            }

            if (isset($seenFiles[$entry['id']])) {
                continue;
            }

            $seenFiles[$entry['id']] = true;
            $photos[] = self::makeDrivePhoto($entry['id'], $entry['title'], $entry['type']);
        }

        return $photos;
    }

    private static function fetchDriveFolderHtml(string $folderId): ?string
    {
        try {
            $response = Http::accept('text/html')
                ->withUserAgent('DPM UII Documentation Gallery')
                ->timeout(10)
                ->retry(2, 250)
                ->get('https://drive.google.com/embeddedfolderview', ['id' => $folderId]);
        } catch (Throwable $exception) {
            Log::warning('Gagal mengambil media album Google Drive.', [
                'drive_id' => $folderId,
                'error' => $exception->getMessage(),
            ]);

            return null;
        }

        if (! $response->successful()) {
            Log::warning('Google Drive mengembalikan status tidak sukses.', [
                'drive_id' => $folderId,
                'status' => $response->status(),
            ]);

            return null;
        }

        return $response->body();
    }

    private const DRIVE_IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp', 'heic', 'heif', 'avif'];

    private const DRIVE_VIDEO_EXTENSIONS = ['mp4', 'mov', 'webm', 'm4v', 'avi', 'mkv', '3gp', 'ogv'];

    /**
     * Entri folder Google Drive: berkas (foto, video, atau berkas lain) dan
     * subfolder yang tautannya dibuka rekursif oleh collectDriveFolderPhotos.
     *
     * @return array<int, array{kind: string, id: string, title: string, type: string}>
     */
    private static function parseDriveFolderEntries(string $html): array
    {
        if (trim($html) === '') {
            return [];
        }

        $previous = libxml_use_internal_errors(true);
        $document = new DOMDocument;
        $loaded = $document->loadHTML('<?xml encoding="utf-8" ?>'.$html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (! $loaded) {
            return [];
        }

        $xpath = new DOMXPath($document);
        $flipEntries = $xpath->query('//div[contains(concat(" ", normalize-space(@class), " "), " flip-entry ")]');

        if ($flipEntries === false) {
            return [];
        }

        $entries = [];

        foreach ($flipEntries as $entry) {
            $link = $xpath->query('.//a[@href]', $entry)->item(0);

            if (! $link instanceof DOMElement) {
                continue;
            }

            $href = $link->getAttribute('href');

            $titleNode = $xpath->query('.//*[contains(concat(" ", normalize-space(@class), " "), " flip-entry-title ")]', $entry)->item(0);
            $title = $titleNode instanceof DOMElement
                ? trim(preg_replace('/\s+/u', ' ', $titleNode->textContent))
                : '';

            if (preg_match('~/file/d/([A-Za-z0-9_-]+)~', $href, $matches) === 1) {
                $imageNode = $xpath->query('.//img', $entry)->item(0);
                $alt = $imageNode instanceof DOMElement ? strtolower($imageNode->getAttribute('alt')) : '';

                $entries[] = [
                    'kind' => 'file',
                    'id' => $matches[1],
                    'title' => $title,
                    'type' => self::driveMediaType($title, $alt) ?? 'file',
                ];

                continue;
            }

            if (preg_match('~/folders/([A-Za-z0-9_-]+)~', $href, $matches) === 1) {
                $entries[] = [
                    'kind' => 'folder',
                    'id' => $matches[1],
                    'title' => $title,
                    'type' => 'folder',
                ];
            }
        }

        return $entries;
    }

    private static function driveMediaType(string $title, string $alt = ''): ?string
    {
        $extension = strtolower(pathinfo(trim($title), PATHINFO_EXTENSION));

        if (in_array($extension, self::DRIVE_IMAGE_EXTENSIONS, true)) {
            return 'image';
        }

        if (in_array($extension, self::DRIVE_VIDEO_EXTENSIONS, true)) {
            return 'video';
        }

        $alt = strtolower($alt);

        if (str_contains($alt, 'video')) {
            return 'video';
        }

        if (str_contains($alt, 'image')) {
            return 'image';
        }

        return null;
    }

    /**
     * @return array{id: string, title: string, type: string, thumbnail: string, full: string, url: string}
     */
    private static function makeDrivePhoto(string $fileId, string $title, string $type = 'image'): array
    {
        return [
            'id' => $fileId,
            'title' => $title !== '' ? $title : match ($type) {
                'video' => 'Video kegiatan',
                'file' => 'Berkas kegiatan',
                default => 'Foto kegiatan',
            },
            'type' => match ($type) {
                'video' => 'video',
                'file' => 'file',
                default => 'image',
            },
            'thumbnail' => 'https://drive.google.com/thumbnail?id='.$fileId.'&sz=w1200',
            'full' => 'https://drive.google.com/thumbnail?id='.$fileId.'&sz=w2400',
            'url' => 'https://drive.google.com/file/d/'.$fileId.'/view',
        ];
    }

    public static function extractDriveId(?string $url): ?string
    {
        if (blank($url)) {
            return null;
        }

        $patterns = [
            '~drive\.google\.com/drive/(?:u/\d+/)?folders/([A-Za-z0-9_-]{10,})~i',
            '~drive\.google\.com/file/d/([A-Za-z0-9_-]{10,})~i',
            '~drive\.google\.com/(?:open|uc)\?(?:[^#]*&)?id=([A-Za-z0-9_-]{10,})~i',
            '~docs\.google\.com/[^/?#]+/d/([A-Za-z0-9_-]{10,})~i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches) === 1) {
                return $matches[1];
            }
        }

        return null;
    }
}

<?php

namespace App\Services\Games;

use Illuminate\Support\Str;
use ZipArchive;

/**
 * Đọc file thông tin game `wg-game.json` nằm ở gốc ZIP (cạnh index.html) để tự điền form "Thêm game".
 * Mô tả định dạng: docs/MANIFEST.md.
 *
 * Mọi giá trị được chuẩn hóa + cắt độ dài; thứ không hợp lệ bị bỏ qua và báo trong `warnings`
 * (admin vẫn xem lại toàn bộ trên form trước khi tạo game).
 */
class GameManifestReader
{
    public const FILE = 'wg-game.json';

    private const MAX_JSON_BYTES = 64 * 1024;

    private const MAX_IMAGE_BYTES = 4 * 1024 * 1024;

    private const IMAGE_EXT = ['png', 'jpg', 'jpeg', 'webp'];

    /** Video xem trước khi rê chuột: MP4/WebM, tối đa 3 MB */
    public const VIDEO_EXT = ['mp4', 'webm'];

    public const MAX_VIDEO_BYTES = 3 * 1024 * 1024;

    public function __construct(private readonly ZipInspector $inspector) {}

    /**
     * Chỉ truyền tên ZIP khi tạo game để gợi ý thông tin nếu thiếu manifest.
     * Ảnh bìa/ảnh chụp trong ZIP được chép ra $imageDir.
     *
     * @return array{manifest: array<string,mixed>, warnings: list<string>, thumbnail: ?string, screenshots: list<string>, preview_video: ?string}|null
     *
     * @throws InvalidGamePackageException ZIP không hợp lệ hoặc JSON hỏng
     */
    public function read(string $zipPath, ?string $imageDir = null, ?string $fallbackName = null): ?array
    {
        $inspection = $this->inspector->inspect($zipPath);
        $index = array_search(self::FILE, $inspection->files, true);
        if ($index === false && $fallbackName === null) {
            return null;
        }

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::RDONLY) !== true) {
            throw new InvalidGamePackageException('Không mở được file ZIP.');
        }

        try {
            if ($index === false) {
                $json = $this->inferMetadata($zip, $inspection, $fallbackName);
            } else {
                if (($zip->statIndex($index)['size'] ?? 0) > self::MAX_JSON_BYTES) {
                    throw new InvalidGamePackageException(self::FILE.' quá lớn (tối đa 64 KB).');
                }
                $json = json_decode((string) $zip->getFromIndex($index), true);
                if (! is_array($json)) {
                    throw new InvalidGamePackageException(self::FILE.' không phải JSON hợp lệ: '.json_last_error_msg());
                }
            }

            $warnings = [];
            $manifest = $this->normalize($json, $warnings);

            $thumbnail = null;
            $screenshots = [];
            $preview_video = null;
            if ($imageDir) {
                $preview_video = $this->extractFile($zip, $inspection, $manifest['preview_video'], $imageDir, 'preview', self::VIDEO_EXT, self::MAX_VIDEO_BYTES, 'video', $warnings);
                $thumbnail = $this->extractImage($zip, $inspection, $manifest['thumbnail'], $imageDir, 'thumbnail', $warnings);
                foreach ($manifest['screenshots'] as $i => $path) {
                    if ($file = $this->extractImage($zip, $inspection, $path, $imageDir, "screenshot-{$i}", $warnings)) {
                        $screenshots[] = $file;
                    }
                }
            }
        } finally {
            $zip->close();
        }

        return compact('manifest', 'warnings', 'thumbnail', 'screenshots', 'preview_video');
    }

    /** Chỉ đọc phần đầu HTML và ảnh nằm trong ZIP đã kiểm tra. */
    private function inferMetadata(ZipArchive $zip, ZipInspection $inspection, string $filename): array
    {
        $files = array_flip($inspection->files);
        $html = $zip->getFromIndex($files[$inspection->entryFile], 64 * 1024);
        $doc = new \DOMDocument;
        $doc->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $title = Str::squish($doc->getElementsByTagName('title')->item(0)?->textContent ?? '');
        $name = $title ?: Str::headline(pathinfo($filename, PATHINFO_FILENAME));

        $xpath = new \DOMXPath($doc);
        $images = [$xpath->evaluate('string(//meta[@property="og:image"]/@content)')];
        foreach (['cover', 'thumbnail', 'thumb'] as $base) {
            foreach (self::IMAGE_EXT as $ext) {
                $images[] = "{$base}.{$ext}";
            }
        }
        $images[] = $xpath->evaluate('string(//link[contains(@rel,"icon")]/@href)');
        $images[] = 'index.png';
        $images[] = 'icon.png';
        foreach ($images as $image) {
            $path = Str::chopStart(preg_split('/[?#]/', $image, 2)[0], ['./', '/']);
            if (! isset($files[$path]) || ! in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), self::IMAGE_EXT, true)) {
                continue;
            }
            $index = $files[$path];
            if ($zip->statIndex($index)['size'] > self::MAX_IMAGE_BYTES) {
                continue;
            }
            $size = @getimagesizefromstring((string) $zip->getFromIndex($index, 64 * 1024));
            if ($size && $size[0] * $size[1] <= 16000000 && in_array($size[2], [IMAGETYPE_PNG, IMAGETYPE_JPEG, IMAGETYPE_WEBP], true)) {
                return ['name' => $name, 'thumbnail' => $path];
            }
        }

        return ['name' => $name];
    }

    /** @param list<string> $warnings */
    public function normalize(array $j, array &$warnings = []): array
    {
        $str = fn ($v, int $max) => is_scalar($v) && trim((string) $v) !== '' ? Str::limit(trim((string) $v), $max, '') : null;
        // Chuỗi đa ngôn ngữ: "text" hoặc {"vi": "...", "en": "..."}; mảng dòng => nối bằng xuống dòng
        $tr = function ($v, int $max) use ($str) {
            $one = fn ($x) => $str(is_array($x) && array_is_list($x) ? implode("\n", array_filter($x, 'is_scalar')) : $x, $max);
            if (! is_array($v) || array_is_list($v)) {
                return ['vi' => $one($v), 'en' => null];
            }

            return ['vi' => $one($v['vi'] ?? null), 'en' => $one($v['en'] ?? null)];
        };
        $int = fn ($v, int $min, int $max) => is_numeric($v) ? max($min, min($max, (int) $v)) : null;

        $name = $tr($j['name'] ?? null, 120);
        if (! $name['vi']) {
            $warnings[] = 'Thiếu "name" (tên game).';
        }

        $slug = Str::slug((string) ($j['slug'] ?? $name['vi'] ?? ''));

        // Tỉ lệ khung: "16:9" | [16, 9] | {"w":16,"h":9}
        $aspect = $j['aspect'] ?? '16:9';
        [$aw, $ah] = match (true) {
            is_string($aspect) && preg_match('/^(\d+)\s*[:x\/]\s*(\d+)$/', $aspect, $m) === 1 => [(int) $m[1], (int) $m[2]],
            is_array($aspect) && array_is_list($aspect) && count($aspect) === 2 => [(int) $aspect[0], (int) $aspect[1]],
            is_array($aspect) => [(int) ($aspect['w'] ?? 16), (int) ($aspect['h'] ?? 9)],
            default => [16, 9],
        };

        $orientation = in_array($j['orientation'] ?? null, ['landscape', 'portrait', 'any'], true)
            ? $j['orientation']
            : ($ah > $aw ? 'portrait' : 'landscape');

        $lb = is_array($j['leaderboard'] ?? null) ? $j['leaderboard'] : [];

        $categories = array_values(array_unique(array_filter(array_map(
            fn ($c) => is_string($c) ? Str::slug($c) : null,
            (array) ($j['categories'] ?? [])
        ))));

        // Tag: "zombie" hoặc {"slug": "zombie", "name": {"vi": "Zombie", "en": "Zombie"}}
        $tags = [];
        foreach ((array) ($j['tags'] ?? []) as $t) {
            $tSlug = Str::slug(is_array($t) ? (string) ($t['slug'] ?? '') : (string) $t);
            if ($tSlug === '') {
                continue;
            }
            $tName = is_array($t) && isset($t['name']) ? $tr($t['name'], 60) : ['vi' => null, 'en' => null];
            $default = Str::headline(str_replace('-', ' ', $tSlug));
            $tags[$tSlug] = ['slug' => $tSlug, 'vi' => $tName['vi'] ?? $default, 'en' => $tName['en'] ?? $tName['vi'] ?? $default];
        }

        return [
            'slug' => $slug,
            'version' => $str($j['version'] ?? null, 50),
            'changelog' => $str($j['changelog'] ?? null, 2000),
            'name' => $name,
            'description' => $tr($j['description'] ?? null, 5000),
            'instructions' => $tr($j['instructions'] ?? $j['controls'] ?? null, 5000),
            // Bỏ hậu tố thương hiệu: layout đã tự thêm " · tên site"
            'meta_title' => array_map(fn ($t) => $t === null ? null : (trim(preg_replace('/\s*[|\-–·]\s*GameHot\s*$/iu', '', $t)) ?: null), $tr($j['meta_title'] ?? null, 70)),
            'meta_description' => $tr($j['meta_description'] ?? $j['short_description'] ?? null, 170),
            'categories' => $categories,
            'primary_category' => is_string($j['primary_category'] ?? null) ? Str::slug($j['primary_category']) : ($categories[0] ?? null),
            'tags' => array_values($tags),
            'orientation' => $orientation,
            'aspect_width' => max(1, min(32, $aw)),
            'aspect_height' => max(1, min(32, $ah)),
            'mobile' => (bool) ($j['mobile'] ?? true),
            'video_url' => filter_var($j['video_url'] ?? null, FILTER_VALIDATE_URL) ?: null,
            'leaderboard' => [
                'enabled' => (bool) ($lb['enabled'] ?? false),
                'sort' => in_array($lb['sort'] ?? null, ['asc', 'desc'], true) ? $lb['sort'] : 'desc',
                'format' => in_array($lb['format'] ?? null, ['number', 'time_ms'], true) ? $lb['format'] : 'number',
                'max' => $int($lb['max'] ?? null, 1, PHP_INT_MAX),
                'max_per_second' => $int($lb['max_per_second'] ?? null, 1, PHP_INT_MAX),
                'min_seconds' => $int($lb['min_seconds'] ?? null, 0, 3600) ?? 5,
            ],
            'thumbnail' => $str($j['thumbnail'] ?? null, 255),
            'screenshots' => array_slice(array_values(array_filter((array) ($j['screenshots'] ?? []), 'is_string')), 0, 10),
            'preview_video' => $str($j['preview_video'] ?? null, 255),
            // Khóa có trong file gốc (kể cả "leaderboard.sort"...): phân biệt "không khai báo" với giá trị mặc định ở trên
            'present' => array_merge(array_keys($j), array_map(fn ($k) => "leaderboard.{$k}", array_keys($lb))),
        ];
    }

    /** Chép 1 ảnh trong ZIP ra thư mục tạm (đã kiểm tra đuôi + dung lượng). Trả về đường dẫn file. */
    private function extractImage(ZipArchive $zip, ZipInspection $inspection, ?string $path, string $dir, string $name, array &$warnings): ?string
    {
        return $this->extractFile($zip, $inspection, $path, $dir, $name, self::IMAGE_EXT, self::MAX_IMAGE_BYTES, 'ảnh', $warnings);
    }

    /**
     * Chép 1 file trong ZIP ra thư mục tạm (đã kiểm tra đuôi + dung lượng). Trả về đường dẫn file.
     *
     * @param  list<string>  $exts
     * @param  list<string>  $warnings
     */
    private function extractFile(ZipArchive $zip, ZipInspection $inspection, ?string $path, string $dir, string $name, array $exts, int $maxBytes, string $kind, array &$warnings): ?string
    {
        if (! $path) {
            return null;
        }
        $path = ltrim(str_replace('\\', '/', $path), './');
        $index = array_search($path, $inspection->files, true);
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if ($index === false || ! in_array($ext, $exts, true)) {
            $warnings[] = "Không tìm thấy {$kind} \"{$path}\" trong ZIP (chỉ nhận ".implode('/', $exts).').';

            return null;
        }
        if (($zip->statIndex($index)['size'] ?? 0) > $maxBytes) {
            $warnings[] = Str::ucfirst($kind)." \"{$path}\" lớn hơn ".intdiv($maxBytes, 1048576).' MB, đã bỏ qua.';

            return null;
        }
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $target = rtrim($dir, '/\\').DIRECTORY_SEPARATOR."{$name}.{$ext}";
        file_put_contents($target, $zip->getFromIndex($index));

        return $target;
    }
}

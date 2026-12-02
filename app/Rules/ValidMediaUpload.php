<?php

namespace App\Rules;

use finfo;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class ValidMediaUpload implements ValidationRule
{
    private const IMAGE_MAX_BYTES = 4 * 1024 * 1024;

    private const VIDEO_MAX_BYTES = 20 * 1024 * 1024;

    /** @var array<string, array{type: string, mime: string, extensions: array<int, string>}> */
    private const MIME_TYPES = [
        'image/jpeg' => ['type' => 'image', 'mime' => 'image/jpeg', 'extensions' => ['jpg', 'jpeg']],
        'image/png' => ['type' => 'image', 'mime' => 'image/png', 'extensions' => ['png']],
        'image/webp' => ['type' => 'image', 'mime' => 'image/webp', 'extensions' => ['webp']],
        'video/mp4' => ['type' => 'video', 'mime' => 'video/mp4', 'extensions' => ['mp4']],
        'application/mp4' => ['type' => 'video', 'mime' => 'video/mp4', 'extensions' => ['mp4']],
        'video/webm' => ['type' => 'video', 'mime' => 'video/webm', 'extensions' => ['webm']],
        'video/ogg' => ['type' => 'video', 'mime' => 'video/ogg', 'extensions' => ['ogg']],
        'application/ogg' => ['type' => 'video', 'mime' => 'video/ogg', 'extensions' => ['ogg']],
        'audio/ogg' => ['type' => 'video', 'mime' => 'video/ogg', 'extensions' => ['ogg']],
    ];

    public function __construct(private readonly ?string $expectedType = null)
    {
    }

    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        $details = $value instanceof UploadedFile && $value->isValid() ? self::inspect($value) : null;

        if ($details === null || ($this->expectedType !== null && $details['type'] !== $this->expectedType)) {
            $fail('فایل باید رسانهٔ معتبر و مجاز با پسوند سازگار باشد و از سقف حجم همان نوع بیشتر نباشد.');
        }
    }

    /**
     * Inspect the bytes on disk; client MIME and the original extension are only
     * used to reject mismatches after the actual media type has been identified.
     *
     * @return array{type: string, mime: string, extension: string}|null
     */
    public static function inspect(UploadedFile $file): ?array
    {
        $path = $file->getRealPath();
        $size = $file->getSize();

        if (! $path || ! is_file($path) || $size === false || $size <= 0) {
            return null;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($path);
        $definition = is_string($mime) ? (self::MIME_TYPES[$mime] ?? null) : null;

        if ($definition === null) {
            return null;
        }

        $extension = strtolower($file->getClientOriginalExtension());

        if (! in_array($extension, $definition['extensions'], true)) {
            return null;
        }

        $maxBytes = $definition['type'] === 'image' ? self::IMAGE_MAX_BYTES : self::VIDEO_MAX_BYTES;

        if ($size > $maxBytes) {
            return null;
        }

        $contents = file_get_contents($path);

        if (! is_string($contents) || ! self::hasValidContent($contents, $definition['mime'])) {
            return null;
        }

        return [
            'type' => $definition['type'],
            'mime' => $definition['mime'],
            'extension' => $extension === 'jpeg' ? 'jpg' : $extension,
        ];
    }

    private static function hasValidContent(string $contents, string $mime): bool
    {
        if (str_starts_with($mime, 'image/')) {
            return self::isValidImage($contents, $mime);
        }

        return match ($mime) {
            'video/mp4' => self::isValidMp4($contents),
            'video/webm' => self::isValidWebm($contents),
            'video/ogg' => self::isValidOggVideo($contents),
            default => false,
        };
    }

    private static function isValidImage(string $contents, string $expectedMime): bool
    {
        $image = @getimagesizefromstring($contents);

        if ($image === false || ($image['mime'] ?? null) !== $expectedMime) {
            return false;
        }

        $decoded = @imagecreatefromstring($contents);

        if ($decoded === false) {
            return false;
        }

        imagedestroy($decoded);

        return true;
    }

    private static function isValidMp4(string $contents): bool
    {
        return str_contains(substr($contents, 0, 4096), 'ftyp')
            && str_contains($contents, 'moov')
            && str_contains($contents, 'hdlr')
            && str_contains($contents, 'vide');
    }

    private static function isValidWebm(string $contents): bool
    {
        return str_starts_with($contents, "\x1A\x45\xDF\xA3")
            && str_contains(substr($contents, 0, 256), 'webm')
            && (str_contains($contents, 'V_VP8')
                || str_contains($contents, 'V_VP9')
                || str_contains($contents, 'V_AV1'))
            && str_contains($contents, "\x83\x81\x01");
    }

    private static function isValidOggVideo(string $contents): bool
    {
        return str_starts_with($contents, 'OggS')
            && str_contains($contents, "\x80theora");
    }
}

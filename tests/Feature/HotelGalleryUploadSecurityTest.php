<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\GalleryCategory;
use App\Models\GalleryMedia;
use App\Models\Hotel;
use App\Models\User;
use App\Rules\ValidMediaUpload;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class HotelGalleryUploadSecurityTest extends TestCase
{
    /** @var array<int, string> */
    private array $temporaryFiles = [];

    private ?Hotel $testHotel = null;

    private string $storageRoot;

    protected function setUp(): void
    {
        parent::setUp();

        $this->assertSame('sqlite', config('database.default'), 'Tests must use isolated SQLite.');
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));

        DB::purge('sqlite');
        DB::setDefaultConnection('sqlite');
        $this->createTestSchema();

        $this->storageRoot = sys_get_temp_dir().DIRECTORY_SEPARATOR.'hotel-media-test-'.Str::uuid();
        File::ensureDirectoryExists($this->storageRoot);
        config(['filesystems.disks.public.root' => $this->storageRoot]);
        Storage::forgetDisk('public');
    }

    protected function tearDown(): void
    {
        foreach ($this->temporaryFiles as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }

        File::deleteDirectory($this->storageRoot);

        parent::tearDown();
    }

    public function test_a_valid_small_png_is_accepted_and_stored_with_a_generated_filename(): void
    {
        $file = $this->imageUpload('png', 'valid.png');

        $this->assertMediaValid($file);
        $response = $this->admin()->withHeader('Accept', 'application/json')->post($this->uploadUrl(), $this->uploadData($file));

        $response->assertCreated()->assertJsonPath('data.mime_type', 'image/png');
        $storedMedia = GalleryMedia::query()->findOrFail($response->json('data.id'));
        $this->assertDatabaseHas('media', [
            'collection_name' => 'hotel-images',
            'file_name' => $storedMedia->file_name,
        ]);
        $this->assertMatchesRegularExpression('/^[0-9a-f-]{36}\.png$/', $storedMedia->file_name);
        $this->assertNotEmpty(Storage::disk('public')->allFiles());
    }

    public function test_a_valid_jpeg_larger_than_four_megabytes_is_rejected(): void
    {
        $file = $this->paddedJpegUpload(4 * 1024 * 1024 + 1, 'large.jpg');

        $this->assertMediaInvalid($file);
        $this->assertRejectedUploadIsNotStored($file);
    }

    public function test_a_large_image_cannot_use_an_mp4_extension_to_get_the_video_limit(): void
    {
        $file = $this->paddedJpegUpload(4 * 1024 * 1024 + 1, 'large.mp4');

        $this->assertMediaInvalid($file);
        $this->assertRejectedUploadIsNotStored($file);
    }

    public function test_a_valid_image_is_classified_from_its_bytes_when_the_client_mime_is_forged(): void
    {
        $file = $this->imageUpload('png', 'valid.png', 'video/mp4');

        $this->assertMediaValid($file);
        $this->admin()->withHeader('Accept', 'application/json')->post($this->uploadUrl(), $this->uploadData($file))
            ->assertCreated()
            ->assertJsonPath('data.mime_type', 'image/png');
    }

    public function test_a_real_video_smaller_than_twenty_megabytes_is_accepted(): void
    {
        $file = $this->videoUpload('webm', 'small.webm', 1);

        $this->assertMediaValid($file);
        $this->admin()->withHeader('Accept', 'application/json')->post($this->uploadUrl(), $this->uploadData($file))
            ->assertCreated()
            ->assertJsonPath('data.mime_type', 'video/webm');
    }

    public function test_a_video_larger_than_twenty_megabytes_is_rejected(): void
    {
        $file = $this->videoUpload('mp4', 'large.mp4', 24);

        $this->assertGreaterThan(20 * 1024 * 1024, $file->getSize());
        $this->assertMediaInvalid($file);
        $this->assertRejectedUploadIsNotStored($file);
    }

    public function test_an_executable_disguised_as_an_image_is_rejected(): void
    {
        $file = $this->executableUpload('payload.jpg');

        $this->assertMediaInvalid($file);
        $this->assertRejectedUploadIsNotStored($file);
    }

    public function test_an_executable_disguised_as_a_video_is_rejected(): void
    {
        $file = $this->executableUpload('payload.mp4');

        $this->assertMediaInvalid($file);
        $this->assertRejectedUploadIsNotStored($file);
    }

    public function test_a_truncated_image_is_rejected(): void
    {
        $file = $this->uploadFromBytes("\xFF\xD8\xFF\xE0\x00\x10broken", 'broken.jpg', 'image/jpeg');

        $this->assertMediaInvalid($file);
        $this->assertRejectedUploadIsNotStored($file);
    }

    public function test_an_empty_file_is_rejected(): void
    {
        $file = $this->uploadFromBytes('', 'empty.png', 'image/png');

        $this->assertMediaInvalid($file);
        $this->assertRejectedUploadIsNotStored($file);
    }

    public function test_an_unapproved_gif_is_rejected_even_when_it_is_a_valid_image(): void
    {
        $file = $this->imageUpload('gif', 'unsupported.gif');

        $this->assertMediaInvalid($file);
        $this->assertRejectedUploadIsNotStored($file);
    }

    public function test_an_ogg_audio_file_is_not_accepted_as_video(): void
    {
        $file = $this->videoUpload('ogg-audio', 'audio.ogg', 1);

        $this->assertMediaInvalid($file);
        $this->assertRejectedUploadIsNotStored($file);
    }

    public function test_an_unauthenticated_request_is_rejected(): void
    {
        $file = $this->imageUpload('png', 'valid.png');

        $this->withHeader('Accept', 'application/json')->post($this->uploadUrl(), $this->uploadData($file))->assertUnauthorized();
        $this->assertDatabaseCount('media', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_a_user_without_the_admin_role_is_forbidden(): void
    {
        $user = User::query()->create([
            'name' => 'Test User',
            'email' => 'user@example.test',
            'password' => 'test-password',
        ]);
        $file = $this->imageUpload('png', 'valid.png');

        $this->actingAs($user, 'sanctum')
            ->withHeader('Accept', 'application/json')
            ->post($this->uploadUrl(), $this->uploadData($file))
            ->assertForbidden();
        $this->assertDatabaseCount('media', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_an_unknown_hotel_cannot_receive_an_upload(): void
    {
        $file = $this->imageUpload('png', 'valid.png');

        $this->admin()->withHeader('Accept', 'application/json')->post('/api/v1/admin/hotels/999999/gallery/media', $this->uploadData($file))
            ->assertNotFound();
        $this->assertDatabaseCount('media', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_a_file_rejected_by_validation_is_not_written_to_storage(): void
    {
        $file = $this->executableUpload('payload.png');

        $this->admin()->withHeader('Accept', 'application/json')->post($this->uploadUrl(), $this->uploadData($file))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('file');
        $this->assertDatabaseCount('media', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_the_exact_four_megabyte_image_limit_is_accepted(): void
    {
        $file = $this->paddedJpegUpload(4 * 1024 * 1024, 'boundary.jpg');

        $this->assertSame(4 * 1024 * 1024, $file->getSize());
        $this->assertMediaValid($file);
    }

    public function test_supported_image_formats_remain_accepted(): void
    {
        foreach (['jpg', 'png', 'webp'] as $extension) {
            $file = $this->imageUpload($extension, 'valid.'.$extension);
            $this->assertMediaValid($file, $extension);
        }

        $jpeg = $this->imageUpload('jpg', 'valid.jpeg');
        $this->assertMediaValid($jpeg, 'jpg');
    }

    private function assertMediaValid(UploadedFile $file, ?string $extension = null): void
    {
        $this->assertNotNull(ValidMediaUpload::inspect($file));
        $validator = Validator::make(['file' => $file], ['file' => ['required', 'file', new ValidMediaUpload]]);
        $this->assertTrue($validator->passes(), json_encode($validator->errors()->all()));

        if ($extension !== null) {
            $this->assertSame($extension, ValidMediaUpload::inspect($file)['extension']);
        }
    }

    private function assertMediaInvalid(UploadedFile $file): void
    {
        $this->assertNull(ValidMediaUpload::inspect($file));
        $validator = Validator::make(['file' => $file], ['file' => ['required', 'file', new ValidMediaUpload]]);
        $this->assertFalse($validator->passes());
        $this->assertArrayHasKey('file', $validator->errors()->messages());
    }

    private function assertRejectedUploadIsNotStored(UploadedFile $file): void
    {
        $this->admin()->withHeader('Accept', 'application/json')->post($this->uploadUrl(), $this->uploadData($file))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('file');
        $this->assertDatabaseCount('media', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    private function admin(): static
    {
        $admin = User::query()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.test',
            'password' => 'test-password',
        ]);
        $admin->assignRole(Role::findOrCreate('admin', 'web'));

        return $this->actingAs($admin, 'sanctum');
    }

    private function uploadUrl(): string
    {
        return '/api/v1/admin/hotels/'.$this->hotel()->getKey().'/gallery/media';
    }

    private function hotel(): Hotel
    {
        if ($this->testHotel instanceof Hotel) {
            return $this->testHotel;
        }

        $city = City::query()->create(['name' => 'Test City', 'slug' => 'test-city']);
        $this->testHotel = Hotel::query()->create([
            'city_id' => $city->getKey(),
            'name' => 'Test Hotel',
            'slug' => 'test-hotel',
            'is_active' => true,
            'is_published' => true,
        ]);

        return $this->testHotel;
    }

    /** @return array{file: UploadedFile, gallery_category_id: int} */
    private function uploadData(UploadedFile $file): array
    {
        $category = GalleryCategory::query()->firstOrCreate(
            ['slug' => 'test-gallery'],
            ['name' => 'Test Gallery']
        );

        return ['file' => $file, 'gallery_category_id' => $category->getKey()];
    }

    private function imageUpload(string $format, string $name, string $clientMime = 'image/png'): UploadedFile
    {
        $path = $this->temporaryPath();
        $image = imagecreatetruecolor(16, 16);
        $color = imagecolorallocate($image, 40, 100, 180);
        imagefill($image, 0, 0, $color);

        match ($format) {
            'gif' => imagegif($image, $path),
            'jpg' => imagejpeg($image, $path),
            'webp' => imagewebp($image, $path),
            default => imagepng($image, $path),
        };

        imagedestroy($image);

        return new UploadedFile($path, $name, $clientMime, null, true);
    }

    private function paddedJpegUpload(int $targetBytes, string $name): UploadedFile
    {
        $baseUpload = $this->imageUpload('jpg', 'base.jpg', 'image/jpeg');
        $base = file_get_contents($baseUpload->getRealPath());
        $paddingBytes = $targetBytes - strlen($base);
        $segmentCount = (int) ceil($paddingBytes / 65537);
        $payloadBytes = $paddingBytes - ($segmentCount * 4);
        $comments = '';

        for ($index = 0; $index < $segmentCount; $index++) {
            $remainingSegments = $segmentCount - $index;
            $payloadLength = min(65533, $payloadBytes - ($remainingSegments - 1));
            $comments .= "\xFF\xFE".pack('n', $payloadLength + 2).str_repeat('A', $payloadLength);
            $payloadBytes -= $payloadLength;
        }

        $path = $this->temporaryPath();
        file_put_contents($path, substr($base, 0, 2).$comments.substr($base, 2));
        $this->assertSame($targetBytes, filesize($path));

        return new UploadedFile($path, $name, 'image/jpeg', null, true);
    }

    private function executableUpload(string $name): UploadedFile
    {
        $path = $this->temporaryPath();
        copy(PHP_BINARY, $path);

        return new UploadedFile($path, $name, 'image/jpeg', null, true);
    }

    private function uploadFromBytes(string $contents, string $name, string $clientMime): UploadedFile
    {
        $path = $this->temporaryPath();
        file_put_contents($path, $contents);

        return new UploadedFile($path, $name, $clientMime, null, true);
    }

    private function videoUpload(string $format, string $name, int $seconds): UploadedFile
    {
        if ($format === 'ogg-audio') {
            $fixture = getenv('MEDIA_TEST_OGG_AUDIO_FIXTURE');

            if (! is_string($fixture) || ! is_file($fixture)) {
                $this->markTestSkipped('Set MEDIA_TEST_OGG_AUDIO_FIXTURE to a real Ogg audio sample to run this check.');
            }

            return new UploadedFile($fixture, $name, 'audio/ogg', null, true);
        }

        $ffmpeg = trim((string) shell_exec('where.exe ffmpeg 2>NUL'));

        if ($ffmpeg === '') {
            $this->markTestSkipped('ffmpeg is unavailable; real video fixtures cannot be generated in this environment.');
        }

        $path = $this->temporaryPath();
        $formatOptions = match ($format) {
            'webm' => ['-c:v', 'libvpx', '-deadline', 'realtime', '-b:v', '300k', '-f', 'webm'],
            'mp4' => ['-c:v', 'mpeg4', '-q:v', '1', '-f', 'mp4'],
            default => ['-c:v', 'libtheora', '-q:v', '3', '-f', 'ogg'],
        };
        $process = new Process(array_merge([
            $ffmpeg,
            '-hide_banner',
            '-loglevel',
            'error',
            '-f',
            'lavfi',
            '-i',
            'testsrc2=size=160x120:rate=15:duration='.$seconds,
            '-an',
        ], $formatOptions, ['-y', $path]));
        $process->run();

        if (! $process->isSuccessful() || ! is_file($path)) {
            $this->markTestSkipped('The installed ffmpeg build cannot generate a real '.$format.' video.');
        }

        if ($format === 'mp4' && filesize($path) <= 20 * 1024 * 1024) {
            $this->markTestSkipped('The installed ffmpeg could not generate a video exceeding 20 MiB.');
        }

        return new UploadedFile($path, $name, 'application/octet-stream', null, true);
    }

    private function temporaryPath(): string
    {
        $path = tempnam(sys_get_temp_dir(), 'hotel-media-'.Str::random(6));
        $this->temporaryFiles[] = $path;

        return $path;
    }

    private function createTestSchema(): void
    {
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('cities', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('hotels', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('city_id');
            $table->string('name');
            $table->string('slug')->unique();
            $table->mediumText('description')->nullable();
            $table->boolean('is_hunt')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('gallery_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('media', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('gallery_category_id')->nullable();
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->uuid('uuid')->nullable()->unique();
            $table->string('collection_name');
            $table->string('name');
            $table->string('file_name');
            $table->string('mime_type')->nullable();
            $table->string('disk');
            $table->string('conversions_disk')->nullable();
            $table->unsignedBigInteger('size');
            $table->json('manipulations');
            $table->json('custom_properties');
            $table->json('generated_conversions');
            $table->json('responsive_images');
            $table->unsignedInteger('order_column')->nullable();
            $table->nullableTimestamps();
        });

        Schema::create('roles', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('guard_name');
            $table->timestamps();
            $table->unique(['name', 'guard_name']);
        });

        Schema::create('model_has_roles', function (Blueprint $table): void {
            $table->unsignedBigInteger('role_id');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->primary(['role_id', 'model_id', 'model_type']);
        });
    }
}

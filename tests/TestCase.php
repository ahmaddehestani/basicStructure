<?php

namespace Tests;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected string $testingStorageRoot;

    protected function setUp(): void
    {
        parent::setUp();

        $this->assertSame('testing', app()->environment());
        $this->assertSame('sqlite', config('database.default'), 'Tests must use isolated SQLite.');
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
        $this->assertEmpty(config('database.connections.sqlite.url'));

        DB::purge('sqlite');
        DB::setDefaultConnection('sqlite');
        Cache::setDefaultDriver('array');

        $this->testingStorageRoot = sys_get_temp_dir().DIRECTORY_SEPARATOR.'hotel-api-tests-'.Str::uuid();
        foreach (['local', 'public'] as $disk) {
            $root = $this->testingStorageRoot.DIRECTORY_SEPARATOR.$disk;
            File::ensureDirectoryExists($root);
            config(['filesystems.disks.'.$disk.'.root' => $root]);
            Storage::forgetDisk($disk);
        }

        Http::preventStrayRequests();
        Mail::fake();
        Notification::fake();
        Queue::fake();
    }

    protected function tearDown(): void
    {
        if (isset($this->testingStorageRoot)) {
            File::deleteDirectory($this->testingStorageRoot);
        }

        parent::tearDown();
    }
}

<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * Pengaman: RefreshDatabase mengosongkan database, jadi test berhenti di sini
     * (sebelum trait itu jalan) kalau koneksinya bukan SQLite in-memory,
     * misalnya karena config cache membuat phpunit.xml diabaikan.
     */
    public function createApplication()
    {
        $app = parent::createApplication();

        $connection = $app['config']->get('database.default');
        $config = $app['config']->get("database.connections.{$connection}");

        if (($config['driver'] ?? null) !== 'sqlite' || ($config['database'] ?? null) !== ':memory:') {
            throw new RuntimeException(
                "Test dihentikan: koneksi '{$connection}' bukan SQLite :memory:. Jalankan 'php artisan config:clear' dan cek phpunit.xml."
            );
        }

        return $app;
    }
}

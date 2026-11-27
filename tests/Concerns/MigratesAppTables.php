<?php

namespace Tests\Concerns;

use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * RefreshDatabase limited to the application's own migrations when testing
 * against the in-memory SQLite database configured in phpunit.xml.
 *
 * Voyager auto-registers its migrations, several of which alter columns in
 * ways SQLite does not support; the public pages never touch those tables.
 */
trait MigratesAppTables
{
    use RefreshDatabase;

    protected function migrateUsing()
    {
        return [
            '--path' => 'database/migrations',
            '--seed' => $this->shouldSeed(),
            '--seeder' => $this->seeder(),
        ];
    }
}

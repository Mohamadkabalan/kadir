<?php

namespace Tests\Feature;

use Tests\TestCase;

class MaintenanceRoutesTest extends TestCase
{
    /**
     * Artisan commands must not be triggerable by anonymous web requests.
     *
     * @dataProvider maintenanceUris
     */
    public function test_artisan_maintenance_routes_are_not_exposed(string $uri)
    {
        $this->get($uri)->assertNotFound();
    }

    public function maintenanceUris(): array
    {
        return [['/migrate'], ['/clear-cache'], ['/storage-link']];
    }
}

<?php

namespace Tests\Feature;

use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Excel;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PackageIntegrationTest extends TestCase
{
    public function test_required_packages_are_registered(): void
    {
        $providers = [
            'Spatie\\Permission\\PermissionServiceProvider',
            'Barryvdh\\DomPDF\\ServiceProvider',
            'Maatwebsite\\Excel\\ExcelServiceProvider',
        ];

        foreach ($providers as $provider) {
            $this->assertNotNull(app()->getProvider($provider), "{$provider} is not registered.");
        }

        $this->assertTrue(class_exists(Role::class));
        $this->assertTrue(class_exists(Excel::class));
    }

    public function test_dompdf_can_generate_a_pdf(): void
    {
        $pdf = Pdf::loadHTML('<h1>Equb Manager</h1>')->output();

        $this->assertStringStartsWith('%PDF', $pdf);
    }
}

<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationBootTest extends TestCase
{
    use RefreshDatabase;

    public function test_application_boots_with_expected_configuration(): void
    {
        $this->assertSame('Equb & Idir Manager', config('app.name'));
        $this->assertContains(app()->getLocale(), array_keys(config('app.supported_locales')));
        $this->assertSame('mysql', config('database.default'));
    }

    public function test_welcome_page_loads(): void
    {
        $this->get('/')->assertOk();
    }
}

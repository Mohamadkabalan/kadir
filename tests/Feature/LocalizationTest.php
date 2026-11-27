<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware('web')->get('/_test/locale', function () {
            return app()->getLocale();
        });
    }

    public function test_switching_to_a_supported_locale_stores_it_in_the_session()
    {
        $this->from('/team')
            ->get('/locale/ar')
            ->assertRedirect('/team')
            ->assertSessionHas('locale', 'ar');
    }

    public function test_switching_to_an_unsupported_locale_is_rejected()
    {
        $this->get('/locale/xx')->assertNotFound();
        $this->get('/locale/de..')->assertNotFound();
    }

    public function test_session_locale_is_applied_to_the_request()
    {
        $this->withSession(['locale' => 'ar'])
            ->get('/_test/locale')
            ->assertSeeText('ar');
    }

    public function test_unsupported_session_locale_falls_back_to_default()
    {
        $this->withSession(['locale' => 'xx'])
            ->get('/_test/locale')
            ->assertSeeText(config('app.locale'));
    }
}

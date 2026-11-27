<?php

namespace Tests\Feature;

use App\About;
use App\Banner;
use App\Blog;
use App\Service;
use App\Team;
use Tests\Concerns\MigratesAppTables;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use MigratesAppTables;

    /**
     * @dataProvider pageUris
     */
    public function test_pages_render_without_content(string $uri)
    {
        $this->get($uri)->assertOk();
    }

    public function pageUris(): array
    {
        return [['/'], ['/about'], ['/team'], ['/services'], ['/blogs'], ['/contact-us']];
    }

    public function test_home_page_shows_content_in_the_session_locale()
    {
        Banner::forceCreate(['image' => 'banners/a.jpg', 'title_de' => 'Willkommen', 'title_ar' => 'أهلا']);
        About::forceCreate(['image1' => 'about/a.jpg', 'title_de' => 'Über uns', 'title_ar' => 'من نحن']);
        Team::forceCreate(['image' => 'teams/a.jpg', 'name_de' => 'Dr. Muster', 'name_ar' => 'د. مثال']);
        Blog::forceCreate(['image' => 'blogs/a.jpg', 'title_de' => 'Galerie DE', 'title_ar' => 'معرض']);

        $this->get('/')
            ->assertOk()
            ->assertSee(asset('storage/banners/a.jpg'), false)
            ->assertSeeText('Willkommen')
            ->assertSeeText('Dr. Muster')
            ->assertSeeText('Galerie DE');

        $this->withSession(['locale' => 'ar'])->get('/')
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSeeText('أهلا');
    }

    public function test_blog_details_shows_the_german_title()
    {
        $blog = Blog::forceCreate(['title_de' => 'Neuer Beitrag', 'title_ar' => 'مقال', 'text_de' => 'Inhalt']);

        $this->get("/blog-details/{$blog->id}")
            ->assertOk()
            ->assertSeeText('Neuer Beitrag')
            ->assertSeeText('Inhalt');
    }

    public function test_service_details_renders()
    {
        $service = Service::forceCreate(['title_de' => 'Impfungen', 'title_ar' => 'تطعيمات']);

        $this->get("/service-details/{$service->id}")->assertOk()->assertSeeText('Impfungen');
    }

    public function test_missing_detail_records_return_404()
    {
        $this->get('/blog-details/999')->assertNotFound();
        $this->get('/service-details/999')->assertNotFound();
    }
}

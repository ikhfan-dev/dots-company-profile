<?php

namespace Tests\Feature;

use App\Models\Partner;
use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_loads_successfully(): void
    {
        $this->seed();

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('PT. Digital Otentikasi Teknologi Semesta');
        $response->assertSee('Smart Innovation for');
        $response->assertSee('a Connected World');
        $response->assertSee('Container OCR Code Recognition');
        $response->assertSee('Automatic kWh Reading');
        $response->assertSee('Menara Bank Danamon');
        $response->assertSee('marketing@dotscorporate.com');
    }

    public function test_landing_page_loads_with_empty_database(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('PT. Digital Otentikasi Teknologi Semesta');
    }

    public function test_contact_info_from_site_settings_is_rendered(): void
    {
        SiteSetting::create([
            'key' => 'contact_info',
            'value' => [
                'address' => ['Custom Office Tower', 'Jakarta Pusat 10110'],
                'email' => 'hello@custom-dots.test',
                'phones' => ['+62 811-0000-9999'],
                'map_label' => 'Jakarta Pusat',
            ],
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Custom Office Tower');
        $response->assertSee('hello@custom-dots.test');
        $response->assertSee('+62 811-0000-9999');
    }

    public function test_language_switcher_works_even_after_query_param(): void
    {
        $this->seed();

        $this->get('/?lang=en')->assertStatus(200)->assertSee('1. Electric Vehicle ANPR');

        $switchResponse = $this->from('/?lang=en')->get('/lang/id');
        $switchResponse->assertRedirect(route('home'));

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Tentang')
            ->assertSee('1. ANPR Mobil Listrik');
    }

    public function test_invalid_language_falls_back_to_english(): void
    {
        $this->seed();

        $this->get('/?lang=fr')
            ->assertStatus(200)
            ->assertSee('Deployment Portfolio');
    }

    public function test_contact_form_submission_stores_inquiry(): void
    {
        $this->seed();

        $response = $this->post('/contact', [
            'name' => 'Budi Santoso Test',
            'email' => 'budi@example.com',
            'subject' => 'Pertanyaan Kerjasama IoT',
            'message' => 'Halo tim DOTS, mohon info penawaran sistem smart parking.',
        ]);

        $response->assertRedirect(route('home') . '#contact');
        $response->assertSessionHas('success', true);
        $this->assertDatabaseHas('inquiries', [
            'email' => 'budi@example.com',
            'subject' => 'Pertanyaan Kerjasama IoT',
        ]);
    }

    public function test_contact_form_validation_rejects_invalid_payload(): void
    {
        $response = $this->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'subject' => '',
            'message' => '',
        ]);

        $response->assertRedirect(route('home') . '#contact');
        $response->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_contact_form_honeypot_silently_drops_spam(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Spam Bot',
            'email' => 'bot@spam.test',
            'subject' => 'Buy cheap links',
            'message' => 'Spam content',
            'website' => 'https://spam.test',
        ]);

        $response->assertRedirect(route('home') . '#contact');
        $response->assertSessionHas('success', true);
        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_contact_form_is_rate_limited(): void
    {
        $payload = [
            'name' => 'Rate Test',
            'email' => 'rate@example.com',
            'subject' => 'Test Subject',
            'message' => 'Test message body',
        ];

        for ($i = 0; $i < 5; $i++) {
            $this->post('/contact', $payload)->assertRedirect(route('home') . '#contact');
        }

        $this->post('/contact', $payload)->assertStatus(429);
    }

    public function test_multiple_featured_projects_remain_visible(): void
    {
        Project::create([
            'client_name' => 'Primary Featured Client',
            'category' => ['en' => 'Cat 1', 'id' => 'Kat 1'],
            'title' => ['en' => 'Primary Featured Title', 'id' => 'Judul 1'],
            'description' => ['en' => 'Desc 1', 'id' => 'Desk 1'],
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Project::create([
            'client_name' => 'Secondary Featured Client',
            'category' => ['en' => 'Cat 2', 'id' => 'Kat 2'],
            'title' => ['en' => 'Secondary Featured Title', 'id' => 'Judul 2'],
            'description' => ['en' => 'Desc 2', 'id' => 'Desk 2'],
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Primary Featured Client');
        $response->assertSee('Secondary Featured Title');
    }

    public function test_partner_without_valid_url_does_not_render_dead_anchor(): void
    {
        Partner::create([
            'name' => 'No URL Partner',
            'website_url' => null,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('No URL Partner');
        $response->assertDontSee('href="#" target="_blank"', false);
    }
}

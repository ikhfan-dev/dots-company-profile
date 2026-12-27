<?php

namespace Tests\Feature;

use App\Filament\Resources\CapabilityResource\Pages\EditCapability;
use App\Filament\Resources\InquiryResource\Pages\ViewInquiry;
use App\Filament\Resources\PartnerResource\Pages\CreatePartner;
use App\Filament\Resources\ProjectResource\Pages\EditProject;
use App\Filament\Resources\SiteSettingResource\Pages\EditSiteSetting;
use App\Filament\Resources\SolutionResource\Pages\EditSolution;
use App\Models\Capability;
use App\Models\Inquiry;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Solution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class FilamentAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_cms_login(): void
    {
        $this->get('/cms')->assertRedirect('/cms/login');
    }

    public function test_non_admin_user_cannot_access_cms(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/cms')->assertStatus(403);
    }

    public function test_admin_can_access_dashboard_and_all_resources(): void
    {
        $this->seed();

        $admin = User::where('is_admin', true)->firstOrFail();

        $this->actingAs($admin);

        $this->get('/cms')->assertStatus(200);
        $this->get('/cms/capabilities')->assertStatus(200);
        $this->get('/cms/solutions')->assertStatus(200);
        $this->get('/cms/company-pillars')->assertStatus(200);
        $this->get('/cms/projects')->assertStatus(200);
        $this->get('/cms/platform-steps')->assertStatus(200);
        $this->get('/cms/partners')->assertStatus(200);
        $this->get('/cms/site-settings')->assertStatus(200);
        $this->get('/cms/inquiries')->assertStatus(200);
    }

    public function test_admin_can_edit_translatable_capability_preserving_both_locales(): void
    {
        $this->seed();
        $admin = User::where('is_admin', true)->firstOrFail();
        $capability = Capability::firstOrFail();

        $this->actingAs($admin);

        Livewire::test(EditCapability::class, ['record' => $capability->getRouteKey()])
            ->assertFormSet([
                'title.id' => $capability->getTranslation('title', 'id'),
                'title.en' => $capability->getTranslation('title', 'en'),
            ])
            ->fillForm([
                'title.id' => 'Judul Diperbarui ID',
                'title.en' => 'Updated Title EN',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $capability->refresh();

        $this->assertSame('Judul Diperbarui ID', $capability->getTranslation('title', 'id'));
        $this->assertSame('Updated Title EN', $capability->getTranslation('title', 'en'));
    }

    public function test_admin_can_edit_site_setting_without_corrupting_nested_json(): void
    {
        $this->seed();
        $admin = User::where('is_admin', true)->firstOrFail();
        $hero = SiteSetting::where('key', 'hero')->firstOrFail();

        $this->actingAs($admin);

        Livewire::test(EditSiteSetting::class, ['record' => $hero->getRouteKey()])
            ->fillForm([
                'value.headline1.en' => 'Updated AI Parking',
                'value.headline1.id' => 'Parkir AI Terbaru',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $hero->refresh();

        $this->assertIsArray($hero->value['headline1']);
        $this->assertSame('Updated AI Parking', $hero->value['headline1']['en']);
        $this->assertSame('Parkir AI Terbaru', $hero->value['headline1']['id']);
    }

    public function test_partner_resource_validates_website_url(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        Livewire::test(CreatePartner::class)
            ->fillForm([
                'name' => 'Bad URL Partner',
                'website_url' => 'javascript:alert(1)',
                'sort_order' => 1,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasFormErrors(['website_url' => 'url']);

        Livewire::test(CreatePartner::class)
            ->fillForm([
                'name' => 'Good Partner',
                'website_url' => 'https://example.com',
                'sort_order' => 1,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('partners', [
            'name' => 'Good Partner',
            'website_url' => 'https://example.com',
        ]);
    }

    public function test_viewing_inquiry_marks_it_read_and_can_toggle_unread(): void
    {
        $admin = User::factory()->admin()->create();
        $inquiry = Inquiry::create([
            'name' => 'Client A',
            'email' => 'client@example.com',
            'subject' => 'Demo Request',
            'message' => 'Please schedule a demo.',
            'is_read' => false,
        ]);

        $this->actingAs($admin);

        Livewire::test(ViewInquiry::class, ['record' => $inquiry->getRouteKey()])
            ->assertStatus(200)
            ->callAction('toggleRead');

        $this->assertFalse($inquiry->fresh()->is_read);
    }

    public function test_database_seeder_is_idempotent_and_preserves_existing_data(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@dotscorporate.com')->firstOrFail();
        $admin->update(['password' => Hash::make('custom-secret-password')]);

        $capability = Capability::firstOrFail();
        $capability->setTranslation('title', 'en', 'Admin Custom Capability');
        $capability->save();

        // Re-running seeder must NOT wipe records or overwrite admin password
        $this->seed();

        $this->assertTrue(Hash::check('custom-secret-password', $admin->fresh()->password));
        $this->assertSame('Admin Custom Capability', $capability->fresh()->getTranslation('title', 'en'));
    }

    public function test_admin_can_edit_solution_and_project_translations_and_points(): void
    {
        $this->seed();
        $admin = User::where('is_admin', true)->firstOrFail();
        $solution = Solution::firstOrFail();
        $project = Project::where('is_featured', true)->firstOrFail();

        $this->actingAs($admin);

        Livewire::test(EditSolution::class, ['record' => $solution->getRouteKey()])
            ->assertFormSet([
                'title.id' => $solution->getTranslation('title', 'id'),
                'title.en' => $solution->getTranslation('title', 'en'),
            ])
            ->fillForm([
                'title.en' => 'Smart Parking AI Pro',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Smart Parking AI Pro', $solution->fresh()->getTranslation('title', 'en'));

        Livewire::test(EditProject::class, ['record' => $project->getRouteKey()])
            ->assertFormSet([
                'title.id' => $project->getTranslation('title', 'id'),
                'title.en' => $project->getTranslation('title', 'en'),
            ])
            ->fillForm([
                'title.en' => 'Hikvision Biometric Access Upgraded',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Hikvision Biometric Access Upgraded', $project->fresh()->getTranslation('title', 'en'));
    }

    public function test_admin_can_edit_contact_info_site_setting_with_map_url(): void
    {
        $this->seed();
        $admin = User::where('is_admin', true)->firstOrFail();
        $contact = SiteSetting::where('key', 'contact_info')->firstOrFail();

        $this->actingAs($admin);

        Livewire::test(EditSiteSetting::class, ['record' => $contact->getRouteKey()])
            ->fillForm([
                'value.email' => 'sales@dotscorporate.com',
                'value.map_url' => 'https://maps.google.com/?q=TRIO+Building',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $contact->refresh();

        $this->assertSame('sales@dotscorporate.com', $contact->value['email']);
        $this->assertSame('https://maps.google.com/?q=TRIO+Building', $contact->value['map_url']);
    }
}

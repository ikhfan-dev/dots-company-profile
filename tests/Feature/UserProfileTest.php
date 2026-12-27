<?php

namespace Tests\Feature;

use App\Filament\Pages\Auth\EditProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class UserProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_edit_profile_page(): void
    {
        $user = User::factory()->admin()->create([
            'email' => 'admin@dotscorporate.com',
        ]);

        $response = $this->actingAs($user)->get('/cms/profile');

        $response->assertStatus(200);
    }

    public function test_admin_can_update_profile_info_and_password_via_filament(): void
    {
        $user = User::factory()->admin()->create([
            'name' => 'Original Name',
            'email' => 'admin@dotscorporate.com',
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->fillForm([
                'name' => 'Updated Admin Name',
                'email' => 'updated-admin@dotscorporate.com',
                'password' => 'newpassword123',
                'passwordConfirmation' => 'newpassword123',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $user->refresh();

        $this->assertSame('Updated Admin Name', $user->name);
        $this->assertSame('updated-admin@dotscorporate.com', $user->email);
        $this->assertTrue(Hash::check('newpassword123', $user->password));
    }
}

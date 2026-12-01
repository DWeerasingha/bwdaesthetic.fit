<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private string $adminPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminPath = config('admin.path');
    }

    public function test_wrong_admin_paths_return_404(): void
    {
        $this->get('/admin')->assertNotFound();
        $this->get('/login')->assertNotFound();
        $this->get('/admin/login')->assertNotFound();
    }

    public function test_public_pages_do_not_link_to_admin_path(): void
    {
        foreach (['/', '/about', '/programme'] as $url) {
            $response = $this->get($url);
            $response->assertOk();
            $response->assertDontSee($this->adminPath);
        }
    }

    public function test_admin_login_page_renders_with_noindex(): void
    {
        $response = $this->get("/{$this->adminPath}/login");

        $response->assertOk();
        $response->assertSee('noindex, nofollow');
        $response->assertSee('Admin Sign In');
    }

    public function test_unauthenticated_requests_are_redirected_to_admin_login(): void
    {
        $client = Client::createWithNextCode(['full_name' => 'Test Client', 'programme' => 'aesthetic']);

        $this->get("/{$this->adminPath}/profile")->assertRedirect("/{$this->adminPath}/login");
        $this->get("/{$this->adminPath}/clients")->assertRedirect("/{$this->adminPath}/login");
        $this->post("/{$this->adminPath}/clients", ['full_name' => 'Another'])->assertRedirect("/{$this->adminPath}/login");
        $this->put("/{$this->adminPath}/clients/{$client->id}", ['full_name' => 'Edited', 'programme' => 'aesthetic'])->assertRedirect("/{$this->adminPath}/login");
        $this->delete("/{$this->adminPath}/clients/{$client->id}")->assertRedirect("/{$this->adminPath}/login");
        $this->get("/{$this->adminPath}/payments")->assertRedirect("/{$this->adminPath}/login");
        $this->get("/{$this->adminPath}/progress")->assertRedirect("/{$this->adminPath}/login");
        $this->get("/{$this->adminPath}/testimonials")->assertRedirect("/{$this->adminPath}/login");
    }

    public function test_admin_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@bwdaesthetic.fit',
            'password' => Hash::make('secret-pass-123'),
        ]);

        $response = $this->post("/{$this->adminPath}/login", [
            'email' => 'admin@bwdaesthetic.fit',
            'password' => 'secret-pass-123',
            'remember' => '1',
        ]);

        $response->assertRedirect("/{$this->adminPath}/profile");
        $this->assertAuthenticatedAs($user);

        $logoutResponse = $this->post("/{$this->adminPath}/logout");
        $logoutResponse->assertRedirect("/{$this->adminPath}/login");
        $this->assertGuest();
    }

    public function test_admin_login_is_rate_limited_after_five_failed_attempts(): void
    {
        User::factory()->create([
            'email' => 'admin@bwdaesthetic.fit',
            'password' => Hash::make('secret-pass-123'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post("/{$this->adminPath}/login", [
                'email' => 'admin@bwdaesthetic.fit',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $sixth = $this->post("/{$this->adminPath}/login", [
            'email' => 'admin@bwdaesthetic.fit',
            'password' => 'secret-pass-123',
        ]);

        $sixth->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Too many login attempts',
            session('errors')->first('email')
        );
        $this->assertGuest();
    }

    public function test_client_ids_start_at_configured_number_and_never_reuse_deleted_numbers(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $this->post("/{$this->adminPath}/clients", [
            'full_name' => 'First Client',
            'programme' => 'aesthetic',
        ])->assertRedirect("/{$this->adminPath}/clients");

        $this->post("/{$this->adminPath}/clients", [
            'full_name' => 'Second Client',
            'programme' => 'hourglass',
        ])->assertRedirect("/{$this->adminPath}/clients");

        $first = Client::where('full_name', 'First Client')->firstOrFail();
        $second = Client::where('full_name', 'Second Client')->firstOrFail();

        $this->assertSame('BWD0002', $first->client_code);
        $this->assertSame('BWD0003', $second->client_code);

        // Delete BWD0003
        $this->delete("/{$this->adminPath}/clients/{$second->id}")
            ->assertRedirect("/{$this->adminPath}/clients");
        $this->assertDatabaseMissing('clients', ['id' => $second->id]);

        // Next client must be BWD0004 (never reuse BWD0003)
        $this->post("/{$this->adminPath}/clients", [
            'full_name' => 'Third Client',
            'programme' => 'aesthetic',
        ])->assertRedirect("/{$this->adminPath}/clients");

        $third = Client::where('full_name', 'Third Client')->firstOrFail();
        $this->assertSame('BWD0004', $third->client_code);
        $this->assertSame('aesthetic', $third->programme);
    }

    public function test_adding_client_requires_programme_with_friendly_message(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $response = $this->from("/{$this->adminPath}/clients")->post("/{$this->adminPath}/clients", [
            'full_name' => 'No Programme Client',
            'programme' => '',
        ]);

        $response->assertRedirect("/{$this->adminPath}/clients");
        $response->assertSessionHasErrors([
            'programme' => 'Please choose a programme for this client.',
        ]);
        $this->assertDatabaseMissing('clients', ['full_name' => 'No Programme Client']);
    }

    public function test_admin_can_edit_client_name_and_programme_without_changing_client_code(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $client = Client::createWithNextCode([
            'full_name' => 'Original Name',
            'programme' => 'aesthetic',
        ]);

        $response = $this->put("/{$this->adminPath}/clients/{$client->id}", [
            'client_code' => 'BWD9999',
            'full_name' => 'Updated Name',
            'programme' => 'hourglass',
        ]);

        $response->assertRedirect("/{$this->adminPath}/clients");
        $response->assertSessionHas('status', "Client {$client->client_code} updated.");

        $client->refresh();
        $this->assertSame('BWD0002', $client->client_code);
        $this->assertSame('Updated Name', $client->full_name);
        $this->assertSame('hourglass', $client->programme);
    }

    public function test_clients_can_be_searched_by_code_or_name(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        Client::createWithNextCode(['full_name' => 'Amal Fernando', 'programme' => 'aesthetic']);
        Client::createWithNextCode(['full_name' => 'Nimali Silva', 'programme' => 'hourglass']);

        $response = $this->get("/{$this->adminPath}/clients?search=Amal");
        $response->assertOk();
        $response->assertSee('Amal Fernando');
        $response->assertDontSee('Nimali Silva');

        $byCode = $this->get("/{$this->adminPath}/clients?search=BWD0003");
        $byCode->assertOk();
        $byCode->assertSee('Nimali Silva');
        $byCode->assertDontSee('Amal Fernando');
    }

    public function test_profile_picture_is_cropped_to_819x1024_webp_and_saved_on_public_disk(): void
    {
        if (! function_exists('imagewebp')) {
            $this->markTestSkipped('PHP GD WebP support is not enabled in this runtime.');
        }

        Storage::fake('public');

        $admin = User::factory()->create();
        $this->actingAs($admin);

        $file = UploadedFile::fake()->image('portrait.png', 1400, 1400);

        $response = $this->post("/{$this->adminPath}/profile", [
            'photo' => $file,
        ]);

        $response->assertRedirect("/{$this->adminPath}/profile");
        $response->assertSessionHas('status');

        $expectedPath = trim((string) config('admin.profile_path'), '/').'/profile.webp';
        Storage::disk('public')->assertExists($expectedPath);

        $savedBytes = Storage::disk('public')->get($expectedPath);
        $info = getimagesizefromstring($savedBytes);

        $this->assertNotFalse($info);
        $this->assertSame(819, $info[0]);
        $this->assertSame(1024, $info[1]);
        $this->assertSame('image/webp', $info['mime']);
    }

    public function test_home_and_about_pages_show_uploaded_profile_photo_or_fallback(): void
    {
        Storage::fake('public');

        // Fallback when no uploaded photo exists
        $this->get('/')
            ->assertOk()
            ->assertSee('images/dulen.jpg');

        $this->get('/about')
            ->assertOk()
            ->assertSee('images/dulen.jpg');

        // Uploaded photo with cache-busting ?v= parameter
        $relativePath = trim((string) config('admin.profile_path'), '/').'/profile.webp';
        Storage::disk('public')->put($relativePath, 'fake-webp-bytes');
        $mtime = Storage::disk('public')->lastModified($relativePath);

        $expectedSuffix = "admin/profile/profile.webp?v={$mtime}";

        $this->get('/')
            ->assertOk()
            ->assertSee($expectedSuffix)
            ->assertDontSee('images/dulen.jpg');

        $this->get('/about')
            ->assertOk()
            ->assertSee($expectedSuffix)
            ->assertDontSee('images/dulen.jpg');
    }
}

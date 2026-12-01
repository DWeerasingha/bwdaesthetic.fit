<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Testimonial;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProgressAndTestimonialsTest extends TestCase
{
    use RefreshDatabase;

    private string $adminPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminPath = config('admin.path');
        $this->actingAs(User::factory()->create());
    }

    public function test_clients_in_progress_list_search_and_ended_tags(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-01'));

        // Empty state
        $this->get("/{$this->adminPath}/progress")
            ->assertOk()
            ->assertSee('No clients in progress yet.');

        // Active in_progress client (month 2 of 6, not ended)
        $active = Client::createWithNextCode([
            'full_name' => 'Active Client',
            'programme' => 'aesthetic',
        ]);
        $active->update([
            'status' => Client::STATUS_IN_PROGRESS,
            'current_month' => 2,
            'months_paid' => 2,
            'month_started_at' => '2026-11-15',
        ]);

        // Ended at month 3 (not month 6)
        $ended = Client::createWithNextCode([
            'full_name' => 'Ended Client',
            'programme' => 'hourglass',
        ]);
        $ended->update([
            'status' => Client::STATUS_IN_PROGRESS,
            'current_month' => 3,
            'months_paid' => 3,
            'month_started_at' => '2026-10-15',
        ]);

        // Completed month 6 and ended
        $completed = Client::createWithNextCode([
            'full_name' => 'Completed Client',
            'programme' => 'aesthetic',
        ]);
        $completed->update([
            'status' => Client::STATUS_IN_PROGRESS,
            'current_month' => 6,
            'months_paid' => 6,
            'month_started_at' => '2026-10-15',
        ]);

        // New registered client should NOT appear
        Client::createWithNextCode([
            'full_name' => 'Not Started Yet',
            'programme' => 'aesthetic',
        ]);

        $page = $this->get("/{$this->adminPath}/progress");
        $page->assertOk();
        $page->assertSee('Active Client');
        $page->assertSee('Month 2 of 6');
        $page->assertSee('Ended Client');
        $page->assertSee('Plan ended');
        $page->assertSee('Completed Client');
        $page->assertSee('Programme complete');
        $page->assertDontSee('Not Started Yet');

        // Search by name
        $this->get("/{$this->adminPath}/progress?search=Ended")
            ->assertOk()
            ->assertSee('Ended Client')
            ->assertDontSee('Active Client');

        // Search by Client ID
        $this->get("/{$this->adminPath}/progress?search={$active->client_code}")
            ->assertOk()
            ->assertSee('Active Client')
            ->assertDontSee('Ended Client');

        Carbon::setTestNow();
    }

    public function test_testimonial_upload_creates_1600x900_webp_and_updates_alt_text(): void
    {
        Storage::fake('public');

        $file1 = UploadedFile::fake()->image('before-after-1.jpg', 1200, 1200);
        $file2 = UploadedFile::fake()->image('before-after-2.png', 2000, 1000);

        $response = $this->post("/{$this->adminPath}/testimonials", [
            'photos' => [$file1, $file2],
        ]);

        $response->assertRedirect("/{$this->adminPath}/testimonials");
        $response->assertSessionHas('status');

        $testimonials = Testimonial::orderBy('sort_order')->get();
        $this->assertCount(2, $testimonials);

        foreach ($testimonials as $testimonial) {
            Storage::disk('public')->assertExists($testimonial->image_path);
            $bytes = Storage::disk('public')->get($testimonial->image_path);
            $info = getimagesizefromstring($bytes);
            $this->assertNotFalse($info);
            $this->assertSame(1600, $info[0]);
            $this->assertSame(900, $info[1]);
            $this->assertSame('image/webp', $info['mime']);
        }

        $first = $testimonials->first();
        $this->patch("/{$this->adminPath}/testimonials/{$first->id}", [
            'alt_text' => 'Client lost 10kg in 12 weeks',
        ])->assertRedirect("/{$this->adminPath}/testimonials");

        $this->assertSame('Client lost 10kg in 12 weeks', $first->fresh()->alt_text);
    }

    public function test_testimonial_reorder_and_delete_removes_file_from_disk(): void
    {
        Storage::fake('public');

        Storage::disk('public')->put('testimonials/first.webp', 'bytes-1');
        Storage::disk('public')->put('testimonials/second.webp', 'bytes-2');

        $first = Testimonial::create([
            'image_path' => 'testimonials/first.webp',
            'alt_text' => 'First',
            'sort_order' => 1,
        ]);
        $second = Testimonial::create([
            'image_path' => 'testimonials/second.webp',
            'alt_text' => 'Second',
            'sort_order' => 2,
        ]);

        // Move second up
        $this->post("/{$this->adminPath}/testimonials/{$second->id}/move-up")
            ->assertRedirect("/{$this->adminPath}/testimonials");

        $orderedIds = Testimonial::orderBy('sort_order')->orderBy('id')->pluck('id')->all();
        $this->assertSame([$second->id, $first->id], $orderedIds);

        // Delete first and confirm file is removed from disk
        $this->delete("/{$this->adminPath}/testimonials/{$first->id}")
            ->assertRedirect("/{$this->adminPath}/testimonials");

        $this->assertDatabaseMissing('testimonials', ['id' => $first->id]);
        Storage::disk('public')->assertMissing('testimonials/first.webp');
        Storage::disk('public')->assertExists('testimonials/second.webp');
    }

    public function test_about_page_shows_database_testimonials_or_static_fallback(): void
    {
        Storage::fake('public');

        // Fallback when table is empty
        $this->get('/about')
            ->assertOk()
            ->assertSee('images/testimonials/testimonial-1.jpg')
            ->assertSee('images/testimonials/testimonial-2.jpg');

        // When database has testimonials, show them with ?v= cache-buster
        Storage::disk('public')->put('testimonials/db-one.webp', 'fake-webp');
        $mtime = Storage::disk('public')->lastModified('testimonials/db-one.webp');

        Testimonial::create([
            'image_path' => 'testimonials/db-one.webp',
            'alt_text' => 'DB Transformation One',
            'sort_order' => 1,
        ]);

        $this->get('/about')
            ->assertOk()
            ->assertSee("testimonials/db-one.webp?v={$mtime}")
            ->assertSee('DB Transformation One')
            ->assertDontSee('images/testimonials/testimonial-1.jpg')
            ->assertDontSee('testimonials-lightbox')
            ->assertDontSee('cursor-zoom-in');
    }
}

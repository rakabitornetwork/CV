<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class IconAssetsTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_rendered_icon_has_a_local_image_file(): void
    {
        Storage::fake('public');
        $this->seed();

        $html = $this->get(route('home'))->assertOk()->getContent()
            .$this->actingAs(User::query()->firstOrFail())->get(route('admin.dashboard'))->getContent()
            .$this->get(route('admin.messages.show', Message::query()->firstOrFail()))->getContent();

        preg_match_all('#/images/icons/((?:color/)?[a-z0-9-]+)\.svg#', $html, $matches);

        $this->assertNotEmpty($matches[1]);
        $this->assertStringNotContainsString('lucide', $html);

        foreach (array_unique($matches[1]) as $icon) {
            $this->assertFileExists(public_path("images/icons/{$icon}.svg"));
        }

        $this->assertContains('color/mail', $matches[1], 'Content icons should use the full-color images.');
    }

    public function test_social_links_show_brand_logos(): void
    {
        Profile::factory()->create(['github_url' => 'https://github.com/amon', 'twitter_url' => 'https://x.com/amon']);

        $this->get(route('home'))
            ->assertSee('images/icons/color/github.svg', false)
            ->assertSee('images/icons/color/x-twitter.svg', false);
    }

    public function test_logo_and_icons_use_root_relative_urls_regardless_of_app_url(): void
    {
        Storage::fake('public');
        config(['app.url' => 'http://wrong-host.test:8000']);
        $logo = UploadedFile::fake()->image('logo.jpg')->store('brand', 'public');
        Profile::factory()->create(['full_name' => 'Amon', 'logo' => $logo]);

        $this->get('https://cv.example/')
            ->assertOk()
            ->assertDontSee('wrong-host.test', false)
            ->assertDontSee('src="https://cv.example', false)
            ->assertSee('src="/storage/'.$logo.'"', false)
            ->assertSee('src="/images/icons/color/moon.svg"', false)
            ->assertSee("mask: url('/images/icons/menu.svg')", false);
    }
}

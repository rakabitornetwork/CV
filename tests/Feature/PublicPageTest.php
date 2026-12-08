<?php

namespace Tests\Feature;

use App\Models\Certification;
use App\Models\Experience;
use App\Models\Portfolio;
use App\Models\Profile;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_home_page_shows_cv_sections(): void
    {
        Storage::fake('public');
        $this->seed();

        $profile = Profile::query()->sole();
        Storage::disk('public')->assertExists([$profile->avatar, $profile->hero_image]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Network Engineer & Full-Stack Web Developer')
            ->assertSee('id="pengalaman"', false)
            ->assertSee('id="portofolio"', false)
            ->assertSee('Sistem Billing ISP Otomatis')
            ->assertSee('Cetak / Simpan PDF')
            ->assertDontSee('/build/', false);
    }

    public function test_empty_sections_are_hidden(): void
    {
        Profile::factory()->create(['full_name' => 'Budi']);
        Experience::factory()->create();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="pengalaman"', false)
            ->assertDontSee('id="portofolio"', false)
            ->assertDontSee('id="pendidikan"', false)
            ->assertDontSee('id="keahlian"', false);
    }

    public function test_certifications_alone_show_the_education_section(): void
    {
        Profile::factory()->create();
        Certification::factory()->create(['name' => 'MTCNA']);

        $this->get(route('home'))->assertSee('id="pendidikan"', false)->assertSee('MTCNA');
    }

    public function test_current_experience_bullet_points_and_period(): void
    {
        Profile::factory()->create();
        Experience::factory()->create([
            'is_current' => true,
            'end_date' => null,
            'description' => "- Poin pertama\n• Poin kedua\n\n",
        ]);

        $this->get(route('home'))
            ->assertSeeInOrder(['<li>Poin pertama</li>', '<li>Poin kedua</li>'], false)
            ->assertSee('Sekarang');
    }

    public function test_portfolio_filter_categories_are_rendered(): void
    {
        Profile::factory()->create();
        Portfolio::factory()->create(['category' => 'Web App']);
        Portfolio::factory()->create(['category' => 'Networking']);

        $this->get(route('home'))->assertSee('Semua')->assertSee('Networking')->assertSee('Web App');
    }

    public function test_intro_animation_markup_is_rendered(): void
    {
        Profile::factory()->create(['full_name' => 'Amon']);
        Experience::factory()->create();

        $this->get(route('home'))
            ->assertSee('id="intro-splash"', false)
            ->assertSee('prefers-reduced-motion', false)
            ->assertSee('data-reveal', false)
            ->assertSee('intro-item', false)
            ->assertSee('const flyToHero = (finishSplash) =>', false)
            ->assertSee('.intro-flight-target', false);
    }

    public function test_skill_bars_render_their_level_for_animation_and_without_javascript(): void
    {
        Profile::factory()->create();
        Skill::factory()->create(['name' => 'MikroTik', 'proficiency' => 95]);

        $this->get(route('home'))
            ->assertSee('style="--level: 95%; --j: 0"', false)
            ->assertSee('data-count-to="95" style="--j: 0">95</span>%', false);
    }

    public function test_mobile_menu_floats_over_the_page_instead_of_pushing_content(): void
    {
        Profile::factory()->create();

        $this->get(route('home'))
            ->assertSee('id="mobile-menu"', false)
            ->assertSee('class="mobile-menu absolute inset-x-0 top-full', false)
            ->assertSee('aria-controls="mobile-menu"', false);
    }

    public function test_page_includes_a_dedicated_print_cv_layout(): void
    {
        Storage::fake('public');
        $this->seed();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="print-cv"', false)
            ->assertSee('body > *:not(#print-cv) { display: none !important; }', false)
            ->assertSeeInOrder(['class="cv-name"', 'Pengalaman Kerja', 'Proyek Pilihan', 'Keahlian', 'Pendidikan', 'Sertifikasi'], false);
    }
}

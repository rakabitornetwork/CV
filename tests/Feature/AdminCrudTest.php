<?php

namespace Tests\Feature;

use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Message;
use App\Models\Portfolio;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(User::factory()->create());
    }

    /**
     * @return array<string, array{string, class-string<Model>}>
     */
    public static function resources(): array
    {
        return [
            'experiences' => ['experiences', Experience::class],
            'educations' => ['educations', Education::class],
            'skills' => ['skills', Skill::class],
            'portfolios' => ['portfolios', Portfolio::class],
            'certifications' => ['certifications', Certification::class],
        ];
    }

    /**
     * @param  class-string<Model>  $model
     */
    #[DataProvider('resources')]
    public function test_index_create_and_edit_pages_render(string $resource, string $model): void
    {
        $record = $model::factory()->create();

        $this->get(route("admin.{$resource}.index"))->assertOk();
        $this->get(route("admin.{$resource}.create"))->assertOk();
        $this->get(route("admin.{$resource}.edit", $record))->assertOk();
    }

    /**
     * @param  class-string<Model>  $model
     */
    #[DataProvider('resources')]
    public function test_records_can_be_deleted(string $resource, string $model): void
    {
        $record = $model::factory()->create();

        $this->delete(route("admin.{$resource}.destroy", $record))
            ->assertRedirect(route("admin.{$resource}.index"));

        $this->assertModelMissing($record);
    }

    public function test_current_experience_clears_end_date(): void
    {
        $this->post(route('admin.experiences.store'), [
            'position' => 'Network Engineer',
            'company' => 'PT Contoh',
            'employment_type' => 'Full-time',
            'start_date' => '2024-01-01',
            'end_date' => '2024-06-01',
            'is_current' => '1',
            'sort_order' => 1,
        ])->assertRedirect(route('admin.experiences.index'));

        $experience = Experience::query()->sole();
        $this->assertTrue($experience->is_current);
        $this->assertNull($experience->end_date);
    }

    public function test_past_experience_requires_end_date(): void
    {
        $this->post(route('admin.experiences.store'), [
            'position' => 'Network Engineer',
            'company' => 'PT Contoh',
            'employment_type' => 'Full-time',
            'start_date' => '2024-01-01',
            'sort_order' => 1,
        ])->assertSessionHasErrors('end_date');
    }

    public function test_portfolio_is_created_with_image_slug_and_technologies(): void
    {
        $this->post(route('admin.portfolios.store'), [
            'title' => 'Sistem Billing Baru',
            'category' => 'Web App',
            'technologies' => 'Laravel, , MikroTik API ',
            'image' => UploadedFile::fake()->image('thumb.jpg'),
            'sort_order' => 1,
        ])->assertRedirect(route('admin.portfolios.index'));

        $portfolio = Portfolio::query()->sole();
        $this->assertSame('sistem-billing-baru', $portfolio->slug);
        $this->assertSame(['Laravel', 'MikroTik API'], $portfolio->technologies);
        $this->assertFalse($portfolio->is_featured);
        Storage::disk('public')->assertExists($portfolio->image);
    }

    public function test_replacing_and_deleting_portfolio_image_removes_old_files(): void
    {
        $oldImage = UploadedFile::fake()->image('old.jpg')->store('portfolios', 'public');
        $portfolio = Portfolio::factory()->create(['image' => $oldImage]);

        $this->put(route('admin.portfolios.update', $portfolio), [
            'title' => $portfolio->title,
            'slug' => $portfolio->slug,
            'category' => $portfolio->category,
            'image' => UploadedFile::fake()->image('new.jpg'),
            'sort_order' => 0,
        ])->assertRedirect(route('admin.portfolios.index'));

        $newImage = $portfolio->refresh()->image;
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($newImage);

        $this->delete(route('admin.portfolios.destroy', $portfolio));
        Storage::disk('public')->assertMissing($newImage);
    }

    public function test_portfolio_slug_must_be_unique(): void
    {
        Portfolio::factory()->create(['slug' => 'proyek-a']);

        $this->post(route('admin.portfolios.store'), [
            'title' => 'Proyek A',
            'category' => 'Web App',
            'sort_order' => 0,
        ])->assertSessionHasErrors('slug');
    }

    public function test_skill_proficiency_must_be_between_1_and_100(): void
    {
        $this->post(route('admin.skills.store'), [
            'name' => 'Laravel',
            'category' => 'Backend',
            'proficiency' => 150,
            'sort_order' => 0,
        ])->assertSessionHasErrors('proficiency');
    }

    public function test_viewing_a_message_marks_it_as_read(): void
    {
        $message = Message::factory()->create();

        $this->get(route('admin.dashboard'))->assertSee('1</strong> pesan baru', false);
        $this->get(route('admin.messages.show', $message))->assertOk()->assertSee($message->body);

        $this->assertTrue($message->refresh()->is_read);
    }

    public function test_message_read_status_can_be_toggled_and_deleted(): void
    {
        $message = Message::factory()->create(['is_read' => true]);

        $this->patch(route('admin.messages.toggle', $message));
        $this->assertFalse($message->refresh()->is_read);

        $this->get(route('admin.messages.index'))->assertOk()->assertSee($message->name);

        $this->delete(route('admin.messages.destroy', $message))->assertRedirect(route('admin.messages.index'));
        $this->assertModelMissing($message);
    }

    public function test_dashboard_stat_cards_are_coloured_with_a_tilted_watermark_icon(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('from-indigo-500 to-violet-600', false)
            ->assertSee('from-rose-500 to-pink-600', false)
            ->assertSee('-rotate-12 opacity-20 brightness-0 invert', false)
            ->assertSee('/images/icons/color/folder-kanban.svg', false)
            ->assertSee('/images/icons/color/award.svg', false);
    }
}

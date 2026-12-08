<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->admin = User::factory()->create(['password' => 'password-lama']);
        $this->actingAs($this->admin);
    }

    public function test_profile_page_renders(): void
    {
        $this->get(route('admin.profile.edit'))->assertOk()->assertSee('Ganti Password Admin');
    }

    public function test_profile_can_be_updated_with_avatar_and_cv(): void
    {
        $this->put(route('admin.profile.update'), [
            'full_name' => 'Amon',
            'headline' => 'Network Engineer',
            'avatar' => UploadedFile::fake()->image('me.png'),
            'cv_file' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
        ])->assertSessionHas('success');

        $profile = Profile::query()->sole();
        $this->assertSame('Network Engineer', $profile->headline);
        Storage::disk('public')->assertExists([$profile->avatar, $profile->cv_file]);

        $this->get(route('home'))->assertSee('Unduh CV');
    }

    public function test_cv_must_be_a_pdf(): void
    {
        $this->put(route('admin.profile.update'), [
            'full_name' => 'Amon',
            'cv_file' => UploadedFile::fake()->create('cv.docx', 10),
        ])->assertSessionHasErrors('cv_file');
    }

    public function test_avatar_and_cv_can_be_removed(): void
    {
        $avatar = UploadedFile::fake()->image('a.png')->store('avatars', 'public');
        $cv = UploadedFile::fake()->create('cv.pdf', 10)->store('cv', 'public');
        Profile::factory()->create(['avatar' => $avatar, 'cv_file' => $cv]);

        $this->put(route('admin.profile.update'), ['full_name' => 'Amon', 'remove_avatar' => '1']);
        $this->delete(route('admin.profile.cv.destroy'));

        $profile = Profile::query()->sole();
        $this->assertNull($profile->avatar);
        $this->assertNull($profile->cv_file);
        Storage::disk('public')->assertMissing([$avatar, $cv]);
    }

    public function test_password_can_be_changed_with_current_password(): void
    {
        $this->put(route('admin.profile.password'), [
            'current_password' => 'password-lama',
            'password' => 'password-baru',
            'password_confirmation' => 'password-baru',
        ])->assertSessionHas('success');

        $this->assertTrue(Hash::check('password-baru', $this->admin->refresh()->password));
    }

    public function test_password_change_requires_correct_current_password(): void
    {
        $this->put(route('admin.profile.password'), [
            'current_password' => 'keliru',
            'password' => 'password-baru',
            'password_confirmation' => 'password-baru',
        ])->assertSessionHasErrors('current_password');
    }

    public function test_hero_background_image_can_be_uploaded_and_removed(): void
    {
        $this->put(route('admin.profile.update'), [
            'full_name' => 'Amon',
            'hero_image' => UploadedFile::fake()->image('hero.jpg', 1920, 1080),
        ])->assertSessionHas('success');

        $heroImage = Profile::query()->sole()->hero_image;
        Storage::disk('public')->assertExists($heroImage);
        $this->get(route('home'))->assertSee(Storage::url($heroImage))->assertSee('hero-has-image dark', false);

        $this->put(route('admin.profile.update'), ['full_name' => 'Amon', 'remove_hero_image' => '1']);

        $this->assertNull(Profile::query()->sole()->hero_image);
        Storage::disk('public')->assertMissing($heroImage);
        $this->get(route('home'))->assertDontSee('hero-has-image dark', false);
    }

    public function test_hero_background_must_be_an_image_up_to_4_mb(): void
    {
        $this->put(route('admin.profile.update'), [
            'full_name' => 'Amon',
            'hero_image' => UploadedFile::fake()->image('hero.jpg')->size(5000),
        ])->assertSessionHasErrors('hero_image');
    }

    public function test_logo_can_be_uploaded_and_is_used_across_the_site(): void
    {
        $this->put(route('admin.profile.update'), [
            'full_name' => 'Amon Tesla',
            'logo' => UploadedFile::fake()->image('logo-crop.jpg', 512, 512),
        ])->assertSessionHas('success');

        $logoUrl = Profile::query()->sole()->logoUrl();
        Storage::disk('public')->assertExists(Profile::query()->sole()->logo);

        $this->get(route('home'))
            ->assertSee('<link rel="icon" href="'.$logoUrl.'">', false)
            ->assertSee('alt="Logo Amon Tesla"', false);
        $this->get(route('admin.dashboard'))->assertSee($logoUrl);
    }

    public function test_initials_are_shown_when_logo_is_removed(): void
    {
        $logo = UploadedFile::fake()->image('logo.jpg')->store('brand', 'public');
        Profile::factory()->create(['full_name' => 'Amon Tesla', 'logo' => $logo]);

        $this->put(route('admin.profile.update'), ['full_name' => 'Amon Tesla', 'remove_logo' => '1']);

        Storage::disk('public')->assertMissing($logo);
        $this->get(route('home'))->assertDontSee('alt="Logo Amon Tesla"', false)->assertSee('>AT</span>', false);
    }

    public function test_profile_form_offers_cropping_for_images(): void
    {
        $this->get(route('admin.profile.edit'))
            ->assertOk()
            ->assertSee('cropperjs@1.6.2', false)
            ->assertSee('Crop Logo Website')
            ->assertSee('Rasio 4:5 (potret)');
    }
}

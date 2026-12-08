<?php

namespace App\Models;

use Database\Factories\ProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'full_name', 'headline', 'bio', 'email', 'phone', 'location', 'availability_status',
    'logo', 'avatar', 'hero_image', 'cv_file', 'github_url', 'linkedin_url', 'website_url', 'instagram_url', 'twitter_url',
])]
class Profile extends Model
{
    /** @use HasFactory<ProfileFactory> */
    use HasFactory;

    /**
     * Get the single profile record, creating an empty one when none exists.
     */
    public static function current(): self
    {
        return static::query()->firstOrCreate([], ['full_name' => config('app.name')]);
    }

    /**
     * Get the profile's social links that have a value, with their logo icon names.
     *
     * @return list<array{label: string, url: string, icon: string}>
     */
    public function socialLinks(): array
    {
        $links = [
            ['label' => 'GitHub', 'url' => $this->github_url, 'icon' => 'github'],
            ['label' => 'LinkedIn', 'url' => $this->linkedin_url, 'icon' => 'linkedin'],
            ['label' => 'Website', 'url' => $this->website_url, 'icon' => 'globe'],
            ['label' => 'Instagram', 'url' => $this->instagram_url, 'icon' => 'instagram'],
            ['label' => 'X / Twitter', 'url' => $this->twitter_url, 'icon' => 'x-twitter'],
        ];

        return array_values(array_filter($links, fn (array $link): bool => filled($link['url'])));
    }

    /**
     * Get the public URL of the site logo, if one was uploaded.
     */
    public function logoUrl(): ?string
    {
        return $this->logo ? Storage::disk('public')->url($this->logo) : null;
    }

    /**
     * Get the initials used when no logo is set.
     */
    public function initials(): string
    {
        return collect(explode(' ', (string) $this->full_name))
            ->filter()
            ->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))
            ->take(2)
            ->implode('');
    }

    /**
     * Get the WhatsApp link for the profile phone number.
     */
    public function whatsappUrl(): ?string
    {
        if (! $this->phone) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $this->phone);

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return 'https://wa.me/'.$digits;
    }
}

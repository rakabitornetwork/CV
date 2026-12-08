<?php

namespace App\Models;

use Database\Factories\ExperienceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'position', 'company', 'logo', 'location', 'employment_type', 'start_date', 'end_date',
    'is_current', 'description', 'sort_order',
])]
class Experience extends Model
{
    /** @use HasFactory<ExperienceFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    public const EMPLOYMENT_TYPES = ['Full-time', 'Part-time', 'Freelance', 'Contract', 'Internship'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
        ];
    }

    /**
     * Order experiences for display.
     */
    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderByDesc('start_date');
    }

    /**
     * Get the human readable period of the experience.
     */
    public function period(): string
    {
        $end = $this->is_current ? 'Sekarang' : $this->end_date?->translatedFormat('M Y');

        return $this->start_date->translatedFormat('M Y').' — '.($end ?? 'Sekarang');
    }

    /**
     * Get the description split into bullet points.
     *
     * @return list<string>
     */
    public function bulletPoints(): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $this->description))
            ->map(fn (string $line): string => trim(ltrim(trim($line), "-•* \t")))
            ->filter()
            ->values()
            ->all();
    }
}

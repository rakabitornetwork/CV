<?php

namespace App\Models;

use Database\Factories\SkillFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'category', 'proficiency', 'sort_order'])]
class Skill extends Model
{
    /** @use HasFactory<SkillFactory> */
    use HasFactory;

    /**
     * Order skills for display.
     */
    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Get the label for the proficiency percentage.
     */
    public function levelLabel(): string
    {
        return match (true) {
            $this->proficiency >= 90 => 'Expert',
            $this->proficiency >= 75 => 'Advanced',
            $this->proficiency >= 50 => 'Intermediate',
            default => 'Beginner',
        };
    }
}

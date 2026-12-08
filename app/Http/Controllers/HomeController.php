<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Portfolio;
use App\Models\Profile;
use App\Models\Skill;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Show the public CV page.
     */
    public function __invoke(): View
    {
        $portfolios = Portfolio::query()->ordered()->get();

        return view('home', [
            'profile' => Profile::current(),
            'experiences' => Experience::query()->ordered()->get(),
            'educations' => Education::query()->ordered()->get(),
            'skillGroups' => Skill::query()->ordered()->get()->groupBy('category'),
            'portfolios' => $portfolios,
            'portfolioCategories' => $portfolios->pluck('category')->unique()->values(),
            'portfolioItems' => $portfolios->mapWithKeys(fn (Portfolio $portfolio): array => [$portfolio->id => [
                'title' => $portfolio->title,
                'category' => $portfolio->category,
                'description' => $portfolio->description ?: $portfolio->summary,
                'image' => $portfolio->imageUrl(),
                'technologies' => $portfolio->technologies ?? [],
                'demo_url' => $portfolio->demo_url,
                'repository_url' => $portfolio->repository_url,
            ]]),
            'certifications' => Certification::query()->ordered()->get(),
        ]);
    }
}

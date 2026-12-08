<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Message;
use App\Models\Portfolio;
use App\Models\Skill;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Portofolio', 'count' => Portfolio::query()->count(), 'route' => 'admin.portfolios.index', 'icon' => 'folder-kanban', 'gradient' => 'from-indigo-500 to-violet-600 shadow-indigo-500/30'],
                ['label' => 'Pengalaman', 'count' => Experience::query()->count(), 'route' => 'admin.experiences.index', 'icon' => 'briefcase', 'gradient' => 'from-sky-500 to-blue-600 shadow-sky-500/30'],
                ['label' => 'Keahlian', 'count' => Skill::query()->count(), 'route' => 'admin.skills.index', 'icon' => 'gauge', 'gradient' => 'from-emerald-500 to-teal-600 shadow-emerald-500/30'],
                ['label' => 'Pendidikan', 'count' => Education::query()->count(), 'route' => 'admin.educations.index', 'icon' => 'graduation-cap', 'gradient' => 'from-amber-500 to-orange-600 shadow-amber-500/30'],
                ['label' => 'Sertifikasi', 'count' => Certification::query()->count(), 'route' => 'admin.certifications.index', 'icon' => 'award', 'gradient' => 'from-rose-500 to-pink-600 shadow-rose-500/30'],
            ],
            'latestMessages' => Message::query()->latest()->limit(5)->get(),
        ]);
    }
}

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
                ['label' => 'Portofolio', 'count' => Portfolio::query()->count(), 'route' => 'admin.portfolios.index'],
                ['label' => 'Pengalaman', 'count' => Experience::query()->count(), 'route' => 'admin.experiences.index'],
                ['label' => 'Keahlian', 'count' => Skill::query()->count(), 'route' => 'admin.skills.index'],
                ['label' => 'Pendidikan', 'count' => Education::query()->count(), 'route' => 'admin.educations.index'],
                ['label' => 'Sertifikasi', 'count' => Certification::query()->count(), 'route' => 'admin.certifications.index'],
            ],
            'latestMessages' => Message::query()->latest()->limit(5)->get(),
        ]);
    }
}

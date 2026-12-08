<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SkillRequest;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class SkillController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.skills.index', ['skills' => Skill::query()->ordered()->get()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.skills.form', ['skill' => new Skill, 'categories' => $this->categories()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SkillRequest $request): RedirectResponse
    {
        Skill::query()->create($request->validated());

        return to_route('admin.skills.index')->with('success', 'Keahlian berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Skill $skill): View
    {
        return view('admin.skills.form', ['skill' => $skill, 'categories' => $this->categories()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SkillRequest $request, Skill $skill): RedirectResponse
    {
        $skill->update($request->validated());

        return to_route('admin.skills.index')->with('success', 'Keahlian berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Skill $skill): RedirectResponse
    {
        $skill->delete();

        return to_route('admin.skills.index')->with('success', 'Keahlian berhasil dihapus.');
    }

    /**
     * Get the existing categories for suggestions.
     *
     * @return Collection<int, string>
     */
    private function categories(): Collection
    {
        return Skill::query()->distinct()->orderBy('category')->pluck('category');
    }
}

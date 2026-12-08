<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ExperienceRequest;
use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.experiences.index', ['experiences' => Experience::query()->ordered()->get()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.experiences.form', ['experience' => new Experience]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ExperienceRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('logo');
        $data['logo'] = $this->replaceUpload($request->file('logo'), 'logos');

        Experience::query()->create($data);

        return to_route('admin.experiences.index')->with('success', 'Pengalaman berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Experience $experience): View
    {
        return view('admin.experiences.form', ['experience' => $experience]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ExperienceRequest $request, Experience $experience): RedirectResponse
    {
        $data = $request->safe()->except('logo');
        $data['logo'] = $this->replaceUpload($request->file('logo'), 'logos', $experience->logo);

        $experience->update($data);

        return to_route('admin.experiences.index')->with('success', 'Pengalaman berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Experience $experience): RedirectResponse
    {
        $this->deleteUpload($experience->logo);
        $experience->delete();

        return to_route('admin.experiences.index')->with('success', 'Pengalaman berhasil dihapus.');
    }
}

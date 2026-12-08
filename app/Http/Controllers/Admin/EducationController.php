<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EducationRequest;
use App\Models\Education;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EducationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.educations.index', ['educations' => Education::query()->ordered()->get()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.educations.form', ['education' => new Education]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EducationRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('logo');
        $data['logo'] = $this->replaceUpload($request->file('logo'), 'logos');

        Education::query()->create($data);

        return to_route('admin.educations.index')->with('success', 'Pendidikan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Education $education): View
    {
        return view('admin.educations.form', ['education' => $education]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EducationRequest $request, Education $education): RedirectResponse
    {
        $data = $request->safe()->except('logo');
        $data['logo'] = $this->replaceUpload($request->file('logo'), 'logos', $education->logo);

        $education->update($data);

        return to_route('admin.educations.index')->with('success', 'Pendidikan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Education $education): RedirectResponse
    {
        $this->deleteUpload($education->logo);
        $education->delete();

        return to_route('admin.educations.index')->with('success', 'Pendidikan berhasil dihapus.');
    }
}

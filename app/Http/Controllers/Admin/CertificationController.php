<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CertificationRequest;
use App\Models\Certification;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CertificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.certifications.index', ['certifications' => Certification::query()->ordered()->get()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.certifications.form', ['certification' => new Certification]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CertificationRequest $request): RedirectResponse
    {
        Certification::query()->create($request->validated());

        return to_route('admin.certifications.index')->with('success', 'Sertifikasi berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Certification $certification): View
    {
        return view('admin.certifications.form', ['certification' => $certification]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CertificationRequest $request, Certification $certification): RedirectResponse
    {
        $certification->update($request->validated());

        return to_route('admin.certifications.index')->with('success', 'Sertifikasi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Certification $certification): RedirectResponse
    {
        $certification->delete();

        return to_route('admin.certifications.index')->with('success', 'Sertifikasi berhasil dihapus.');
    }
}

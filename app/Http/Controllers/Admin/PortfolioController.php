<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PortfolioRequest;
use App\Models\Portfolio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.portfolios.index', ['portfolios' => Portfolio::query()->ordered()->get()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.portfolios.form', ['portfolio' => new Portfolio, 'categories' => $this->categories()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PortfolioRequest $request): RedirectResponse
    {
        $data = $request->portfolioData();
        $data['image'] = $this->replaceUpload($request->file('image'), 'portfolios');

        Portfolio::query()->create($data);

        return to_route('admin.portfolios.index')->with('success', 'Portofolio berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Portfolio $portfolio): View
    {
        return view('admin.portfolios.form', ['portfolio' => $portfolio, 'categories' => $this->categories()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PortfolioRequest $request, Portfolio $portfolio): RedirectResponse
    {
        $data = $request->portfolioData();
        $data['image'] = $this->replaceUpload($request->file('image'), 'portfolios', $portfolio->image);

        $portfolio->update($data);

        return to_route('admin.portfolios.index')->with('success', 'Portofolio berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        $this->deleteUpload($portfolio->image);
        $portfolio->delete();

        return to_route('admin.portfolios.index')->with('success', 'Portofolio berhasil dihapus.');
    }

    /**
     * Get the existing categories for suggestions.
     *
     * @return Collection<int, string>
     */
    private function categories(): Collection
    {
        return Portfolio::query()->distinct()->orderBy('category')->pluck('category');
    }
}

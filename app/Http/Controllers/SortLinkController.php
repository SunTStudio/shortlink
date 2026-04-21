<?php

namespace App\Http\Controllers;

use App\Models\SortLink;
use Illuminate\Http\Request;

class SortLinkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sortLinks = SortLink::latest()->get();
        return view('sortlinks.index', compact('sortLinks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'original_url' => 'required|url',
            'short_code' => 'required|string|unique:sort_links',
        ]);

        SortLink::create($validated);

        return redirect()->route('sortlinks.index')->with('success', 'Sort Link berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(SortLink $sortLink)
    {
        //
    }

    /**
     * Redirect to original URL
     */
    public function redirect($shortCode)
    {
        $sortLink = SortLink::where('short_code', $shortCode)->firstOrFail();
        return redirect()->away($sortLink->original_url);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SortLink $sortLink)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SortLink $sortLink)
    {
        $validated = $request->validate([
            'original_url' => 'required|url',
            'short_code' => 'required|string|unique:sort_links,short_code,' . $sortLink->id,
        ]);

        $sortLink->update($validated);

        return redirect()->route('sortlinks.index')->with('success', 'Sort Link berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SortLink $sortLink)
    {
        //
    }
}

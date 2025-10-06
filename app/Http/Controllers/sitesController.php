<?php

namespace App\Http\Controllers;
use App\Models\Sites;
use Illuminate\Http\Request;

class sitesController extends Controller
{
    public function index()
    {
        // Fetch all sites (we need id for route model binding)
        $sites = Sites::all();

        return view('sites.index', compact('sites'));
    }

    public function create()
    {
        return view('sites.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'site_code' => 'required|unique:sites|max:255',
            'name' => 'required|max:255',
            'city' => 'required|max:255',
            'country' => 'required|max:2',
        ]);

        Sites::create($request->all());

        return redirect()->route('sites.index')->with('success', 'Site created successfully.');
    }

    public function show(Sites $site)
    {
        // Pass entire site, but never show id in the view
        return view('sites.show', compact('site'));
    }

    public function edit(Sites $site)
    {
        return view('sites.edit', compact('site'));
    }

    public function update(Request $request, Sites $site)
    {
        $request->validate([
            'site_code' => 'required|max:255|unique:sites,site_code,' . $site->id,
            'name' => 'required|max:255',
            'city' => 'required|max:255',
            'country' => 'required|max:2',
        ]);

        $site->update($request->all());

        return redirect()->route('sites.show', $site)->with('success', 'Site updated successfully.');
    }

    public function destroy(Sites $site)
    {
        $site->delete();

        return redirect()->route('sites.index')->with('success', 'Site deleted successfully.');
    }
}

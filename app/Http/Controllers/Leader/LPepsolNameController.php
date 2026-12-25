<?php

namespace App\Http\Controllers\Leader;

use App\Http\Controllers\Controller;
use App\Models\PepsolName;
use App\Support\PublicImage;
use Illuminate\Http\Request;

class LPepsolNameController extends Controller
{
    private const FOLDER = 'Images/Pepsol/Name';

    public function index(Request $request)
    {
        $query = PepsolName::orderBy('name');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $pepsolNames = $query->paginate(10)->withQueryString();
        return view('leader.pepsol.names.index', compact('pepsolNames'));
    }

    public function create()
    {
        return view('leader.pepsol.names.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:pepsol_names,name',
            'code' => 'required|string|max:255|unique:pepsol_names,code',
            'image' => 'required|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
        ]);

        $validated['image'] = basename(PublicImage::store($request->file('image'), self::FOLDER));

        PepsolName::create($validated);

        return redirect()
            ->route('leader.pepsol-names.index')
            ->with('success', 'Pepsol Name created successfully.');
    }

    public function edit(PepsolName $pepsolName)
    {
        return view('leader.pepsol.names.edit', compact('pepsolName'));
    }

    public function update(Request $request, PepsolName $pepsolName)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:pepsol_names,name,' . $pepsolName->id,
            'code' => 'required|string|max:255|unique:pepsol_names,code,' . $pepsolName->id,
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
        ]);

        $oldImage = null;

        if ($request->hasFile('image')) {
            $oldImage = $pepsolName->image;
            $validated['image'] = basename(PublicImage::store($request->file('image'), self::FOLDER));
        } else {
            unset($validated['image']);
        }

        $pepsolName->update($validated);

        $this->deleteUnusedImage($oldImage);

        return redirect()->route('leader.pepsol-names.index')->with('success', 'Pepsol Name updated successfully.');
    }

    public function destroy(PepsolName $pepsolName)
    {
        // The database deletes the lessons of a name together with it, and the members' progress and quiz results too.
        if ($pepsolName->lessons()->exists()) {
            return redirect()->route('leader.pepsol-names.index')
                ->with('error', 'This name still has lessons. Move them to another name or delete them first.');
        }

        $pepsolName->delete();

        $this->deleteUnusedImage($pepsolName->image);

        return redirect()->route('leader.pepsol-names.index')->with('success', 'Pepsol Name deleted successfully.');
    }

    private function deleteUnusedImage(?string $image): void
    {
        if ($image && !PepsolName::where('image', $image)->exists()) {
            PublicImage::delete(self::FOLDER . '/' . $image);
        }
    }
}

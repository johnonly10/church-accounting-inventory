<?php

namespace App\Http\Controllers\Leader;

use App\Http\Controllers\Controller;
use App\Http\Requests\Leader\Image\StoreImageRequest;
use App\Http\Requests\Leader\Image\UpdateImageRequest;
use App\Http\Services\Leader\ImageService;
use App\Models\Leader\Image;
use Illuminate\Http\Request;

class ImageController extends Controller
{
    public function __construct(private ImageService $imageService) {}

    public function index(Request $request)
    {
        $images = $this->imageService->getPaginatedImages($request);

        return view('leader.images.index', compact('images'));
    }

    public function create()
    {
        return view('leader.images.create');
    }

    public function store(StoreImageRequest $request)
    {
        $this->imageService->store($request->validated(), $request->boolean('is_active'), $request->file('path'));

        return redirect()->route('leader.images.index')->with('success', 'Image saved successfully.');
    }

    public function edit(Image $image)
    {
        return view('leader.images.edit', compact('image'));
    }

    public function update(UpdateImageRequest $request, Image $image)
    {
        $this->imageService->update($image, $request->validated(), $request->boolean('is_active'), $request->file('path'));

        return redirect()->route('leader.images.index')->with('success', 'Image updated successfully.');
    }

    public function destroy(Image $image)
    {
        $this->imageService->destroy($image);

        return redirect()->route('leader.images.index')->with('success', 'Image deleted successfully.');
    }
}

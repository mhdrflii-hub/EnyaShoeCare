<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Support\PublicImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function publicIndex(): View
    {
        return view('galleries.index', [
            'galleries' => Gallery::query()->where('status', 'published')->latest('documented_at')->paginate(9),
        ]);
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['draft', 'published'])],
        ]);

        $galleries = Gallery::query()
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where('title', 'like', '%'.$search.'%'))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.galleries.index', ['galleries' => $galleries]);
    }

    public function create(): View
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request, PublicImageStorage $images): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $validated['before_image'] = $images->store($request->file('before_image'), 'galleries');
        $validated['after_image'] = $images->store($request->file('after_image'), 'galleries');

        Gallery::query()->create($validated);

        return redirect()->route('admin.galleries.index')->with('success', 'Dokumentasi galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery): View
    {
        return view('admin.galleries.edit', ['gallery' => $gallery]);
    }

    public function update(Request $request, Gallery $gallery, PublicImageStorage $images): RedirectResponse
    {
        $validated = $this->validatedData($request, $gallery);
        $oldImages = [];

        foreach (['before_image', 'after_image'] as $field) {
            if ($request->hasFile($field)) {
                $newImage = $images->store($request->file($field), 'galleries');
                $oldImages[] = $gallery->{$field};
                $validated[$field] = $newImage;
            }
        }

        $gallery->update($validated);

        foreach ($oldImages as $oldImage) {
            $images->delete($oldImage);
        }

        return redirect()->route('admin.galleries.index')->with('success', 'Dokumentasi galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery, PublicImageStorage $images): RedirectResponse
    {
        $beforeImage = $gallery->before_image;
        $afterImage = $gallery->after_image;
        $gallery->delete();
        $images->delete($beforeImage);
        $images->delete($afterImage);

        return redirect()->route('admin.galleries.index')->with('success', 'Dokumentasi galeri berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?Gallery $gallery = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'category' => ['required', 'string', 'max:100'],
            'before_image' => [$gallery === null ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:4096'],
            'after_image' => [$gallery === null ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:4096'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'documented_at' => ['nullable', 'date'],
        ]);
    }
}

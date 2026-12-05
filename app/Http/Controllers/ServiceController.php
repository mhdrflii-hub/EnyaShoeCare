<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Support\PublicImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    private const CATEGORIES = ['Cleaning', 'Special Care', 'Treatment', 'Repair', 'Express'];

    private const STATUSES = ['Tersedia', 'Tidak Tersedia'];

    public function publicIndex(): View
    {
        return view('services.index', [
            'services' => Service::query()->latest()->paginate(9),
            'page' => 'services',
            'pageTitle' => 'Layanan',
        ]);
    }

    public function show(Service $service): View
    {
        return view('services.show', ['service' => $service]);
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', Rule::in(self::CATEGORIES)],
            'status' => ['nullable', Rule::in(self::STATUSES)],
        ]);

        $services = Service::query()
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where('name', 'like', '%'.$search.'%'))
            ->when($filters['category'] ?? null, fn ($query, $category) => $query->where('category', $category))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.services.index', [
            'services' => $services,
            'categories' => self::CATEGORIES,
            'statuses' => self::STATUSES,
        ]);
    }

    public function create(): View
    {
        return view('admin.services.create', [
            'categories' => self::CATEGORIES,
            'statuses' => self::STATUSES,
        ]);
    }

    public function store(Request $request, PublicImageStorage $images): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'duration' => ['required', 'string', 'max:100'],
            'category' => ['required', Rule::in(self::CATEGORIES)],
            'status' => ['required', Rule::in(self::STATUSES)],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $images->store($request->file('image'), 'services');
        }

        Service::query()->create($validated);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.edit', [
            'service' => $service,
            'categories' => self::CATEGORIES,
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(Request $request, Service $service, PublicImageStorage $images): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'duration' => ['required', 'string', 'max:100'],
            'category' => ['required', Rule::in(self::CATEGORIES)],
            'status' => ['required', Rule::in(self::STATUSES)],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $oldImage = $service->image;
        if ($request->hasFile('image')) {
            $newImage = $images->store($request->file('image'), 'services');
            $validated['image'] = $newImage;
        }

        $service->update($validated);

        if ($request->hasFile('image')) {
            $images->delete($oldImage);
        }

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service, PublicImageStorage $images): RedirectResponse
    {
        $image = $service->image;
        $service->delete();
        $images->delete($image);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil dihapus.');
    }
}

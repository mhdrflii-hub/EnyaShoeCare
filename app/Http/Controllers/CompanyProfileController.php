<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Support\PublicImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CompanyProfileController extends Controller
{
    public function index(): View
    {
        return view('admin.company-profiles.index', [
            'profiles' => CompanyProfile::query()->orderByDesc('is_active')->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.company-profiles.create', [
            'hasActiveProfile' => CompanyProfile::active()->exists(),
        ]);
    }

    public function store(Request $request, PublicImageStorage $images): RedirectResponse
    {
        $validated = $this->validatedData($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $images->store($request->file('image'), 'profiles');
        }

        $shouldBeActive = $request->boolean('is_active') || ! CompanyProfile::active()->exists();

        DB::transaction(function () use ($validated, $shouldBeActive): void {
            if ($shouldBeActive) {
                CompanyProfile::query()->update(['is_active' => false]);
            }

            CompanyProfile::query()->create([...$validated, 'is_active' => $shouldBeActive]);
        });

        return redirect()->route('admin.company-profiles.index')->with('success', 'Profil perusahaan berhasil ditambahkan.');
    }

    public function edit(CompanyProfile $companyProfile): View
    {
        return view('admin.company-profiles.edit', [
            'profile' => $companyProfile,
            'hasActiveProfile' => CompanyProfile::active()->exists(),
        ]);
    }

    public function update(Request $request, CompanyProfile $companyProfile, PublicImageStorage $images): RedirectResponse
    {
        $validated = $this->validatedData($request);

        $oldImage = $companyProfile->image;
        if ($request->hasFile('image')) {
            $newImage = $images->store($request->file('image'), 'profiles');
            $validated['image'] = $newImage;
        }

        $shouldBeActive = $request->boolean('is_active');

        DB::transaction(function () use ($companyProfile, $validated, $shouldBeActive): void {
            if ($shouldBeActive) {
                CompanyProfile::query()->where('id', '!=', $companyProfile->id)->update(['is_active' => false]);
            }

            $companyProfile->update([...$validated, 'is_active' => $shouldBeActive]);
        });

        if ($request->hasFile('image')) {
            $images->delete($oldImage);
        }

        return redirect()->route('admin.company-profiles.index')->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function destroy(CompanyProfile $companyProfile, PublicImageStorage $images): RedirectResponse
    {
        $oldImage = $companyProfile->image;
        $wasActive = $companyProfile->is_active;

        DB::transaction(function () use ($companyProfile, $wasActive): void {
            $companyProfile->delete();

            if ($wasActive) {
                CompanyProfile::query()
                    ->latest('id')
                    ->first()
                    ?->update(['is_active' => true]);
            }
        });

        $images->delete($oldImage);

        return redirect()->route('admin.company-profiles.index')->with('success', 'Profil perusahaan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'history' => ['nullable', 'string', 'max:5000'],
            'vision' => ['nullable', 'string', 'max:2000'],
            'mission' => ['nullable', 'string', 'max:2000'],
            'address' => ['nullable', 'string', 'max:1000'],
            'whatsapp' => ['nullable', 'string', 'regex:/^\+?[0-9\s().-]+$/', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'operating_hours' => ['nullable', 'string', 'max:500'],
            'service_area' => ['nullable', 'string', 'max:500'],
            'social_links' => ['nullable', 'array'],
            'social_links.*' => ['nullable', 'url', 'starts_with:https://,http://', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', Rule::in(['0', '1', 0, 1, true, false])],
        ]);
    }
}

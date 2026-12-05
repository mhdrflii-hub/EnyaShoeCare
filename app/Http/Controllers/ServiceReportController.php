<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\Service;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ServiceReportController extends Controller
{
    private const CATEGORIES = ['Cleaning', 'Special Care', 'Treatment', 'Repair', 'Express'];

    private const STATUSES = ['Tersedia', 'Tidak Tersedia'];

    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);
        $services = $this->query($filters)->latest()->get();

        return view('admin.reports.services', [
            'services' => $services,
            'filters' => $filters,
            'companyProfile' => CompanyProfile::active()->first(),
            'categories' => self::CATEGORIES,
            'statuses' => self::STATUSES,
        ]);
    }

    public function download(Request $request): Response
    {
        $filters = $this->validatedFilters($request);
        $services = $this->query($filters)->orderBy('name')->get();

        return Pdf::loadView('admin.reports.services-pdf', [
            'services' => $services,
            'profile' => CompanyProfile::active()->first(),
            'printedAt' => now(),
        ])->setPaper('a4')->download('laporan-layanan-enyashoecare.pdf');
    }

    /**
     * @return array{search?: string|null, category?: string|null, status?: string|null}
     */
    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', Rule::in(self::CATEGORIES)],
            'status' => ['nullable', Rule::in(self::STATUSES)],
        ]);
    }

    /**
     * @param  array{search?: string|null, category?: string|null, status?: string|null}  $filters
     */
    private function query(array $filters): Builder
    {
        return Service::query()
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where('name', 'like', '%'.$search.'%'))
            ->when($filters['category'] ?? null, fn ($query, $category) => $query->where('category', $category))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status));
    }
}

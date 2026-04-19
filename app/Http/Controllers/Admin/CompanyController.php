<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(): View
    {
        return view('admin.companies.index', [
            'companies' => Company::query()->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.companies.form', [
            'company' => new Company(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateCompany($request);
        Company::query()->create($this->mapCompanyData($data));

        return redirect()->route('admin.companies.index')->with('status', 'Firma eklendi.');
    }

    public function edit(Company $company): View
    {
        return view('admin.companies.form', compact('company'));
    }

    public function update(Request $request, Company $company): RedirectResponse
    {
        $data = $this->validateCompany($request, $company);
        $company->update($this->mapCompanyData($data));

        return redirect()->route('admin.companies.index')->with('status', 'Firma güncellendi.');
    }

    public function destroy(Company $company): RedirectResponse
    {
        $company->delete();

        return redirect()->route('admin.companies.index')->with('status', 'Firma silindi.');
    }

    private function validateCompany(Request $request, ?Company $company = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'rating' => ['required', 'numeric', 'between:1,5'],
            'theme_color' => ['required', 'string', 'max:20'],
            'service_badges' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function mapCompanyData(array $data): array
    {
        return [
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'description' => $data['description'] ?? null,
            'rating' => $data['rating'],
            'theme_color' => $data['theme_color'],
            'service_badges' => empty($data['service_badges']) ? [] : array_map('trim', explode(',', $data['service_badges'])),
            'is_active' => request()->boolean('is_active'),
        ];
    }
}

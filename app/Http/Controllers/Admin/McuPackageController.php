<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\McuPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class McuPackageController extends Controller
{
    public function index(Request $request): View
    {
        $query = McuPackage::orderBy('sort_order')->latest('id');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('category', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        $packages = $query->paginate(12)->withQueryString();
        $categories = McuPackage::distinct()->pluck('category')->filter();

        return view('admin.mcu-packages.index', compact('packages', 'categories'));
    }

    public function create(): View
    {
        return view('admin.mcu-packages.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if (is_string($request->input('features'))) {
            $raw = $request->input('features');
            $items = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw))));
            $request->merge(['features' => $items]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'target_audience' => ['nullable', 'string', 'max:150'],
            'features' => ['nullable', 'array'],
            'features.*' => ['nullable', 'string'],
            'is_popular' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $features = array_values(array_filter(
            $request->input('features', []),
            fn ($item) => ! empty(trim($item))
        ));

        $package = McuPackage::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'category' => $validated['category'],
            'price' => $validated['price'],
            'description' => $validated['description'] ?? null,
            'features' => $features,
            'target_audience' => $validated['target_audience'] ?? null,
            'is_popular' => $request->boolean('is_popular', false),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        AuditLog::record('MCU_PACKAGE_CREATED', $package, null, [
            'name' => $package->name,
            'price' => $package->price,
        ], Auth::id());

        return redirect()->route('admin.mcu-packages.index')->with('success', "Paket MCU {$package->name} berhasil ditambahkan.");
    }

    public function edit(McuPackage $mcuPackage): View
    {
        return view('admin.mcu-packages.edit', compact('mcuPackage'));
    }

    public function update(Request $request, McuPackage $mcuPackage): RedirectResponse
    {
        if (is_string($request->input('features'))) {
            $raw = $request->input('features');
            $items = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw))));
            $request->merge(['features' => $items]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'target_audience' => ['nullable', 'string', 'max:150'],
            'features' => ['nullable', 'array'],
            'features.*' => ['nullable', 'string'],
            'is_popular' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $features = array_values(array_filter(
            $request->input('features', []),
            fn ($item) => ! empty(trim($item))
        ));

        $mcuPackage->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'category' => $validated['category'],
            'price' => $validated['price'],
            'description' => $validated['description'] ?? null,
            'features' => $features,
            'target_audience' => $validated['target_audience'] ?? null,
            'is_popular' => $request->boolean('is_popular', false),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        AuditLog::record('MCU_PACKAGE_UPDATED', $mcuPackage, null, [
            'name' => $mcuPackage->name,
            'price' => $mcuPackage->price,
        ], Auth::id());

        return redirect()->route('admin.mcu-packages.index')->with('success', "Paket MCU {$mcuPackage->name} berhasil diperbarui.");
    }

    public function destroy(McuPackage $mcuPackage): RedirectResponse
    {
        $name = $mcuPackage->name;
        $mcuPackage->delete();

        AuditLog::record('MCU_PACKAGE_DELETED', null, ['name' => $name], null, Auth::id());

        return redirect()->route('admin.mcu-packages.index')->with('success', "Paket MCU {$name} berhasil dihapus.");
    }
}

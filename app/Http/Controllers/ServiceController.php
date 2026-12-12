<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $categoryId = $request->filled('category_id') ? (int) $request->input('category_id') : null;
        $search = trim((string) $request->input('search'));

        $categories = ServiceCategory::orderBy('name')->get();

        $services = Service::with('category')
            ->when($categoryId, fn ($q) => $q->where('service_category_id', $categoryId))
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('service_category_id')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('services.index', compact('categories', 'services', 'categoryId', 'search'));
    }

    public function storeCategory(Request $request)
    {
        $this->authorizeOwner($request);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:300'],
        ]);

        $slug = Str::slug($data['name']);
        $category = ServiceCategory::create([
            'name' => strtoupper($data['name']),
            'slug' => $slug . '-' . Str::lower(Str::random(4)),
            'description' => $data['description'] ?? null,
            'is_active' => true,
        ]);

        ActivityLog::record('service_category.created', "Menambahkan kategori layanan {$category->name}.", $category);

        return back()->with('success', 'Kategori layanan berhasil ditambahkan.');
    }

    public function store(Request $request)
    {
        $this->authorizeOwner($request);

        $data = $request->validate([
            'service_category_id' => ['required', 'exists:service_categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:240'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $service = Service::create([
            'service_category_id' => $data['service_category_id'],
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'duration_minutes' => $data['duration_minutes'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::record('service.created', "Menambahkan layanan {$service->name}.", $service);

        return back()->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function update(Request $request, Service $service)
    {
        $this->authorizeOwner($request);

        $data = $request->validate([
            'service_category_id' => ['required', 'exists:service_categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:240'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        // Perubahan harga hanya memengaruhi transaksi baru; transaksi lama sudah menyimpan snapshot di transaction_details.
        $service->update([
            'service_category_id' => $data['service_category_id'],
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'duration_minutes' => $data['duration_minutes'],
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLog::record('service.updated', "Memperbarui layanan {$service->name} (harga: Rp " . number_format((float) $service->price, 0, ',', '.') . ").", $service);

        return back()->with('success', 'Layanan dan harga berhasil diperbarui.');
    }

    public function destroy(Request $request, Service $service)
    {
        $this->authorizeOwner($request);

        $name = $service->name;
        $service->delete();

        ActivityLog::record('service.deleted', "Menghapus layanan {$name}.");

        return back()->with('success', 'Layanan berhasil dihapus.');
    }

    private function authorizeOwner(Request $request): void
    {
        if (! $request->user()?->hasRole('owner')) {
            abort(403, 'Hanya owner yang dapat mengubah kategori, layanan, atau harga layanan.');
        }
    }
}
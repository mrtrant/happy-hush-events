<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventType;
use App\Models\Package;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(): View
    {
        $packages = Package::with('eventType')
            ->latest()
            ->paginate(10);

        return view('admin.packages.index', compact('packages'));
    }

    public function create(): View
    {
        $eventTypes = EventType::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $services = Service::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view(
            'admin.packages.create',
            compact('eventTypes', 'services')
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'event_type_id' => [
                'nullable',
                Rule::exists('event_types', 'id')
                    ->where('is_active', true),
            ],
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('packages', 'name')->whereNull('deleted_at'),
            ],
            'price' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999.99',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'service_ids' => [
                'required',
                'array',
                'min:1',
            ],
            'service_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('services', 'id')
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ],
        ]);

        $package = DB::transaction(function () use ($validated, $request): Package {
            $package = Package::create([
                'uuid' => (string) Str::uuid(),
                'package_code' => $this->generatePackageCode(),
                'event_type_id' => $validated['event_type_id'] ?? null,
                'name' => $validated['name'],
                'slug' => Str::slug($validated['name']),
                'description' => $validated['description'] ?? null,
                'package_price' => $validated['price'],
                'is_active' => $request->boolean('is_active'),
            ]);

            $serviceIds = array_map(
                'intval',
                $validated['service_ids']
            );

            $package->services()->sync(
                collect($serviceIds)
                    ->mapWithKeys(fn (int $serviceId): array => [
                        $serviceId => [
                            'quantity' => 1,
                            'custom_price' => null,
                            'notes' => null,
                        ],
                    ])
                    ->all()
            );

            return $package;
        });

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package created successfully!');
    }

    public function edit(Package $package): View
    {
        $eventTypes = EventType::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $services = Service::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $package->load('services');

        return view(
            'admin.packages.edit',
            compact('package', 'eventTypes', 'services')
        );
    }

    public function update(
        Request $request,
        Package $package
    ): RedirectResponse {
        $validated = $request->validate([
            'event_type_id' => [
                'nullable',
                Rule::exists('event_types', 'id')
                    ->where('is_active', true),
            ],
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('packages', 'name')
                    ->whereNull('deleted_at')
                    ->ignore($package->id),
            ],
            'price' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999.99',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'service_ids' => [
                'required',
                'array',
                'min:1',
            ],
            'service_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('services', 'id')
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ],
        ]);

        DB::transaction(function () use (
            $validated,
            $request,
            $package
        ): void {
            $package->update([
                'event_type_id' => $validated['event_type_id'] ?? null,
                'name' => $validated['name'],
                'slug' => Str::slug($validated['name']),
                'description' => $validated['description'] ?? null,
                'package_price' => $validated['price'],
                'is_active' => $request->boolean('is_active'),
            ]);

            $serviceIds = array_map(
                'intval',
                $validated['service_ids']
            );

            $package->services()->sync(
                collect($serviceIds)
                    ->mapWithKeys(fn (int $serviceId): array => [
                        $serviceId => [
                            'quantity' => 1,
                            'custom_price' => null,
                            'notes' => null,
                        ],
                    ])
                    ->all()
            );
        });

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package updated successfully!');
    }

    public function destroy(Package $package): RedirectResponse
    {
        $package->delete();

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package deleted successfully!');
    }

    private function generatePackageCode(): string
    {
        do {
            $code = 'PKG-' . strtoupper(Str::random(6));
        } while (Package::withTrashed()
            ->where('package_code', $code)
            ->exists());

        return $code;
    }
}

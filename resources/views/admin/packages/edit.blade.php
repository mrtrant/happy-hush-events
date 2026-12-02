
@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Package</h1>
            <p class="mt-1 text-sm text-gray-500">
                Update package details, pricing and included services.
            </p>
        </div>

        <a href="{{ route('admin.packages.index') }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">
            Back to Packages
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4">
            <p class="font-semibold text-red-800 mb-2">
                Please correct the following errors:
            </p>
            <ul class="list-disc list-inside text-sm text-red-700 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.packages.update', $package) }}"
          method="POST"
          class="space-y-8">

        @csrf
        @method('PUT')

        {{-- Package Information --}}
        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-6">
                Package Information
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label for="event_type_id"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Event Type
                    </label>

                    <select name="event_type_id"
                            id="event_type_id"
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">

                        <option value="">Select Event Type</option>

                        @foreach ($eventTypes as $eventType)
                            <option value="{{ $eventType->id }}"
                                {{ (string) old('event_type_id', $package->event_type_id) === (string) $eventType->id ? 'selected' : '' }}>
                                {{ $eventType->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('event_type_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="name"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Package Name <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           id="name"
                           value="{{ old('name', $package->name) }}"
                           required
                           maxlength="150"
                           class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                           placeholder="e.g. Gold Package">

                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="price"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Package Selling Price (KES) <span class="text-red-500">*</span>
                    </label>

                    <input type="number"
                           name="price"
                           id="price"
                           value="{{ old('price', $package->package_price) }}"
                           min="0"
                           step="0.01"
                           required
                           class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                           placeholder="Enter package price">

                    @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-1 text-xs text-gray-500">
                        This is the total selling price of the package, independent of individual service prices.
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Package Status
                    </label>

                    <label class="inline-flex items-center gap-3 cursor-pointer">
                        <input type="checkbox"
                               name="is_active"
                               value="1"
                               {{ old('is_active', $package->is_active) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">

                        <span class="text-sm text-gray-700">
                            Active package
                        </span>
                    </label>
                </div>

                <div class="md:col-span-2">
                    <label for="description"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Description
                    </label>

                    <textarea name="description"
                              id="description"
                              rows="4"
                              class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                              placeholder="Describe what this package offers...">{{ old('description', $package->description) }}</textarea>

                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </section>

        {{-- Package Services --}}
        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">
                        Package Services
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Select the services included in this package.
                    </p>
                </div>

                <span class="text-sm font-medium text-indigo-700 bg-indigo-50 px-3 py-1 rounded-full">
                    Select at least one service
                </span>
            </div>

            @php
                $selectedServices = collect(
                    old(
                        'service_ids',
                        $package->services->pluck('id')->toArray()
                    )
                )->map(fn ($id) => (string) $id)->all();
            @endphp

            @if ($services->isEmpty())
                <div class="rounded-lg border border-yellow-200 bg-yellow-50 p-4">
                    <p class="text-sm text-yellow-800">
                        No active services are currently available. Activate or create services before updating this package.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    @foreach ($services as $service)
                        <label class="flex items-start gap-3 rounded-lg border border-gray-200 p-4 hover:border-indigo-400 hover:bg-indigo-50/30 cursor-pointer transition">

                            <input type="checkbox"
                                   name="service_ids[]"
                                   value="{{ $service->id }}"
                                   {{ in_array((string) $service->id, $selectedServices, true) ? 'checked' : '' }}
                                   class="mt-1 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">

                            <div class="flex-1 min-w-0">
                                <span class="block text-sm font-semibold text-gray-900">
                                    {{ $service->name }}
                                </span>

                                <span class="block text-sm text-gray-500 mt-1">
                                    KES {{ number_format((float) $service->base_price, 2) }}
                                </span>

                                <span class="inline-block mt-2 text-xs text-gray-500">
                                    {{ $service->pricing_type }}
                                </span>
                            </div>

                        </label>
                    @endforeach

                </div>
            @endif

            @error('service_ids')
                <p class="mt-3 text-sm text-red-600">{{ $message }}</p>
            @enderror

            @error('service_ids.*')
                <p class="mt-3 text-sm text-red-600">{{ $message }}</p>
            @enderror

        </section>

        {{-- Actions --}}
        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

            <a href="{{ route('admin.packages.index') }}"
               class="inline-flex justify-center items-center px-6 py-3 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Cancel
            </a>

            <button type="submit"
                    class="inline-flex justify-center items-center px-6 py-3 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-200">
                Update Package
            </button>

        </div>

    </form>
</div>
@endsection

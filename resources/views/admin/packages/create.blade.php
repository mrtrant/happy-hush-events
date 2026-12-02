
@extends('layouts.admin')

@section('title', 'Add Package')

@section('content')
<div class="mx-auto w-full max-w-5xl px-4 py-6 sm:px-6 lg:px-8">

    {{-- Page Header --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                Add New Package
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Create a package and select the services included in it.
            </p>
        </div>

        <a href="{{ route('admin.packages.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Packages
        </a>
    </div>

    {{-- Form Card --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <form action="{{ route('admin.packages.store') }}" method="POST">
            @csrf

            <div class="space-y-6 p-5 sm:p-8">

                {{-- Event Type --}}
                <div>
                    <label for="event_type_id"
                        class="mb-2 block text-sm font-semibold text-gray-700">
                        Related Event Type
                        <span class="font-normal text-gray-400">(Optional)</span>
                    </label>

                    <select name="event_type_id" id="event_type_id"
                        class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 @error('event_type_id') border-red-500 @enderror">

                        <option value="">General / All Event Types</option>

                        @foreach($eventTypes as $eventType)
                            <option value="{{ $eventType->id }}"
                                {{ old('event_type_id') == $eventType->id ? 'selected' : '' }}>
                                {{ $eventType->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('event_type_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Package Name --}}
                <div>
                    <label for="name"
                        class="mb-2 block text-sm font-semibold text-gray-700">
                        Package Name
                    </label>

                    <input type="text"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        required
                        maxlength="150"
                        placeholder="e.g. Gold Birthday Package"
                        class="block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 shadow-sm outline-none transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 @error('name') border-red-500 @enderror">

                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Package Price --}}
                <div>
                    <label for="price"
                        class="mb-2 block text-sm font-semibold text-gray-700">
                        Package Selling Price (KES)
                    </label>

                    <input type="number"
                        name="price"
                        id="price"
                        value="{{ old('price') }}"
                        required
                        min="0"
                        step="0.01"
                        placeholder="e.g. 17500"
                        class="block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 shadow-sm outline-none transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 @error('price') border-red-500 @enderror">

                    <p class="mt-1.5 text-xs text-gray-500">
                        Enter the selling price for the complete package.
                        This price is independent of individual service prices.
                    </p>

                    @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Services Included --}}
                <div>
                    <div class="mb-3">
                        <h2 class="text-sm font-semibold text-gray-800">
                            Services Included
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Select the services that will be included in this package.
                        </p>
                    </div>

                    @error('service_ids')
                        <div class="mb-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            {{ $message }}
                        </div>
                    @enderror

                    @error('service_ids.*')
                        <div class="mb-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            {{ $message }}
                        </div>
                    @enderror

                    @if($services->isEmpty())
                        <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-4">
                            <p class="text-sm font-semibold text-amber-800">
                                No active services available
                            </p>

                            <p class="mt-1 text-sm text-amber-700">
                                Add and activate services in the Services module
                                before creating a package.
                            </p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                            @foreach($services as $service)
                                <label for="service_{{ $service->id }}"
                                    class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 bg-white p-4 transition hover:border-indigo-300 hover:bg-indigo-50/30">

                                    <input
                                        type="checkbox"
                                        name="service_ids[]"
                                        id="service_{{ $service->id }}"
                                        value="{{ $service->id }}"
                                        {{ in_array($service->id, old('service_ids', [])) ? 'checked' : '' }}
                                        class="mt-1 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">

                                    <span class="min-w-0 flex-1">
                                        <span class="block text-sm font-semibold text-gray-800">
                                            {{ $service->name }}
                                        </span>

                                        <span class="mt-1 block text-xs text-gray-500">
                                            Base price:
                                            KES {{ number_format((float) $service->base_price, 2) }}
                                        </span>
                                    </span>
                                </label>
                            @endforeach

                        </div>
                    @endif
                </div>

                {{-- Description --}}
                <div>
                    <label for="description"
                        class="mb-2 block text-sm font-semibold text-gray-700">
                        Description / Inclusions
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        rows="4"
                        placeholder="Describe what is included in this package..."
                        class="block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 shadow-sm outline-none transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>

                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Active Status --}}
                <div class="rounded-lg bg-gray-50 p-4">
                    <label for="is_active" class="flex cursor-pointer items-center gap-3">
                        <input
                            type="checkbox"
                            name="is_active"
                            id="is_active"
                            value="1"
                            {{ old('is_active', true) ? 'checked' : '' }}
                            class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">

                        <span>
                            <span class="block text-sm font-semibold text-gray-800">
                                Active on Booking Forms
                            </span>

                            <span class="mt-0.5 block text-xs text-gray-500">
                                Allow clients to select this package when booking.
                            </span>
                        </span>
                    </label>
                </div>

            </div>

            {{-- Form Footer --}}
            <div class="flex flex-col-reverse gap-3 border-t border-gray-200 bg-gray-50 px-5 py-4 sm:flex-row sm:justify-end sm:px-8">

                <a href="{{ route('admin.packages.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-100">
                    Cancel
                </a>

                <button type="submit"
                    {{ $services->isEmpty() ? 'disabled' : '' }}
                    class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                    Save Package
                </button>

            </div>
        </form>
    </div>
</div>
@endsection

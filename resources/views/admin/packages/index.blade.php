
@extends('layouts.admin')

@section('title', 'Manage Packages')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">
                Event Packages
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Manage pricing and service packages for different event types.
            </p>
        </div>

        <a href="{{ route('admin.packages.create') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold shadow-sm transition">
            <span>+</span>
            Add Package
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- Packages Table --}}
    <div class="bg-white border border-gray-200 shadow-sm rounded-xl overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500 font-semibold tracking-wider">
                        <th class="py-4 px-6">Package Name</th>
                        <th class="py-4 px-6">Event Type</th>
                        <th class="py-4 px-6">Price (KES)</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 text-sm">

                    @forelse($packages as $package)
                        <tr class="hover:bg-gray-50 transition">

                            <td class="py-4 px-6 font-semibold text-gray-900">
                                {{ $package->name }}
                            </td>

                            <td class="py-4 px-6 text-gray-600">
                                {{ $package->eventType?->name ?? 'General' }}
                            </td>

                            <td class="py-4 px-6 text-gray-900 font-semibold whitespace-nowrap">
                                KES {{ number_format((float) $package->package_price, 2) }}
                            </td>

                            <td class="py-4 px-6">
                                @if($package->is_active)
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <a href="{{ route('admin.packages.edit', $package) }}"
                                   class="text-indigo-600 hover:text-indigo-900 font-semibold mr-3">
                                    Edit
                                </a>

                                <form action="{{ route('admin.packages.destroy', $package) }}"
                                      method="POST"
                                      class="inline-block"
                                      onsubmit="return confirm('Are you sure you want to delete this package?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-red-600 hover:text-red-800 font-semibold">
                                        Delete
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-gray-500">
                                <p class="font-medium">No packages found.</p>
                                <p class="text-sm mt-1">
                                    Click Add Package to create your first package.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($packages->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $packages->links() }}
            </div>
        @endif

    </div>
</div>
@endsection

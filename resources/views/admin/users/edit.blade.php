@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">

    <div>
        <a href="{{ route('admin.users.show', $user->id) }}"
           class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-gray-900">
            ← Back to User
        </a>

        <h1 class="mt-3 text-2xl font-bold text-gray-900">Edit User</h1>
        <p class="mt-1 text-sm text-gray-500">
            Update account information, roles and status.
        </p>
    </div>

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.update', $user->id) }}"
          enctype="multipart/form-data"
          class="rounded-2xl bg-white p-5 shadow-sm sm:p-8">
        @csrf
        @method('PUT')

        @include('admin.users.partials.form')

        <div class="mt-10 flex flex-col-reverse gap-3 border-t border-gray-200 pt-6 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.users.show', $user->id) }}"
               class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Cancel
            </a>
            <button type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-yellow-500 px-5 py-2.5 text-sm font-semibold text-gray-900 hover:bg-yellow-400">
                Save Changes
            </button>
        </div>
    </form>

</div>
@endsection

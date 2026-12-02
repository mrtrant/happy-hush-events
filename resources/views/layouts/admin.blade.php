
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <title>@yield('title', 'Admin Dashboard') - Happy Hush Events Kenya</title>

    @vite(['resources/css/admin.css', 'resources/js/app.js'])

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('styles')

    <style>
        [x-cloak] {
            display: none !important;
        }

        body.sidebar-open {
            overflow: hidden;
        }

        /* Sidebar scrollbar */
        .admin-sidebar-scroll {
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            overscroll-behavior: contain;
            scrollbar-width: thin;
            scrollbar-color: #4b5563 #111827;
        }

        .admin-sidebar-scroll::-webkit-scrollbar {
            width: 7px;
        }

        .admin-sidebar-scroll::-webkit-scrollbar-track {
            background: #111827;
        }

        .admin-sidebar-scroll::-webkit-scrollbar-thumb {
            background: #4b5563;
            border-radius: 10px;
        }

        .admin-sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: #6b7280;
        }
    </style>
</head>

<body class="bg-gray-100 text-gray-900 antialiased"
      x-data="{ sidebarOpen: false }"
      x-effect="document.body.classList.toggle('sidebar-open', sidebarOpen)"
      x-cloak>

<div class="min-h-screen flex overflow-x-hidden">

    <!-- Mobile Overlay -->
    <div x-show="sidebarOpen"
         x-transition:enter="transition-opacity ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-gray-900/60 backdrop-blur-sm lg:hidden">
    </div>

    <!-- Mobile Sidebar -->
    <aside x-show="sidebarOpen"
           x-transition:enter="transition ease-out duration-300 transform"
           x-transition:enter-start="-translate-x-full"
           x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-200 transform"
           x-transition:leave-start="translate-x-0"
           x-transition:leave-end="-translate-x-full"
           class="fixed inset-y-0 left-0 z-50 w-72 bg-gray-900 text-white flex flex-col overflow-hidden lg:hidden shadow-2xl"
           @click.outside="sidebarOpen = false">

        <!-- Mobile Header -->
        <div class="px-6 py-5 border-b border-gray-800 flex items-center justify-between flex-shrink-0">

            <div>
                <a href="{{ route('admin.dashboard') }}"
                   class="text-xl font-bold text-white">
                    Happy Hush
                </a>

                <div class="text-xs text-gray-400 mt-1">
                    Administration
                </div>
            </div>

            <button @click="sidebarOpen = false"
                    type="button"
                    class="p-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 focus:outline-none">

                <svg class="w-6 h-6"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"/>

                </svg>
            </button>

        </div>

        <!-- Mobile Scrollable Navigation -->
        <div class="admin-sidebar-scroll flex-1 min-h-0 py-2"
             @click="sidebarOpen = false">

            @include('layouts.partials.admin-nav-links')

        </div>

        <!-- Mobile Logout Footer -->
        <div class="p-4 border-t border-gray-800 bg-gray-950/50 flex-shrink-0">

            <div class="text-sm font-medium text-white mb-0.5">
                {{ auth()->user()->first_name ?? auth()->user()->name }}
                {{ auth()->user()->last_name ?? '' }}
            </div>

            <div class="text-xs text-gray-400 mb-3">
                Administrator
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-red-600/15 hover:bg-red-600/25 text-red-400 rounded-lg text-sm font-semibold border border-red-900/40 transition">
                    Logout
                </button>
            </form>

        </div>

    </aside>

    <!-- Desktop Permanent Sidebar -->
    <aside class="hidden lg:flex lg:flex-col w-64 bg-gray-900 text-white flex-shrink-0 sticky top-0 h-screen overflow-hidden">

        <!-- Desktop Header -->
        <div class="px-6 py-5 border-b border-gray-800 flex-shrink-0">

            <a href="{{ route('admin.dashboard') }}"
               class="text-xl font-bold">
                Happy Hush
            </a>

            <div class="text-xs text-gray-400 mt-1">
                Administration
            </div>

        </div>

        <!-- Desktop Scrollable Navigation -->
        <div class="admin-sidebar-scroll flex-1 min-h-0 py-2">

            @include('layouts.partials.admin-nav-links')

        </div>

        <!-- Desktop Logout Footer -->
        <div class="p-4 border-t border-gray-800 bg-gray-950/50 flex-shrink-0">

            <div class="text-sm font-medium text-white mb-0.5">
                {{ auth()->user()->first_name ?? auth()->user()->name }}
                {{ auth()->user()->last_name ?? '' }}
            </div>

            <div class="text-xs text-gray-400 mb-3">
                Administrator
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="text-xs text-red-400 hover:text-red-300 font-medium">
                    🚪 Logout
                </button>
            </form>

        </div>

    </aside>

    <!-- Main Content -->
    <div class="flex-1 min-w-0 flex flex-col">

        <!-- Top Header -->
        <header class="bg-white border-b border-gray-200 sticky top-0 z-30 shadow-xs">

            <div class="px-4 sm:px-6 py-3.5 flex items-center justify-between gap-3">

                <div class="flex items-center gap-3 min-w-0">

                    <!-- Mobile Menu Button -->
                    <button @click="sidebarOpen = true"
                            type="button"
                            class="lg:hidden p-2.5 rounded-xl border-2 border-gray-500 text-gray-700 hover:bg-gray-50 focus:outline-none flex-shrink-0 transition-colors">

                        <svg class="w-6 h-6"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24"
                             stroke-width="2">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M4 6h16M4 12h16M4 18h16"/>

                        </svg>

                    </button>

                    <div class="min-w-0">

                        <h1 class="text-lg sm:text-xl font-semibold text-gray-800 truncate">
                            @yield('page-title', 'Dashboard')
                        </h1>

                        <p class="text-xs sm:text-sm text-gray-500 truncate">
                            Happy Hush Events Kenya
                        </p>

                    </div>

                </div>

                <!-- Desktop User Information -->
                <div class="hidden sm:flex items-center gap-4 flex-shrink-0">

                    <div class="text-right">

                        <div class="text-sm font-medium text-gray-900">
                            {{ auth()->user()->first_name ?? auth()->user()->name }}
                            {{ auth()->user()->last_name ?? '' }}
                        </div>

                        <div class="text-xs text-gray-500">
                            Administrator
                        </div>

                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                                class="text-sm text-red-600 hover:text-red-800 font-medium transition-colors">
                            Logout
                        </button>
                    </form>

                </div>

            </div>

        </header>

        <!-- Main Content Section -->
        <main class="p-4 sm:p-6 flex-1 overflow-x-hidden">

            @yield('content')

        </main>

    </div>

</div>

@stack('scripts')

</body>
</html>

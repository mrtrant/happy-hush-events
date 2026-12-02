<nav class="px-3 py-4 space-y-1">

    <!-- Dashboard -->
    <a href="{{ route('admin.dashboard') }}"
       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition-colors
              {{ request()->routeIs('admin.dashboard')
                  ? 'bg-indigo-600 text-white font-semibold'
                  : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
        Dashboard
    </a>

    <!-- Management -->
    <div class="pt-5 pb-1.5 px-4 text-xs uppercase tracking-wider text-gray-500 font-bold">
        Management
    </div>

    <a href="{{ route('admin.users.index') }}"
       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition-colors
              {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
        Users
    </a>

    <a href="{{ route('admin.roles.index') }}"
       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition-colors
              {{ request()->routeIs('admin.roles.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
        Roles
    </a>

    <a href="{{ route('admin.permissions.index') }}"
       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition-colors
              {{ request()->routeIs('admin.permissions.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
        Permissions
    </a>

    <a href="{{ route('admin.clients.index') }}"
       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition-colors
              {{ request()->routeIs('admin.clients.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
        Clients
    </a>
        <a href="{{ route('admin.bookings.index') }}"
        class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition-colors
          {{ request()->routeIs('admin.bookings.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
        Bookings
    </a>

    <a href="{{ route('admin.events.index') }}"
       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition-colors
              {{ request()->routeIs('admin.events.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
        Events
    </a>

    <!-- Sales & Finance -->
    <div class="pt-5 pb-1.5 px-4 text-xs uppercase tracking-wider text-gray-500 font-bold">
        Sales & Finance
    </div>

    <a href="{{ route('admin.quotations.index') }}"
       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition-colors
              {{ request()->routeIs('admin.quotations.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
        Quotations
    </a>

    <a href="{{ route('admin.invoices.index') }}"
       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition-colors
              {{ request()->routeIs('admin.invoices.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
        Invoices
    </a>

    <a href="{{ route('admin.payments.index') }}"
       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition-colors
              {{ request()->routeIs('admin.payments.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
        Payments
    </a>

    <!-- Operations -->
    <div class="pt-5 pb-1.5 px-4 text-xs uppercase tracking-wider text-gray-500 font-bold">
        Operations
    </div>

    <a href="{{ route('admin.event-types.index') }}"
       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition-colors
              {{ request()->routeIs('admin.event-types.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
        Event Types
    </a>

    <a href="{{ route('admin.packages.index') }}"
       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition-colors
              {{ request()->routeIs('admin.packages.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
        Packages
    </a>

    <a href="{{ route('admin.services.index') }}"
       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition-colors
              {{ request()->routeIs('admin.services.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
        Services
    </a>

    <a href="{{ route('admin.inventory.items.index') }}"
       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition-colors
              {{ request()->routeIs('admin.inventory.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
        Inventory
    </a>

    <!-- Website Content -->
    <div class="pt-5 pb-1.5 px-4 text-xs uppercase tracking-wider text-gray-500 font-bold">
        Website Content
    </div>

    <a href="{{ route('admin.gallery.index') }}"
       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition-colors
              {{ request()->routeIs('admin.gallery.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
        Gallery
    </a>

    <a href="{{ route('admin.testimonials.index') }}"
       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition-colors
              {{ request()->routeIs('admin.testimonials.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
        Testimonials
    </a>

    <a href="{{ route('admin.faqs.index') }}"
       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition-colors
              {{ request()->routeIs('admin.faqs.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
        FAQs
    </a>

</nav>

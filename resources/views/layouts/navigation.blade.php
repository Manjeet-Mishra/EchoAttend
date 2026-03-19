{{-- resources/views/layouts/navigation.blade.php --}}

@php
    $user = Auth::user();
    $isAdmin = $user?->role === 'admin';
    $isManager = $user?->role === 'manager';
    $isAccountant = $user?->role === 'accountant';
@endphp

<nav x-data="{ open: false }"
     class="fixed top-0 left-0 w-full bg-white border-b border-gray-200 shadow-md z-50">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Left Section -->
            <div class="flex">

                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    <x-nav-link 
                        :href="$isAdmin 
                            ? route('admin.employee.attendance.history') 
                            : ($isManager 
                                ? route('manager.attendance.history') 
                                : route('employee.attendance.history'))"
                        :active="request()->routeIs('admin.employee.attendance.history') 
                                 || request()->routeIs('employee.attendance.history') 
                                 || request()->routeIs('manager.attendance.history')">
                        Attendance History
                    </x-nav-link>

                    @if(!$isAdmin)

                        <x-nav-link :href="route('employee.leave.form')" :active="request()->routeIs('employee.leave.form')">
                            Apply Leave
                        </x-nav-link>

                        <x-nav-link :href="route('employee.leave.history')" :active="request()->routeIs('employee.leave.history')">
                            Leave History
                        </x-nav-link>

                        <x-nav-link :href="route('employee.site_history')" :active="request()->routeIs('employee.site_history')">
                            Site Visit History
                        </x-nav-link>
                        

                        <!-- ✅ Convenience Dropdown -->
                        <x-dropdown align="left" width="48">
    <x-slot name="trigger">
        <button class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-500 hover:text-gray-700 focus:outline-none transition">
            <div>Convenience</div>
            <div class="ms-1">
                <svg class="fill-current h-4 w-4" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                        clip-rule="evenodd" />
                </svg>
            </div>
        </button>
    </x-slot>

    <x-slot name="content">
        <x-dropdown-link :href="route('convenience.tour')">
            Tour
        </x-dropdown-link>

        <x-dropdown-link :href="route('convenience.local')">
            Local
        </x-dropdown-link>

        <x-dropdown-link :href="route('convenience.vehicle')">
            Vehicle
        </x-dropdown-link>

        @if(Route::has('employee.conveyance.history'))
        <x-dropdown-link 
            :href="route('employee.conveyance.history')"
            :active="request()->routeIs('employee.conveyance.history')">
            My Conveyance
        </x-dropdown-link>
        @endif
    </x-slot>
</x-dropdown>
                        @if($isAccountant)
    <x-nav-link :href="route('accountant.conveyance')" 
        :active="request()->routeIs('accountant.conveyance')">
        💰 Conveyance Approvals
    </x-nav-link>
@endif

                    @endif
                </div>
            </div>

            <!-- Right Section -->
            @auth
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-500 bg-white rounded-md hover:text-gray-700 focus:outline-none transition">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
            @endauth

            <!-- Mobile Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = !open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden bg-white border-t">

        <div class="pt-2 pb-3 space-y-1">

            <x-responsive-nav-link :href="route('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            <x-responsive-nav-link 
                :href="$isAdmin 
                    ? route('admin.employee.attendance.history') 
                    : ($isManager 
                        ? route('manager.attendance.history') 
                        : route('employee.attendance.history'))">
                Attendance History
            </x-responsive-nav-link>

            @if(!$isAdmin)

                <x-responsive-nav-link :href="route('employee.leave.form')">
                    Apply Leave
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('employee.leave.history')">
                    Leave History
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('employee.site_history')">
                    Site Visit History
                </x-responsive-nav-link>

                <!-- ✅ Mobile Convenience Expand -->
                <div x-data="{ openConvenience: false }">
                    <button @click="openConvenience = !openConvenience"
                        class="w-full flex justify-between px-4 py-2 text-sm text-gray-600 hover:bg-gray-100">
                        <span>Convenience</span>
                        <span x-text="openConvenience ? '-' : '+'"></span>
                    </button>

                    <div x-show="openConvenience" class="pl-6 space-y-1">
                        <x-responsive-nav-link :href="route('convenience.tour')">
                            Tour
                        </x-responsive-nav-link>

                        <x-responsive-nav-link :href="route('convenience.local')">
                            Local
                        </x-responsive-nav-link>

                        <x-responsive-nav-link :href="route('convenience.vehicle')">
                            Vehicle
                        </x-responsive-nav-link>
                    </div>
                </div>
                @if($isAccountant)
    <x-nav-link :href="route('accountant.conveyance')" 
        :active="request()->routeIs('accountant.conveyance')">
        💰 Conveyance Approvals
    </x-nav-link>
@endif

            @endif
        </div>
    </div>
</nav>
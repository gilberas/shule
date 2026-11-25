{{-- SchoolMentor Topbar --}}
<header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-[#E9E9EF] bg-white/95 px-4 backdrop-blur-md sm:px-6">
    <div class="flex items-center gap-3">
        {{-- Mobile Hamburger --}}
        <button @click="sidebarOpen = !sidebarOpen" class="rounded-lg p-2 text-[#858795] hover:bg-[#F5F5F8] hover:text-[#252633] lg:hidden">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
        </button>

        {{-- School/Page Title or Breadcrumb --}}
        <div class="hidden md:flex items-center gap-2">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#792B91]">Tanzania SMS</span>
            <span class="text-[#858795]">&bull;</span>
            <span class="text-xs font-medium text-[#858795]">{{ now()->format('l, d F Y') }}</span>
        </div>
    </div>

    {{-- Search Bar (matching screenshot layout with search icon) --}}
    <div class="flex-1 max-w-md mx-4">
        <div class="relative">
            <input type="text"
                   placeholder="Search..."
                   class="w-full rounded-lg border border-[#E9E9EF] bg-[#F5F5F8] py-1.5 pl-4 pr-10 text-sm text-[#252633] placeholder:text-[#858795] focus:border-[#792B91] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#792B91]/15 transition-all">
            <button class="absolute right-3 top-1/2 -translate-y-1/2 text-[#858795] hover:text-[#792B91]">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
            </button>
        </div>
    </div>

    {{-- Right Actions (Messages, Notifications, Profile) --}}
    <div class="flex items-center gap-2 sm:gap-3">
        {{-- Messages / Chat Icon --}}
        <a href="{{ route('admin.messages') }}"
           class="relative rounded-lg p-2 text-[#858795] hover:bg-[#F5F5F8] hover:text-[#252633] transition-colors"
           title="Messages">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a.75.75 0 0 1-.795-.935c.214-.848.513-1.637.89-2.348A7.778 7.778 0 0 1 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
            </svg>
        </a>

        {{-- Notification Bell --}}
        <button class="relative rounded-lg p-2 text-[#858795] hover:bg-[#F5F5F8] hover:text-[#252633] transition-colors" title="Notifications">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/>
            </svg>
            <span class="absolute top-1.5 right-1.5 h-2 w-2 rounded-full bg-[#F0523D] ring-2 ring-white"></span>
        </button>

        {{-- User Profile Pill --}}
        <a href="{{ route('profile') }}" class="flex items-center gap-2 rounded-lg p-1 hover:bg-[#F5F5F8] transition-colors">
            <div class="grid h-8 w-8 place-items-center rounded-full bg-gradient-to-tr from-[#792B91] to-[#397FD0] text-xs font-bold text-white shadow-sm">
                {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
            </div>
            <div class="hidden text-left sm:block">
                <span class="block text-xs font-semibold text-[#252633] truncate max-w-[120px]">{{ $user->name ?? 'Administrator' }}</span>
                <span class="block text-[10px] text-[#858795] capitalize">{{ str_replace('_', ' ', $role ?? 'admin') }}</span>
            </div>
        </a>
    </div>
</header>

<div class="space-y-6">

    {{-- Toast / Alert Notification --}}
    @if ($successMessage)
        <div x-data="{ show: true }" x-show="show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="flex items-center justify-between p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center text-emerald-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold">{{ $successMessage }}</p>
                    <p class="text-xs text-emerald-600">Student records have been refreshed automatically.</p>
                </div>
            </div>
            <button wire:click="dismissAlert" class="text-emerald-500 hover:text-emerald-700 p-1.5 rounded-lg hover:bg-emerald-100 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif

    {{-- SchoolMentor Metric Cards Row --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Total Students --}}
        <div class="relative overflow-hidden rounded-2xl bg-white p-5 border border-[#E9E9EF] shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-[#858795] uppercase tracking-wider">Total Enrolled</p>
                    <h3 class="text-2xl font-bold text-[#252633] mt-1">{{ number_format($stats['total']) }}</h3>
                    <p class="text-xs text-[#858795] mt-1">All registered students</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-purple-50 text-[#792B91] flex items-center justify-center shadow-inner">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-[#F5F5F8] flex items-center justify-between text-xs">
                <span class="text-[#858795]">Directory status</span>
                <span class="font-medium text-[#792B91]">Active curriculum</span>
            </div>
        </div>

        {{-- Active Students --}}
        <div class="relative overflow-hidden rounded-2xl bg-white p-5 border border-[#E9E9EF] shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-[#858795] uppercase tracking-wider">Active Students</p>
                    <h3 class="text-2xl font-bold text-[#252633] mt-1">{{ number_format($stats['active']) }}</h3>
                    <p class="text-xs text-[#858795] mt-1">
                        {{ $stats['total'] > 0 ? round(($stats['active'] / $stats['total']) * 100) : 0 }}% active enrollment
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-teal-50 text-[#169F99] flex items-center justify-center shadow-inner">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-[#F5F5F8] flex items-center justify-between text-xs">
                <span class="text-[#858795]">Daily roll call</span>
                <span class="inline-flex items-center gap-1 font-medium text-emerald-600">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Present
                </span>
            </div>
        </div>

        {{-- Inactive / On Leave --}}
        <div class="relative overflow-hidden rounded-2xl bg-white p-5 border border-[#E9E9EF] shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-[#858795] uppercase tracking-wider">Inactive / Leave</p>
                    <h3 class="text-2xl font-bold text-[#252633] mt-1">{{ number_format($stats['inactive']) }}</h3>
                    <p class="text-xs text-[#858795] mt-1">Transferred or on leave</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-coral-50 bg-[#F0523D]/10 text-[#F0523D] flex items-center justify-center shadow-inner">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-[#F5F5F8] flex items-center justify-between text-xs">
                <span class="text-[#858795]">Follow-up needed</span>
                <span class="font-medium text-[#F0523D]">{{ $stats['inactive'] }} records</span>
            </div>
        </div>

        {{-- Alumni / Graduated --}}
        <div class="relative overflow-hidden rounded-2xl bg-white p-5 border border-[#E9E9EF] shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-[#858795] uppercase tracking-wider">Graduated Alumni</p>
                    <h3 class="text-2xl font-bold text-[#252633] mt-1">{{ number_format($stats['graduated']) }}</h3>
                    <p class="text-xs text-[#858795] mt-1">Completed certificate</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#397FD0] flex items-center justify-center shadow-inner">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-[#F5F5F8] flex items-center justify-between text-xs">
                <span class="text-[#858795]">Alumni archive</span>
                <span class="font-medium text-[#397FD0]">Preserved</span>
            </div>
        </div>
    </div>

    {{-- Filter, Search & Actions Bar --}}
    <div class="rounded-2xl bg-white p-4 border border-[#E9E9EF] shadow-sm space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            {{-- Search & Dropdown Filters --}}
            <div class="flex flex-wrap items-center gap-3 flex-1">
                {{-- Search Box --}}
                <div class="relative flex-1 min-w-[240px]">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#858795]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input
                        type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Search student, admission no, parent..."
                        class="w-full pl-10 pr-9 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] placeholder-[#858795] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                    >
                    @if ($search)
                        <button
                            wire:click="$set('search', '')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#858795] hover:text-[#252633]"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    @endif
                </div>

                {{-- Class Level Filter --}}
                <div class="w-full sm:w-auto">
                    <select
                        wire:model.live="filterClassLevel"
                        class="w-full sm:w-auto px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                    >
                        <option value="">All Class Levels</option>
                        @foreach ($classLevels as $level)
                            <option value="{{ $level->id }}">{{ $level->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Stream Filter --}}
                <div class="w-full sm:w-auto">
                    <select
                        wire:model.live="filterStream"
                        class="w-full sm:w-auto px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                    >
                        <option value="">All Streams</option>
                        @foreach ($streams as $stream)
                            <option value="{{ $stream->id }}">{{ $stream->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Status Filter --}}
                <div class="w-full sm:w-auto">
                    <select
                        wire:model.live="filterStatus"
                        class="w-full sm:w-auto px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                    >
                        <option value="">All Statuses</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="graduated">Graduated</option>
                    </select>
                </div>

                @if ($search || $filterClassLevel || $filterStream || $filterStatus)
                    <button
                        wire:click="clearFilters"
                        class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-[#F0523D] bg-red-50 hover:bg-red-100 rounded-lg transition-colors"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Clear Filters
                    </button>
                @endif
            </div>

            {{-- Actions: Export & Enroll --}}
            <div class="flex items-center gap-3">
                <a
                    href="{{ route('admin.reports.pdf.student-register') }}"
                    target="_blank"
                    class="inline-flex items-center gap-2 px-3.5 py-2.5 bg-[#F5F5F8] hover:bg-[#E9E9EF] border border-[#E9E9EF] rounded-xl text-sm font-medium text-[#252633] transition-colors"
                    title="Export Student Register (PDF)"
                >
                    <svg class="w-4 h-4 text-[#792B91]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Register PDF</span>
                </a>

                <button
                    wire:click="openCreateModal"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-medium text-sm text-white bg-gradient-to-r from-[#792B91] to-[#397FD0] hover:opacity-95 shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-[#792B91]/30 cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Enroll Student</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Students Table Container --}}
    <div class="rounded-2xl bg-white border border-[#E9E9EF] shadow-sm overflow-hidden">
        {{-- Table Card Header --}}
        <div class="px-6 py-4 border-b border-[#E9E9EF] flex items-center justify-between bg-white">
            <div class="flex items-center gap-3">
                <span class="w-2.5 h-6 rounded-full bg-gradient-to-b from-[#792B91] to-[#397FD0]"></span>
                <h3 class="font-semibold text-[#252633] text-base">Student Directory</h3>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#792B91]/10 text-[#792B91]">
                    {{ count($students) }} {{ Str::plural('student', count($students)) }}
                </span>
            </div>
            <div class="text-xs text-[#858795]">
                Academic Year {{ now()->year }}
            </div>
        </div>

        {{-- Table Grid --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F9FAFB] border-b border-[#E9E9EF]">
                        <th class="px-6 py-3.5 text-xs font-semibold text-[#858795] uppercase tracking-wider">Student Details</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-[#858795] uppercase tracking-wider">Class & Stream</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-[#858795] uppercase tracking-wider">Guardian Info</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-[#858795] uppercase tracking-wider">Enrollment Date</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-[#858795] uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-[#858795] uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E9E9EF]">
                    @forelse ($students as $student)
                        @php
                            $fullName = trim($student->first_name . ' ' . $student->last_name);
                            $initials = strtoupper(substr($student->first_name ?? 'S', 0, 1) . substr($student->last_name ?? '', 0, 1));
                        @endphp
                        <tr class="hover:bg-[#F9FAFB]/75 transition-colors">
                            {{-- Student Profile --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#792B91]/10 via-[#397FD0]/10 to-purple-50 text-[#792B91] border border-[#792B91]/20 flex items-center justify-center font-bold text-xs tracking-wider flex-shrink-0">
                                        {{ $initials }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-sm text-[#252633] truncate">{{ $fullName }}</p>
                                        <div class="flex items-center gap-2 text-xs text-[#858795] mt-0.5">
                                            <span class="font-mono text-purple-700 bg-purple-50 px-1.5 py-0.5 rounded text-[11px] font-semibold">
                                                {{ $student->admission_number ?? ('STD-' . $student->id) }}
                                            </span>
                                            <span class="truncate">{{ $student->email }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Class & Stream --}}
                            <td class="px-6 py-4">
                                <div class="space-y-1">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium bg-[#F5F5F8] text-[#252633] border border-[#E9E9EF]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#792B91]"></span>
                                        {{ $student->classLevel ? $student->classLevel->name : 'Unassigned' }}
                                    </span>
                                    @if ($student->stream)
                                        <p class="text-xs text-[#858795] pl-1 font-medium">Stream {{ $student->stream->name }}</p>
                                    @endif
                                </div>
                            </td>

                            {{-- Guardian Info --}}
                            <td class="px-6 py-4">
                                <div class="text-sm">
                                    <p class="font-medium text-[#252633]">{{ $student->parent_name ?: 'None specified' }}</p>
                                    @if ($student->parent_contact)
                                        <p class="text-xs text-[#858795] flex items-center gap-1 mt-0.5">
                                            <svg class="w-3.5 h-3.5 text-[#169F99]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                            </svg>
                                            <span>{{ $student->parent_contact }}</span>
                                        </p>
                                    @endif
                                </div>
                            </td>

                            {{-- Enrollment Date --}}
                            <td class="px-6 py-4 text-sm text-[#252633]">
                                <div>
                                    <p class="font-medium">
                                        {{ $student->enrollment_date ? \Carbon\Carbon::parse($student->enrollment_date)->format('d M Y') : 'N/A' }}
                                    </p>
                                    <p class="text-xs text-[#858795]">{{ $student->academicYear ? $student->academicYear->name : '' }}</p>
                                </div>
                            </td>

                            {{-- Status Badge --}}
                            <td class="px-6 py-4">
                                @if ($student->status === 'active')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Active
                                    </span>
                                @elseif ($student->status === 'inactive')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                        Inactive
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                                        Graduated
                                    </span>
                                @endif
                            </td>

                            {{-- Actions Column --}}
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    {{-- View Profile --}}
                                    <button
                                        wire:click="viewStudent({{ $student->id }})"
                                        class="p-2 rounded-lg text-[#858795] hover:text-[#792B91] hover:bg-purple-50 transition-colors"
                                        title="View Profile"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>

                                    {{-- Edit --}}
                                    <button
                                        wire:click="editStudent({{ $student->id }})"
                                        class="p-2 rounded-lg text-[#858795] hover:text-[#397FD0] hover:bg-blue-50 transition-colors"
                                        title="Edit Student"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>

                                    {{-- Delete --}}
                                    <button
                                        wire:click="confirmDelete({{ $student->id }})"
                                        class="p-2 rounded-lg text-[#858795] hover:text-[#F0523D] hover:bg-red-50 transition-colors"
                                        title="Delete Student"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="max-w-sm mx-auto text-center space-y-3">
                                    <div class="w-14 h-14 mx-auto rounded-2xl bg-purple-50 text-[#792B91] flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                        </svg>
                                    </div>
                                    <h4 class="font-semibold text-base text-[#252633]">No students found</h4>
                                    <p class="text-sm text-[#858795]">
                                        @if ($search || $filterClassLevel || $filterStream || $filterStatus)
                                            No students matched your active filter criteria. Try clearing filters or refining search terms.
                                        @else
                                            Get started by enrolling the first student into this school directory.
                                        @endif
                                    </p>
                                    @if ($search || $filterClassLevel || $filterStream || $filterStatus)
                                        <button
                                            wire:click="clearFilters"
                                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold bg-[#F5F5F8] text-[#252633] hover:bg-[#E9E9EF] transition-colors"
                                        >
                                            Reset Filters
                                        </button>
                                    @else
                                        <button
                                            wire:click="openCreateModal"
                                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold text-white bg-gradient-to-r from-[#792B91] to-[#397FD0] shadow-sm hover:opacity-95 transition-opacity"
                                        >
                                            + Enroll First Student
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL 1: Enroll New Student Modal --}}
    @if ($showCreateModal)
        <div class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl max-w-2xl w-full border border-[#E9E9EF] shadow-2xl overflow-hidden my-8" @click.outside="$wire.closeModal()">
                {{-- Modal Header Bar --}}
                <div class="h-1.5 w-full bg-gradient-to-r from-[#792B91] via-[#4B38A8] to-[#397FD0]"></div>
                <div class="px-6 py-5 border-b border-[#E9E9EF] flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-[#252633]">Enroll New Student</h3>
                        <p class="text-xs text-[#858795] mt-0.5">Register a student and place them into the active curriculum</p>
                    </div>
                    <button wire:click="closeModal" class="p-2 rounded-xl text-[#858795] hover:text-[#252633] hover:bg-[#F5F5F8] transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Form Body --}}
                <form wire:submit="store" class="p-6 space-y-6">
                    {{-- Section 1: Personal Details --}}
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <span class="w-1.5 h-4 rounded-full bg-[#792B91]"></span>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-[#252633]">Personal Details</h4>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">First Name <span class="text-[#F0523D]">*</span></label>
                                <input
                                    type="text"
                                    wire:model="firstName"
                                    placeholder="e.g. Baraka"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                    required
                                >
                                @error('firstName') <p class="text-xs text-[#F0523D] mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Last Name <span class="text-[#F0523D]">*</span></label>
                                <input
                                    type="text"
                                    wire:model="lastName"
                                    placeholder="e.g. Mushi"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                    required
                                >
                                @error('lastName') <p class="text-xs text-[#F0523D] mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Student Email <span class="text-[#F0523D]">*</span></label>
                                <input
                                    type="email"
                                    wire:model="email"
                                    placeholder="student@school.tz"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                    required
                                >
                                @error('email') <p class="text-xs text-[#F0523D] mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Admission Number</label>
                                <input
                                    type="text"
                                    wire:model="admissionNumber"
                                    placeholder="Auto-generated if left blank"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] font-mono focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                >
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Date of Birth</label>
                                <input
                                    type="date"
                                    wire:model="dateOfBirth"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                >
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Residential Address</label>
                                <input
                                    type="text"
                                    wire:model="address"
                                    placeholder="e.g. Kinondoni, Dar es Salaam"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                >
                            </div>
                        </div>
                    </div>

                    {{-- Section 2: Academic Placement --}}
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <span class="w-1.5 h-4 rounded-full bg-[#397FD0]"></span>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-[#252633]">Academic Placement</h4>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Class Level <span class="text-[#F0523D]">*</span></label>
                                <select
                                    wire:model="classLevelId"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                    required
                                >
                                    <option value="">Select Class Level</option>
                                    @foreach ($classLevels as $level)
                                        <option value="{{ $level->id }}">{{ $level->name }}</option>
                                    @endforeach
                                </select>
                                @error('classLevelId') <p class="text-xs text-[#F0523D] mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Stream <span class="text-[#F0523D]">*</span></label>
                                <select
                                    wire:model="streamId"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                    required
                                >
                                    <option value="">Select Stream</option>
                                    @foreach ($streams as $stream)
                                        <option value="{{ $stream->id }}">{{ $stream->name }}</option>
                                    @endforeach
                                </select>
                                @error('streamId') <p class="text-xs text-[#F0523D] mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Academic Year <span class="text-[#F0523D]">*</span></label>
                                <select
                                    wire:model="academicYearId"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                    required
                                >
                                    <option value="">Select Academic Year</option>
                                    @foreach ($academicYears as $year)
                                        <option value="{{ $year->id }}">{{ $year->name }}</option>
                                    @endforeach
                                </select>
                                @error('academicYearId') <p class="text-xs text-[#F0523D] mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Enrollment Status</label>
                                <select
                                    wire:model="status"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                >
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="graduated">Graduated</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Enrollment Date <span class="text-[#F0523D]">*</span></label>
                                <input
                                    type="date"
                                    wire:model="enrollmentDate"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                    required
                                >
                                @error('enrollmentDate') <p class="text-xs text-[#F0523D] mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Section 3: Guardian Details --}}
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <span class="w-1.5 h-4 rounded-full bg-[#169F99]"></span>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-[#252633]">Parent / Guardian Information</h4>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Parent / Guardian Full Name <span class="text-[#F0523D]">*</span></label>
                                <input
                                    type="text"
                                    wire:model="parentName"
                                    placeholder="e.g. Juma Mushi"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                    required
                                >
                                @error('parentName') <p class="text-xs text-[#F0523D] mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Contact Phone Number <span class="text-[#F0523D]">*</span></label>
                                <input
                                    type="text"
                                    wire:model="parentContact"
                                    placeholder="e.g. +255 712 345 678"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                    required
                                >
                                @error('parentContact') <p class="text-xs text-[#F0523D] mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Modal Footer --}}
                    <div class="pt-4 border-t border-[#E9E9EF] flex items-center justify-end gap-3">
                        <button
                            type="button"
                            wire:click="closeModal"
                            class="px-4 py-2.5 rounded-xl border border-[#E9E9EF] text-sm font-medium text-[#858795] hover:text-[#252633] hover:bg-[#F5F5F8] transition-colors"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-medium text-sm text-white bg-gradient-to-r from-[#792B91] to-[#397FD0] hover:opacity-95 shadow-sm transition-opacity"
                        >
                            <span wire:loading.remove wire:target="store">Confirm & Enroll Student</span>
                            <span wire:loading wire:target="store">Enrolling Student...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- MODAL 2: Edit Student Modal --}}
    @if ($showEditModal)
        <div class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl max-w-2xl w-full border border-[#E9E9EF] shadow-2xl overflow-hidden my-8" @click.outside="$wire.closeModal()">
                {{-- Header --}}
                <div class="h-1.5 w-full bg-gradient-to-r from-[#397FD0] to-[#792B91]"></div>
                <div class="px-6 py-5 border-b border-[#E9E9EF] flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-[#252633]">Edit Student Record</h3>
                        <p class="text-xs text-[#858795] mt-0.5">Update personal details or academic placement</p>
                    </div>
                    <button wire:click="closeModal" class="p-2 rounded-xl text-[#858795] hover:text-[#252633] hover:bg-[#F5F5F8] transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form wire:submit="update" class="p-6 space-y-6">
                    {{-- Personal --}}
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <span class="w-1.5 h-4 rounded-full bg-[#397FD0]"></span>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-[#252633]">Personal Details</h4>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">First Name <span class="text-[#F0523D]">*</span></label>
                                <input
                                    type="text"
                                    wire:model="editFirstName"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                    required
                                >
                                @error('editFirstName') <p class="text-xs text-[#F0523D] mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Last Name <span class="text-[#F0523D]">*</span></label>
                                <input
                                    type="text"
                                    wire:model="editLastName"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                    required
                                >
                                @error('editLastName') <p class="text-xs text-[#F0523D] mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Student Email <span class="text-[#F0523D]">*</span></label>
                                <input
                                    type="email"
                                    wire:model="editEmail"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                    required
                                >
                                @error('editEmail') <p class="text-xs text-[#F0523D] mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Admission Number</label>
                                <input
                                    type="text"
                                    wire:model="editAdmissionNumber"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] font-mono focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                >
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Date of Birth</label>
                                <input
                                    type="date"
                                    wire:model="editDateOfBirth"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                >
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Residential Address</label>
                                <input
                                    type="text"
                                    wire:model="editAddress"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                >
                            </div>
                        </div>
                    </div>

                    {{-- Academic Placement --}}
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <span class="w-1.5 h-4 rounded-full bg-[#792B91]"></span>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-[#252633]">Academic Placement</h4>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Class Level <span class="text-[#F0523D]">*</span></label>
                                <select
                                    wire:model="editClassLevelId"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                    required
                                >
                                    <option value="">Select Class Level</option>
                                    @foreach ($classLevels as $level)
                                        <option value="{{ $level->id }}">{{ $level->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Stream <span class="text-[#F0523D]">*</span></label>
                                <select
                                    wire:model="editStreamId"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                    required
                                >
                                    <option value="">Select Stream</option>
                                    @foreach ($streams as $stream)
                                        <option value="{{ $stream->id }}">{{ $stream->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Academic Year <span class="text-[#F0523D]">*</span></label>
                                <select
                                    wire:model="editAcademicYearId"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                    required
                                >
                                    <option value="">Select Academic Year</option>
                                    @foreach ($academicYears as $year)
                                        <option value="{{ $year->id }}">{{ $year->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Status</label>
                                <select
                                    wire:model="editStatus"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                >
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="graduated">Graduated</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Enrollment Date</label>
                                <input
                                    type="date"
                                    wire:model="editEnrollmentDate"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                >
                            </div>
                        </div>
                    </div>

                    {{-- Guardian --}}
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <span class="w-1.5 h-4 rounded-full bg-[#169F99]"></span>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-[#252633]">Parent / Guardian Information</h4>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Guardian Name <span class="text-[#F0523D]">*</span></label>
                                <input
                                    type="text"
                                    wire:model="editParentName"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                    required
                                >
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#252633] mb-1.5">Guardian Contact <span class="text-[#F0523D]">*</span></label>
                                <input
                                    type="text"
                                    wire:model="editParentContact"
                                    class="w-full px-3.5 py-2.5 bg-[#F5F5F8] border border-[#E9E9EF] rounded-xl text-sm text-[#252633] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 focus:border-[#792B91] transition-all"
                                    required
                                >
                            </div>
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="pt-4 border-t border-[#E9E9EF] flex items-center justify-end gap-3">
                        <button
                            type="button"
                            wire:click="closeModal"
                            class="px-4 py-2.5 rounded-xl border border-[#E9E9EF] text-sm font-medium text-[#858795] hover:text-[#252633] hover:bg-[#F5F5F8] transition-colors"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-medium text-sm text-white bg-gradient-to-r from-[#792B91] to-[#397FD0] hover:opacity-95 shadow-sm transition-opacity"
                        >
                            <span wire:loading.remove wire:target="update">Update Record</span>
                            <span wire:loading wire:target="update">Saving Changes...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- MODAL 3: View Student Profile Drawer/Modal --}}
    @if ($showViewModal && $viewingStudent)
        @php
            $viewFullName = trim($viewingStudent->first_name . ' ' . $viewingStudent->last_name);
            $viewInitials = strtoupper(substr($viewingStudent->first_name ?? 'S', 0, 1) . substr($viewingStudent->last_name ?? '', 0, 1));
        @endphp
        <div class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl max-w-lg w-full border border-[#E9E9EF] shadow-2xl overflow-hidden my-8" @click.outside="$wire.closeModal()">
                {{-- Header with Gradient Banner --}}
                <div class="relative bg-gradient-to-r from-[#792B91] to-[#397FD0] p-6 text-white">
                    <button wire:click="closeModal" class="absolute top-4 right-4 p-1.5 rounded-lg bg-white/20 hover:bg-white/30 text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-2xl bg-white text-[#792B91] font-bold text-xl flex items-center justify-center shadow-md">
                            {{ $viewInitials }}
                        </div>
                        <div>
                            <h3 class="text-xl font-bold">{{ $viewFullName }}</h3>
                            <p class="text-xs text-white/80 font-mono mt-0.5">{{ $viewingStudent->admission_number ?? ('STD-' . $viewingStudent->id) }}</p>
                            <div class="mt-2">
                                @if ($viewingStudent->status === 'active')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-200 border border-emerald-400/30">
                                        Active Student
                                    </span>
                                @elseif ($viewingStudent->status === 'inactive')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-500/20 text-red-200 border border-red-400/30">
                                        Inactive
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-500/20 text-purple-200 border border-purple-400/30">
                                        Graduated
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Profile Details Grid --}}
                <div class="p-6 space-y-5">
                    {{-- Academic Info --}}
                    <div>
                        <h4 class="text-xs font-bold text-[#858795] uppercase tracking-wider mb-2.5">Academic Placement</h4>
                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div class="p-3 bg-[#F5F5F8] rounded-xl border border-[#E9E9EF]">
                                <p class="text-xs text-[#858795]">Class Level</p>
                                <p class="font-semibold text-[#252633] mt-0.5">{{ $viewingStudent->classLevel ? $viewingStudent->classLevel->name : 'N/A' }}</p>
                            </div>
                            <div class="p-3 bg-[#F5F5F8] rounded-xl border border-[#E9E9EF]">
                                <p class="text-xs text-[#858795]">Stream</p>
                                <p class="font-semibold text-[#252633] mt-0.5">{{ $viewingStudent->stream ? $viewingStudent->stream->name : 'N/A' }}</p>
                            </div>
                            <div class="p-3 bg-[#F5F5F8] rounded-xl border border-[#E9E9EF]">
                                <p class="text-xs text-[#858795]">Academic Year</p>
                                <p class="font-semibold text-[#252633] mt-0.5">{{ $viewingStudent->academicYear ? $viewingStudent->academicYear->name : 'N/A' }}</p>
                            </div>
                            <div class="p-3 bg-[#F5F5F8] rounded-xl border border-[#E9E9EF]">
                                <p class="text-xs text-[#858795]">Enrolled Date</p>
                                <p class="font-semibold text-[#252633] mt-0.5">
                                    {{ $viewingStudent->enrollment_date ? \Carbon\Carbon::parse($viewingStudent->enrollment_date)->format('d M Y') : 'N/A' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Contact & Personal --}}
                    <div>
                        <h4 class="text-xs font-bold text-[#858795] uppercase tracking-wider mb-2.5">Contact & Guardian</h4>
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center justify-between p-3 bg-[#F5F5F8] rounded-xl border border-[#E9E9EF]">
                                <span class="text-xs text-[#858795]">Email</span>
                                <span class="font-medium text-[#252633]">{{ $viewingStudent->email }}</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-[#F5F5F8] rounded-xl border border-[#E9E9EF]">
                                <span class="text-xs text-[#858795]">Guardian</span>
                                <span class="font-medium text-[#252633]">{{ $viewingStudent->parent_name ?: 'N/A' }}</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-[#F5F5F8] rounded-xl border border-[#E9E9EF]">
                                <span class="text-xs text-[#858795]">Guardian Phone</span>
                                <span class="font-medium text-[#169F99]">{{ $viewingStudent->parent_contact ?: 'N/A' }}</span>
                            </div>
                            @if ($viewingStudent->address)
                                <div class="flex items-center justify-between p-3 bg-[#F5F5F8] rounded-xl border border-[#E9E9EF]">
                                    <span class="text-xs text-[#858795]">Address</span>
                                    <span class="font-medium text-[#252633]">{{ $viewingStudent->address }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Quick Action Links --}}
                    <div class="pt-3 border-t border-[#E9E9EF] flex items-center justify-between gap-3">
                        <button
                            type="button"
                            wire:click="editStudent({{ $viewingStudent->id }})"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold text-[#792B91] bg-purple-50 hover:bg-purple-100 transition-colors"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Edit Profile
                        </button>

                        <button
                            type="button"
                            wire:click="closeModal"
                            class="px-4 py-2 rounded-xl text-xs font-medium text-[#858795] hover:text-[#252633] bg-[#F5F5F8] hover:bg-[#E9E9EF] transition-colors"
                        >
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL 4: Delete Confirmation Modal --}}
    @if ($showDeleteModal)
        <div class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-md w-full border border-[#E9E9EF] shadow-2xl p-6 text-center space-y-4" @click.outside="$wire.closeModal()">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-red-50 text-[#F0523D] flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-[#252633]">Delete Student Record?</h3>
                    <p class="text-xs text-[#858795] mt-1.5 leading-relaxed">
                        Are you sure you want to delete this student record? This action will remove their profile and associated class assignments.
                    </p>
                </div>
                <div class="pt-2 flex items-center justify-center gap-3">
                    <button
                        wire:click="closeModal"
                        class="px-4 py-2.5 rounded-xl border border-[#E9E9EF] text-sm font-medium text-[#858795] hover:text-[#252633] hover:bg-[#F5F5F8] transition-colors"
                    >
                        Cancel
                    </button>
                    <button
                        wire:click="deleteConfirmed"
                        class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-[#F0523D] hover:bg-red-700 shadow-sm transition-colors"
                    >
                        Yes, Delete Student
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>

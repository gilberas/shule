@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header Banner / Welcome --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center rounded-md bg-[#792B91]/10 px-2.5 py-0.5 text-xs font-semibold text-[#792B91]">
                    Teacher Workspace
                </span>
                <span class="text-xs text-[#858795]">• {{ now()->format('l, d F Y') }}</span>
            </div>
            <h1 class="mt-1 font-display text-2xl font-bold tracking-tight text-[#252633]">
                Welcome back, {{ $user->name }}
            </h1>
            <p class="mt-0.5 text-xs text-[#858795]">
                Here is an overview of your assigned classes, attendance records, and upcoming academic tasks.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('teacher.attendance') }}" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#792B91] to-[#397FD0] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:opacity-95">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                Mark Attendance
            </a>
            <a href="{{ route('teacher.marks') }}" class="inline-flex items-center gap-2 rounded-xl border border-[#E9E9EF] bg-white px-4 py-2 text-xs font-semibold text-[#252633] shadow-xs transition hover:bg-[#F5F5F8]">
                <svg class="h-4 w-4 text-[#858795]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/>
                </svg>
                Enter Marks
            </a>
        </div>
    </div>

    {{-- Top 4 Metric Wave Cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        {{-- Card 1: Streams --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#792B91] to-[#59247A] p-5 text-white shadow-sm">
            <div class="absolute -right-4 -bottom-4 h-24 w-24 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-white/80">Assigned Streams</p>
                    <h3 class="mt-2 text-3xl font-extrabold tracking-tight">{{ $streams->count() }}</h3>
                    <p class="mt-1 text-[11px] text-white/70">Across {{ $streams->pluck('class_level_id')->unique()->count() }} class levels</p>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-white/15 backdrop-blur-md">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-[11px] text-white/80 border-t border-white/10 pt-2.5">
                <span>Active this term</span>
                <span class="font-semibold text-white">Active</span>
            </div>
        </div>

        {{-- Card 2: Subjects --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#F0523D] to-[#DE3F2B] p-5 text-white shadow-sm">
            <div class="absolute -right-4 -bottom-4 h-24 w-24 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-white/80">Teaching Subjects</p>
                    <h3 class="mt-2 text-3xl font-extrabold tracking-tight">{{ count($subjectNames) }}</h3>
                    <p class="mt-1 text-[11px] text-white/70">{{ implode(', ', array_slice($subjectNames, 0, 2)) ?: 'None assigned' }}</p>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-white/15 backdrop-blur-md">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-[11px] text-white/80 border-t border-white/10 pt-2.5">
                <span>Curriculum aligned</span>
                <span class="font-semibold text-white">NECTA / TSMS</span>
            </div>
        </div>

        {{-- Card 3: Total Students --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#169F99] to-[#0E7772] p-5 text-white shadow-sm">
            <div class="absolute -right-4 -bottom-4 h-24 w-24 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-white/80">Students Taught</p>
                    <h3 class="mt-2 text-3xl font-extrabold tracking-tight">{{ number_format($totalStudents) }}</h3>
                    <p class="mt-1 text-[11px] text-white/70">Across all assigned streams</p>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-white/15 backdrop-blur-md">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-[11px] text-white/80 border-t border-white/10 pt-2.5">
                <span>Roster status</span>
                <span class="font-semibold text-white">Up to date</span>
            </div>
        </div>

        {{-- Card 4: Today Attendance & Pending Tasks --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#269FC1] to-[#1D829E] p-5 text-white shadow-sm">
            <div class="absolute -right-4 -bottom-4 h-24 w-24 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-white/80">Pending Exams</p>
                    <h3 class="mt-2 text-3xl font-extrabold tracking-tight">{{ $pendingExams }}</h3>
                    <p class="mt-1 text-[11px] text-white/70">{{ $todayAttendance > 0 ? '✓ Attendance submitted' : 'Pending attendance entry' }}</p>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-white/15 backdrop-blur-md">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .407.16.785.42 1.066.27.288.647.466 1.066.466.42 0 .796-.178 1.066-.466.26-.28.42-.659.42-1.066 0-.231-.035-.454-.1-.664M6.75 7.5h10.5M6.75 12h10.5m-10.5 4.5h10.5"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-[11px] text-white/80 border-t border-white/10 pt-2.5">
                <span>Grading status</span>
                <span class="font-semibold text-white">{{ $pendingExams > 0 ? 'Action Needed' : 'Completed' }}</span>
            </div>
        </div>
    </div>

    {{-- Middle Row: Attendance Trend Chart & Quick Schedule --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Chart --}}
        <div class="rounded-2xl border border-[#E9E9EF] bg-white p-5 shadow-xs lg:col-span-2">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-display text-base font-bold text-[#252633]">My Class Attendance Trend (30 Days)</h3>
                    <p class="mt-0.5 text-xs text-[#858795]">Daily average attendance percentage across all your assigned streams</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="flex items-center gap-1.5 text-xs font-medium text-[#792B91]">
                        <span class="h-2 w-2 rounded-full bg-[#792B91]"></span> Attendance %
                    </span>
                </div>
            </div>
            <div class="mt-5 h-64">
                <canvas id="teacherAttendanceChart"></canvas>
            </div>
        </div>

        {{-- Today Schedule / Quick Actions --}}
        <div class="rounded-2xl border border-[#E9E9EF] bg-white p-5 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <h3 class="font-display text-base font-bold text-[#252633]">Quick Actions</h3>
                    <span class="rounded-full bg-[#792B91]/10 px-2.5 py-0.5 text-[11px] font-semibold text-[#792B91]">Fast Entry</span>
                </div>
                <p class="mt-0.5 text-xs text-[#858795]">Routine tasks for your classes today</p>

                <div class="mt-4 space-y-2.5">
                    <a href="{{ route('teacher.attendance') }}" class="group flex items-center justify-between rounded-xl border border-[#E9E9EF] p-3 transition hover:border-[#792B91] hover:bg-[#792B91]/5">
                        <div class="flex items-center gap-3">
                            <div class="grid h-10 w-10 place-items-center rounded-xl bg-[#792B91]/10 text-[#792B91] transition group-hover:bg-[#792B91] group-hover:text-white">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold text-[#252633]">Take Roll Call</h4>
                                <p class="text-[11px] text-[#858795]">Mark present, absent, or late</p>
                            </div>
                        </div>
                        <svg class="h-4 w-4 text-[#858795] transition group-hover:translate-x-1 group-hover:text-[#792B91]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
                        </svg>
                    </a>

                    <a href="{{ route('teacher.marks') }}" class="group flex items-center justify-between rounded-xl border border-[#E9E9EF] p-3 transition hover:border-[#F0523D] hover:bg-[#F0523D]/5">
                        <div class="flex items-center gap-3">
                            <div class="grid h-10 w-10 place-items-center rounded-xl bg-[#F0523D]/10 text-[#F0523D] transition group-hover:bg-[#F0523D] group-hover:text-white">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold text-[#252633]">Enter Assessment Marks</h4>
                                <p class="text-[11px] text-[#858795]">Tests, quizzes & exams</p>
                            </div>
                        </div>
                        <svg class="h-4 w-4 text-[#858795] transition group-hover:translate-x-1 group-hover:text-[#F0523D]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
                        </svg>
                    </a>

                    <a href="{{ route('teacher.timetable') }}" class="group flex items-center justify-between rounded-xl border border-[#E9E9EF] p-3 transition hover:border-[#169F99] hover:bg-[#169F99]/5">
                        <div class="flex items-center gap-3">
                            <div class="grid h-10 w-10 place-items-center rounded-xl bg-[#169F99]/10 text-[#169F99] transition group-hover:bg-[#169F99] group-hover:text-white">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold text-[#252633]">Weekly Timetable</h4>
                                <p class="text-[11px] text-[#858795]">Classrooms & periods</p>
                            </div>
                        </div>
                        <svg class="h-4 w-4 text-[#858795] transition group-hover:translate-x-1 group-hover:text-[#169F99]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="mt-4 rounded-xl bg-[#F5F5F8] p-3 text-center">
                <span class="text-[11px] font-medium text-[#858795]">Need help? Consult the Head of Department</span>
            </div>
        </div>
    </div>

    {{-- Bottom Row: Assigned Streams Table & Subject Roster --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Table --}}
        <div class="rounded-2xl border border-[#E9E9EF] bg-white shadow-xs lg:col-span-2 overflow-hidden">
            <div class="flex items-center justify-between border-b border-[#E9E9EF] px-5 py-4">
                <div>
                    <h3 class="font-display text-base font-bold text-[#252633]">My Assigned Streams</h3>
                    <p class="mt-0.5 text-xs text-[#858795]">Stream rosters and today's attendance status</p>
                </div>
                <span class="rounded-lg bg-[#F5F5F8] px-2.5 py-1 text-xs font-semibold text-[#252633]">
                    {{ $streams->count() }} Total Streams
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-[#E9E9EF] bg-[#F8F9FB] font-semibold text-[#858795]">
                            <th class="px-5 py-3">Class & Stream</th>
                            <th class="px-5 py-3">Class Level</th>
                            <th class="px-5 py-3">Enrolled Students</th>
                            <th class="px-5 py-3">Today's Status</th>
                            <th class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E9E9EF]">
                        @forelse($streams as $stream)
                            @php
                                $studentCount = \App\Models\Student::where('stream_id', $stream->id)->count();
                                $todayMarked = \App\Models\Attendance::whereDate('date', today())->where('class_level_id', $stream->class_level_id)->count() > 0;
                            @endphp
                            <tr class="transition hover:bg-[#F8F9FB]">
                                <td class="px-5 py-3.5 font-semibold text-[#252633]">
                                    <div class="flex items-center gap-2.5">
                                        <div class="grid h-8 w-8 place-items-center rounded-lg bg-[#792B91]/10 font-bold text-[#792B91]">
                                            {{ substr($stream->name, 0, 1) }}
                                        </div>
                                        <span>{{ $stream->classLevel->name ?? 'Class' }} - {{ $stream->name }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-[#858795]">{{ $stream->classLevel->name ?? 'N/A' }}</td>
                                <td class="px-5 py-3.5 font-medium text-[#252633]">{{ $studentCount }} students</td>
                                <td class="px-5 py-3.5">
                                    @if($todayMarked)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-600">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Recorded
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-600">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> Not Yet Marked
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('teacher.attendance') }}" class="inline-flex items-center gap-1 rounded-lg border border-[#E9E9EF] bg-white px-2.5 py-1 text-[11px] font-semibold text-[#792B91] shadow-xs transition hover:bg-[#792B91] hover:text-white">
                                        Take Roll
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-xs text-[#858795]">
                                    No streams currently assigned to your account.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Subjects & Curriculum Card --}}
        <div class="rounded-2xl border border-[#E9E9EF] bg-white p-5 shadow-xs">
            <h3 class="font-display text-base font-bold text-[#252633]">Assigned Subjects</h3>
            <p class="mt-0.5 text-xs text-[#858795]">Teaching curriculum for this term</p>

            <div class="mt-4 space-y-2.5">
                @forelse($subjectNames as $subj)
                    <div class="flex items-center justify-between rounded-xl border border-[#E9E9EF] p-3">
                        <div class="flex items-center gap-2.5">
                            <div class="grid h-8 w-8 place-items-center rounded-lg bg-[#397FD0]/10 font-bold text-[#397FD0]">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-[#252633]">{{ $subj }}</span>
                        </div>
                        <span class="rounded-full bg-[#169F99]/10 px-2 py-0.5 text-[10px] font-semibold text-[#169F99]">Active</span>
                    </div>
                @empty
                    <div class="rounded-xl bg-[#F5F5F8] p-4 text-center text-xs text-[#858795]">
                        No subjects mapped to your profile.
                    </div>
                @endforelse
            </div>

            <div class="mt-5 rounded-xl border border-dashed border-[#E9E9EF] p-3 text-center">
                <span class="text-[11px] text-[#858795]">Syllabus completion target: <strong class="text-[#252633]">80%</strong></span>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('teacherAttendanceChart');
        if (!ctx) return;

        const trendData = @json($attendanceTrend);
        const labels = trendData.map(d => d.date);
        const data = trendData.map(d => d.pct);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Attendance %',
                    data: data,
                    borderColor: '#792B91',
                    backgroundColor: 'rgba(121, 43, 145, 0.12)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2.5,
                    pointBackgroundColor: '#792B91',
                    pointBorderColor: '#FFFFFF',
                    pointBorderWidth: 1.5,
                    pointRadius: 3,
                    pointHoverRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#252633',
                        titleFont: { family: 'Inter', size: 11 },
                        bodyFont: { family: 'Inter', size: 11 },
                        padding: 8,
                        cornerRadius: 8
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: 'Inter', size: 10 }, color: '#858795', maxTicksLimit: 10 }
                    },
                    y: {
                        min: 0,
                        max: 100,
                        grid: { color: '#F1F1F5' },
                        ticks: {
                            font: { family: 'Inter', size: 10 },
                            color: '#858795',
                            callback: v => v + '%'
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection

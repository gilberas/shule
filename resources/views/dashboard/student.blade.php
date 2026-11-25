@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header Banner / Welcome --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center rounded-md bg-[#397FD0]/10 px-2.5 py-0.5 text-xs font-semibold text-[#397FD0]">
                    Student Portal
                </span>
                <span class="text-xs text-[#858795]">• {{ now()->format('l, d F Y') }}</span>
            </div>
            <h1 class="mt-1 font-display text-2xl font-bold tracking-tight text-[#252633]">
                Welcome, {{ $user->name }}
            </h1>
            <p class="mt-0.5 text-xs text-[#858795]">
                Track your subject marks, attendance record, and upcoming examinations.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('student.timetable') }}" class="inline-flex items-center gap-2 rounded-xl border border-[#E9E9EF] bg-white px-4 py-2 text-xs font-semibold text-[#252633] shadow-xs transition hover:bg-[#F5F5F8]">
                <svg class="h-4 w-4 text-[#858795]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>
                </svg>
                Class Timetable
            </a>
            <a href="{{ route('student.grades') }}" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#792B91] to-[#397FD0] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:opacity-95">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
                </svg>
                My Report Card
            </a>
        </div>
    </div>

    {{-- Top 4 Metric Wave Cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        {{-- Card 1: Attendance --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#792B91] to-[#59247A] p-5 text-white shadow-sm">
            <div class="absolute -right-4 -bottom-4 h-24 w-24 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-white/80">Attendance Rate</p>
                    <h3 class="mt-2 text-3xl font-extrabold tracking-tight">{{ $attendancePct }}%</h3>
                    <p class="mt-1 text-[11px] text-white/70">{{ $attendancePct >= 80 ? 'Good punctuality' : 'Improvement needed' }}</p>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-white/15 backdrop-blur-md">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-[11px] text-white/80 border-t border-white/10 pt-2.5">
                <span>School attendance</span>
                <span class="font-semibold text-white">{{ $attendancePct >= 80 ? 'Active' : 'Warning' }}</span>
            </div>
        </div>

        {{-- Card 2: Term Average --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#397FD0] to-[#2B60A3] p-5 text-white shadow-sm">
            <div class="absolute -right-4 -bottom-4 h-24 w-24 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-white/80">Term Average</p>
                    <h3 class="mt-2 text-3xl font-extrabold tracking-tight">{{ $termAverage }}%</h3>
                    <p class="mt-1 text-[11px] text-white/70">Cumulative score across subjects</p>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-white/15 backdrop-blur-md">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-[11px] text-white/80 border-t border-white/10 pt-2.5">
                <span>Grade tier</span>
                <span class="font-semibold text-white">{{ $termAverage >= 70 ? 'Division I' : ($termAverage >= 50 ? 'Division II' : 'Division III') }}</span>
            </div>
        </div>

        {{-- Card 3: Fee Status --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br {{ $feeBalance > 0 ? 'from-[#F0523D] to-[#DE3F2B]' : 'from-[#169F99] to-[#0E7772]' }} p-5 text-white shadow-sm">
            <div class="absolute -right-4 -bottom-4 h-24 w-24 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-white/80">Fee Balance</p>
                    <h3 class="mt-2 text-2xl font-extrabold tracking-tight">TZS {{ number_format($feeBalance) }}</h3>
                    <p class="mt-1 text-[11px] text-white/70">{{ $feeBalance > 0 ? 'Payment reminder' : 'Clear for term' }}</p>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-white/15 backdrop-blur-md">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659 1.171-1.671 1.171 1.671.879-.659m-3.22 0 .879-.659 1.171 1.671 1.171-1.671.879.659m-3.22 0 .879-.659L15 12.372l-1.171 1.671-.879-.659M12 3v3"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-[11px] text-white/80 border-t border-white/10 pt-2.5">
                <span>Account status</span>
                <span class="font-semibold text-white">{{ $feeBalance > 0 ? 'Pending' : 'Cleared' }}</span>
            </div>
        </div>

        {{-- Card 4: Next Exam --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#269FC1] to-[#1D829E] p-5 text-white shadow-sm">
            <div class="absolute -right-4 -bottom-4 h-24 w-24 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-white/80">Next Exam Date</p>
                    <h3 class="mt-2 text-xl font-extrabold tracking-tight truncate">{{ $nextExam ? \Carbon\Carbon::parse($nextExam->exam_date)->format('M d, Y') : 'No Exams' }}</h3>
                    <p class="mt-1 text-[11px] text-white/70">{{ $nextExam ? 'Upcoming test' : 'No tests scheduled' }}</p>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-white/15 backdrop-blur-md">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-[11px] text-white/80 border-t border-white/10 pt-2.5">
                <span>Timetable</span>
                <span class="font-semibold text-white">Scheduled</span>
            </div>
        </div>
    </div>

    {{-- Middle Row: Attendance Chart & Quick Student Links --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Attendance Trend --}}
        <div class="rounded-2xl border border-[#E9E9EF] bg-white p-5 shadow-xs lg:col-span-2">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-display text-base font-bold text-[#252633]">My Attendance Trend</h3>
                    <p class="mt-0.5 text-xs text-[#858795]">Your daily attendance record over the past 30 days</p>
                </div>
                <span class="flex items-center gap-1.5 text-xs font-medium text-[#397FD0]">
                    <span class="h-2 w-2 rounded-full bg-[#397FD0]"></span> Attendance %
                </span>
            </div>
            <div class="mt-5 h-64">
                <canvas id="studentAttendanceChart"></canvas>
            </div>
        </div>

        {{-- Quick Student Links --}}
        <div class="rounded-2xl border border-[#E9E9EF] bg-white p-5 shadow-xs flex flex-col justify-between">
            <div>
                <h3 class="font-display text-base font-bold text-[#252633]">Student Shortcuts</h3>
                <p class="mt-0.5 text-xs text-[#858795]">Access your learning materials</p>

                <div class="mt-4 space-y-2.5">
                    <a href="{{ route('student.timetable') }}" class="group flex items-center justify-between rounded-xl border border-[#E9E9EF] p-3 transition hover:border-[#397FD0] hover:bg-[#397FD0]/5">
                        <div class="flex items-center gap-3">
                            <div class="grid h-10 w-10 place-items-center rounded-xl bg-[#397FD0]/10 text-[#397FD0] transition group-hover:bg-[#397FD0] group-hover:text-white">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold text-[#252633]">My Timetable</h4>
                                <p class="text-[11px] text-[#858795]">Daily periods & subjects</p>
                            </div>
                        </div>
                        <svg class="h-4 w-4 text-[#858795] transition group-hover:translate-x-1 group-hover:text-[#397FD0]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
                        </svg>
                    </a>

                    <a href="{{ route('student.grades') }}" class="group flex items-center justify-between rounded-xl border border-[#E9E9EF] p-3 transition hover:border-[#792B91] hover:bg-[#792B91]/5">
                        <div class="flex items-center gap-3">
                            <div class="grid h-10 w-10 place-items-center rounded-xl bg-[#792B91]/10 text-[#792B91] transition group-hover:bg-[#792B91] group-hover:text-white">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold text-[#252633]">Grades & Marks</h4>
                                <p class="text-[11px] text-[#858795]">Continuous assessment tests</p>
                            </div>
                        </div>
                        <svg class="h-4 w-4 text-[#858795] transition group-hover:translate-x-1 group-hover:text-[#792B91]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
                        </svg>
                    </a>

                    <a href="{{ route('student.attendance') }}" class="group flex items-center justify-between rounded-xl border border-[#E9E9EF] p-3 transition hover:border-[#169F99] hover:bg-[#169F99]/5">
                        <div class="flex items-center gap-3">
                            <div class="grid h-10 w-10 place-items-center rounded-xl bg-[#169F99]/10 text-[#169F99] transition group-hover:bg-[#169F99] group-hover:text-white">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold text-[#252633]">Attendance History</h4>
                                <p class="text-[11px] text-[#858795]">Present & absence log</p>
                            </div>
                        </div>
                        <svg class="h-4 w-4 text-[#858795] transition group-hover:translate-x-1 group-hover:text-[#169F99]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="mt-4 rounded-xl bg-[#F5F5F8] p-3 text-center">
                <span class="text-[11px] font-medium text-[#858795]">Maintain &gt;85% attendance for examination eligibility</span>
            </div>
        </div>
    </div>

    {{-- Bottom Row: Subject Grades Table --}}
    <div class="rounded-2xl border border-[#E9E9EF] bg-white shadow-xs overflow-hidden">
        <div class="flex items-center justify-between border-b border-[#E9E9EF] px-5 py-4">
            <div>
                <h3 class="font-display text-base font-bold text-[#252633]">My Subject Grades This Term</h3>
                <p class="mt-0.5 text-xs text-[#858795]">Performance marks per registered subject</p>
            </div>
            <a href="{{ route('student.grades') }}" class="text-xs font-semibold text-[#397FD0] hover:underline">
                View Full Transcript →
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-[#E9E9EF] bg-[#F8F9FB] font-semibold text-[#858795]">
                        <th class="px-5 py-3">Subject</th>
                        <th class="px-5 py-3">Average Score</th>
                        <th class="px-5 py-3">Latest Assessment</th>
                        <th class="px-5 py-3">Grade</th>
                        <th class="px-5 py-3">Performance Band</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E9E9EF]">
                    @forelse($subjectGrades as $sub)
                        <tr class="transition hover:bg-[#F8F9FB]">
                            <td class="px-5 py-3.5 font-semibold text-[#252633]">
                                <div class="flex items-center gap-2.5">
                                    <div class="grid h-8 w-8 place-items-center rounded-lg bg-[#397FD0]/10 font-bold text-[#397FD0]">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                                        </svg>
                                    </div>
                                    <span>{{ $sub['subject'] }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 font-bold text-[#252633]">{{ $sub['avg'] }}%</td>
                            <td class="px-5 py-3.5 text-[#858795]">{{ $sub['latest'] }}%</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center rounded-md bg-[#792B91]/10 px-2.5 py-1 text-xs font-bold text-[#792B91]">
                                    Grade {{ $sub['grade'] ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                @if($sub['avg'] >= 75)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Excellent
                                    </span>
                                @elseif($sub['avg'] >= 50)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-sky-50 px-2.5 py-1 text-[11px] font-semibold text-sky-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span> Passing
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> Need Help
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-xs text-[#858795]">
                                No subject records available yet for this term.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('studentAttendanceChart');
        if (!ctx) return;

        const trendData = @json($attendanceTrend ?? []);
        const labels = trendData.map(d => d.date);
        const data = trendData.map(d => d.pct);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Attendance %',
                    data: data,
                    borderColor: '#397FD0',
                    backgroundColor: 'rgba(57, 127, 208, 0.12)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2.5,
                    pointBackgroundColor: '#397FD0',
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

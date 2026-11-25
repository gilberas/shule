@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header Banner & Child Selector --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center rounded-md bg-[#792B91]/10 px-2.5 py-0.5 text-xs font-semibold text-[#792B91]">
                    Parent Portal
                </span>
                <span class="text-xs text-[#858795]">• {{ now()->format('l, d F Y') }}</span>
            </div>
            <h1 class="mt-1 font-display text-2xl font-bold tracking-tight text-[#252633]">
                Parent Dashboard
            </h1>
            <p class="mt-0.5 text-xs text-[#858795]">
                Monitor your children's academic performance, fee statements, and school attendance.
            </p>
        </div>

        @if($child)
            <div class="flex items-center gap-2.5">
                <a href="{{ route('parent.fees') }}" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#792B91] to-[#397FD0] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:opacity-95">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659 1.171-1.671 1.171 1.671.879-.659m-3.22 0 .879-.659 1.171 1.671 1.171-1.671.879.659m-3.22 0 .879-.659L15 12.372l-1.171 1.671-.879-.659M12 3v3"/>
                    </svg>
                    Pay School Fees
                </a>
            </div>
        @endif
    </div>

    {{-- Child Selector Pills --}}
    @if($children->count() > 1)
        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            <span class="text-xs font-semibold text-[#858795] mr-1">Select Child:</span>
            @foreach($children as $c)
                <a href="{{ route('parent.dashboard', ['child_id' => $c->id]) }}"
                   class="inline-flex items-center gap-2 rounded-xl px-3.5 py-1.5 text-xs font-semibold transition {{ $child && $child->id === $c->id ? 'bg-[#792B91] text-white shadow-sm' : 'border border-[#E9E9EF] bg-white text-[#252633] hover:bg-[#F5F5F8]' }}">
                    <span class="grid h-5 w-5 place-items-center rounded-full bg-white/20 text-[10px]">
                        {{ substr($c->first_name, 0, 1) }}
                    </span>
                    {{ $c->first_name }} {{ $c->last_name }}
                    <span class="text-[10px] opacity-75">({{ $c->classLevel->name ?? 'Class' }})</span>
                </a>
            @endforeach
        </div>
    @endif

    @if($child)
        {{-- Selected Child Card Header --}}
        <div class="flex items-center justify-between rounded-2xl border border-[#E9E9EF] bg-white p-4 shadow-xs">
            <div class="flex items-center gap-3">
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-gradient-to-tr from-[#792B91] to-[#397FD0] text-base font-bold text-white shadow-xs">
                    {{ substr($child->first_name, 0, 1) }}{{ substr($child->last_name, 0, 1) }}
                </div>
                <div>
                    <h2 class="font-display text-base font-bold text-[#252633]">{{ $child->first_name }} {{ $child->last_name }}</h2>
                    <p class="text-xs text-[#858795]">
                        Class: <strong class="text-[#252633]">{{ $child->classLevel->name ?? 'N/A' }} - {{ $child->stream->name ?? 'General' }}</strong>
                        &nbsp;•&nbsp; Admission No: <span class="font-mono">{{ $child->admission_number ?? 'N/A' }}</span>
                    </p>
                </div>
            </div>
            <div class="hidden sm:flex items-center gap-2">
                <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-600">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 mr-1.5"></span> Enrolled & Active
                </span>
            </div>
        </div>

        {{-- Top 4 Metric Wave Cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            {{-- Card 1: Attendance Rate --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#792B91] to-[#59247A] p-5 text-white shadow-sm">
                <div class="absolute -right-4 -bottom-4 h-24 w-24 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-white/80">Attendance Rate</p>
                        <h3 class="mt-2 text-3xl font-extrabold tracking-tight">{{ $attendancePct }}%</h3>
                        <p class="mt-1 text-[11px] text-white/70">{{ $attendancePct >= 80 ? 'Good standing' : 'Needs attention' }}</p>
                    </div>
                    <div class="grid h-12 w-12 place-items-center rounded-xl bg-white/15 backdrop-blur-md">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center justify-between text-[11px] text-white/80 border-t border-white/10 pt-2.5">
                    <span>Term status</span>
                    <span class="font-semibold text-white">{{ $attendancePct >= 80 ? 'Punctual' : 'Absence alert' }}</span>
                </div>
            </div>

            {{-- Card 2: Term Average --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#397FD0] to-[#2B60A3] p-5 text-white shadow-sm">
                <div class="absolute -right-4 -bottom-4 h-24 w-24 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-white/80">Term Average</p>
                        <h3 class="mt-2 text-3xl font-extrabold tracking-tight">{{ $termAverage }}%</h3>
                        <p class="mt-1 text-[11px] text-white/70">Overall academic mark</p>
                    </div>
                    <div class="grid h-12 w-12 place-items-center rounded-xl bg-white/15 backdrop-blur-md">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center justify-between text-[11px] text-white/80 border-t border-white/10 pt-2.5">
                    <span>Performance tier</span>
                    <span class="font-semibold text-white">{{ $termAverage >= 70 ? 'Distinction' : ($termAverage >= 50 ? 'Satisfactory' : 'Needs support') }}</span>
                </div>
            </div>

            {{-- Card 3: Fee Balance --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br {{ $feeBalance > 0 ? 'from-[#F0523D] to-[#DE3F2B]' : 'from-[#169F99] to-[#0E7772]' }} p-5 text-white shadow-sm">
                <div class="absolute -right-4 -bottom-4 h-24 w-24 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-white/80">Fee Balance</p>
                        <h3 class="mt-2 text-2xl font-extrabold tracking-tight">TZS {{ number_format($feeBalance) }}</h3>
                        <p class="mt-1 text-[11px] text-white/70">{{ $feeBalance > 0 ? 'Due this term' : 'Zero balance — All clear' }}</p>
                    </div>
                    <div class="grid h-12 w-12 place-items-center rounded-xl bg-white/15 backdrop-blur-md">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659 1.171-1.671 1.171 1.671.879-.659m-3.22 0 .879-.659 1.171 1.671 1.171-1.671.879.659m-3.22 0 .879-.659L15 12.372l-1.171 1.671-.879-.659M12 3v3"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center justify-between text-[11px] text-white/80 border-t border-white/10 pt-2.5">
                    <span>Payment status</span>
                    <span class="font-semibold text-white">{{ $feeBalance > 0 ? 'Pending' : 'Fully Paid' }}</span>
                </div>
            </div>

            {{-- Card 4: Upcoming Exams --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#269FC1] to-[#1D829E] p-5 text-white shadow-sm">
                <div class="absolute -right-4 -bottom-4 h-24 w-24 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-white/80">Upcoming Exams</p>
                        <h3 class="mt-2 text-3xl font-extrabold tracking-tight">{{ $upcomingExams }}</h3>
                        <p class="mt-1 text-[11px] text-white/70">Scheduled assessments</p>
                    </div>
                    <div class="grid h-12 w-12 place-items-center rounded-xl bg-white/15 backdrop-blur-md">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center justify-between text-[11px] text-white/80 border-t border-white/10 pt-2.5">
                    <span>Academic calendar</span>
                    <span class="font-semibold text-white">Term assessments</span>
                </div>
            </div>
        </div>

        {{-- Middle Row: Attendance Chart & Quick Actions --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            {{-- Chart --}}
            <div class="rounded-2xl border border-[#E9E9EF] bg-white p-5 shadow-xs lg:col-span-2">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-display text-base font-bold text-[#252633]">{{ $child->first_name }}'s Attendance Trend</h3>
                        <p class="mt-0.5 text-xs text-[#858795]">Daily presence record across the past 30 school days</p>
                    </div>
                    <span class="flex items-center gap-1.5 text-xs font-medium text-[#792B91]">
                        <span class="h-2 w-2 rounded-full bg-[#792B91]"></span> Daily Attendance
                    </span>
                </div>
                <div class="mt-5 h-64">
                    <canvas id="parentAttendanceChart"></canvas>
                </div>
            </div>

            {{-- Quick Actions & Teacher Contact --}}
            <div class="rounded-2xl border border-[#E9E9EF] bg-white p-5 shadow-xs flex flex-col justify-between">
                <div>
                    <h3 class="font-display text-base font-bold text-[#252633]">Parent Services</h3>
                    <p class="mt-0.5 text-xs text-[#858795]">Quick actions for {{ $child->first_name }}</p>

                    <div class="mt-4 space-y-2.5">
                        <a href="{{ route('parent.fees') }}" class="group flex items-center justify-between rounded-xl border border-[#E9E9EF] p-3 transition hover:border-[#792B91] hover:bg-[#792B91]/5">
                            <div class="flex items-center gap-3">
                                <div class="grid h-10 w-10 place-items-center rounded-xl bg-[#792B91]/10 text-[#792B91] transition group-hover:bg-[#792B91] group-hover:text-white">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6H2.25m0 0v1.5m0-1.5h1.5m16.5 0h-1.5m1.5 0v1.5m0-1.5a.75.75 0 0 0-.75-.75V4.5m-3 14.25v.75c0 .414.336.75.75.75h1.5m-1.5-.75v-1.5m1.5 1.5h-1.5"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-xs font-semibold text-[#252633]">Fee Statement</h4>
                                    <p class="text-[11px] text-[#858795]">Invoices, receipts & payments</p>
                                </div>
                            </div>
                            <svg class="h-4 w-4 text-[#858795] transition group-hover:translate-x-1 group-hover:text-[#792B91]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
                            </svg>
                        </a>

                        <a href="{{ route('parent.children') }}" class="group flex items-center justify-between rounded-xl border border-[#E9E9EF] p-3 transition hover:border-[#397FD0] hover:bg-[#397FD0]/5">
                            <div class="flex items-center gap-3">
                                <div class="grid h-10 w-10 place-items-center rounded-xl bg-[#397FD0]/10 text-[#397FD0] transition group-hover:bg-[#397FD0] group-hover:text-white">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128H5.228A2 2 0 0 1 5 17.119V5a2 2 0 0 1 2-2h6M12 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-xs font-semibold text-[#252633]">Student Profile & Cards</h4>
                                    <p class="text-[11px] text-[#858795]">Class, teachers & contacts</p>
                                </div>
                            </div>
                            <svg class="h-4 w-4 text-[#858795] transition group-hover:translate-x-1 group-hover:text-[#397FD0]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="mt-4 rounded-xl bg-[#F5F5F8] p-3 text-center">
                    <span class="text-[11px] text-[#858795]">Direct SMS alerts enabled on your registered phone number.</span>
                </div>
            </div>
        </div>

        {{-- Bottom Row: Recent Grades Table --}}
        <div class="rounded-2xl border border-[#E9E9EF] bg-white shadow-xs overflow-hidden">
            <div class="flex items-center justify-between border-b border-[#E9E9EF] px-5 py-4">
                <div>
                    <h3 class="font-display text-base font-bold text-[#252633]">Recent Academic Grades</h3>
                    <p class="mt-0.5 text-xs text-[#858795]">Scores and performance letter grades for {{ $child->first_name }}</p>
                </div>
                <span class="rounded-lg bg-[#F5F5F8] px-2.5 py-1 text-xs font-semibold text-[#252633]">
                    Term Performance
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-[#E9E9EF] bg-[#F8F9FB] font-semibold text-[#858795]">
                            <th class="px-5 py-3">Subject</th>
                            <th class="px-5 py-3">Score</th>
                            <th class="px-5 py-3">Grade</th>
                            <th class="px-5 py-3">Evaluation</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E9E9EF]">
                        @forelse($recentGrades as $g)
                            <tr class="transition hover:bg-[#F8F9FB]">
                                <td class="px-5 py-3.5 font-semibold text-[#252633]">
                                    <div class="flex items-center gap-2.5">
                                        <div class="grid h-8 w-8 place-items-center rounded-lg bg-[#397FD0]/10 font-bold text-[#397FD0]">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                                            </svg>
                                        </div>
                                        <span>{{ $g['subject'] }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 font-bold text-[#252633]">{{ $g['score'] }}%</td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center rounded-md bg-[#792B91]/10 px-2.5 py-1 text-xs font-bold text-[#792B91]">
                                        Grade {{ $g['grade'] }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-[#858795]">
                                    @if($g['score'] >= 75)
                                        <span class="text-emerald-600 font-medium">Excellent Performance</span>
                                    @elseif($g['score'] >= 50)
                                        <span class="text-sky-600 font-medium">Good Standing</span>
                                    @else
                                        <span class="text-amber-600 font-medium">Improvement Required</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-xs text-[#858795]">
                                    No grades entered yet for the current term.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="rounded-2xl border border-[#E9E9EF] bg-white p-12 text-center shadow-xs">
            <div class="mx-auto grid h-12 w-12 place-items-center rounded-xl bg-[#792B91]/10 text-[#792B91]">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128H5.228A2 2 0 0 1 5 17.119V5a2 2 0 0 1 2-2h6M12 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                </svg>
            </div>
            <h3 class="mt-4 font-display text-base font-bold text-[#252633]">No Student Linked</h3>
            <p class="mt-1 text-xs text-[#858795]">Your parent account does not have any enrolled students linked yet. Please contact the school administrator.</p>
        </div>
    @endif

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('parentAttendanceChart');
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

@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header Banner / Welcome --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center rounded-md bg-[#169F99]/10 px-2.5 py-0.5 text-xs font-semibold text-[#169F99]">
                    Finance & Accounts
                </span>
                <span class="text-xs text-[#858795]">• {{ now()->format('l, d F Y') }}</span>
            </div>
            <h1 class="mt-1 font-display text-2xl font-bold tracking-tight text-[#252633]">
                Accountant Dashboard
            </h1>
            <p class="mt-0.5 text-xs text-[#858795]">
                Real-time fee collection, outstanding balances, payment tracking, and overdue invoices.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.fees') }}" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#169F99] to-[#397FD0] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:opacity-95">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Record Payment
            </a>
            <a href="{{ route('admin.fees.invoices') }}" class="inline-flex items-center gap-2 rounded-xl border border-[#E9E9EF] bg-white px-4 py-2 text-xs font-semibold text-[#252633] shadow-xs transition hover:bg-[#F5F5F8]">
                <svg class="h-4 w-4 text-[#858795]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
                </svg>
                Invoices
            </a>
        </div>
    </div>

    {{-- Top 4 Metric Wave Cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        {{-- Card 1: Total Collected --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#169F99] to-[#0E7772] p-5 text-white shadow-sm">
            <div class="absolute -right-4 -bottom-4 h-24 w-24 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-white/80">Collected This Term</p>
                    <h3 class="mt-2 text-2xl font-extrabold tracking-tight">TZS {{ number_format($totalCollected) }}</h3>
                    <p class="mt-1 text-[11px] text-white/70">Total fees realized</p>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-white/15 backdrop-blur-md">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659 1.171-1.671 1.171 1.671.879-.659m-3.22 0 .879-.659 1.171 1.671 1.171-1.671.879.659m-3.22 0 .879-.659L15 12.372l-1.171 1.671-.879-.659M12 3v3"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-[11px] text-white/80 border-t border-white/10 pt-2.5">
                <span>Revenue intake</span>
                <span class="font-semibold text-white">Active</span>
            </div>
        </div>

        {{-- Card 2: Outstanding Balance --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#F0523D] to-[#DE3F2B] p-5 text-white shadow-sm">
            <div class="absolute -right-4 -bottom-4 h-24 w-24 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-white/80">Outstanding Balance</p>
                    <h3 class="mt-2 text-2xl font-extrabold tracking-tight">TZS {{ number_format($outstanding) }}</h3>
                    <p class="mt-1 text-[11px] text-white/70">Remaining receivable</p>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-white/15 backdrop-blur-md">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-[11px] text-white/80 border-t border-white/10 pt-2.5">
                <span>Recovery progress</span>
                <span class="font-semibold text-white">In progress</span>
            </div>
        </div>

        {{-- Card 3: Overdue Invoices --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#269FC1] to-[#397FD0] p-5 text-white shadow-sm">
            <div class="absolute -right-4 -bottom-4 h-24 w-24 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-white/80">Overdue Invoices</p>
                    <h3 class="mt-2 text-3xl font-extrabold tracking-tight">{{ $overdueCount }}</h3>
                    <p class="mt-1 text-[11px] text-white/70">Accounts requiring follow-up</p>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-white/15 backdrop-blur-md">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-[11px] text-white/80 border-t border-white/10 pt-2.5">
                <span>Action required</span>
                <span class="font-semibold text-white">{{ $overdueCount > 0 ? 'Follow-up' : 'All Clear' }}</span>
            </div>
        </div>

        {{-- Card 4: Payments Today --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#792B91] to-[#59247A] p-5 text-white shadow-sm">
            <div class="absolute -right-4 -bottom-4 h-24 w-24 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-white/80">Payments Today</p>
                    <h3 class="mt-2 text-3xl font-extrabold tracking-tight">{{ $todayPayments }}</h3>
                    <p class="mt-1 text-[11px] text-white/70">Receipts processed</p>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-white/15 backdrop-blur-md">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-[11px] text-white/80 border-t border-white/10 pt-2.5">
                <span>Daily ledger</span>
                <span class="font-semibold text-white">Updated</span>
            </div>
        </div>
    </div>

    {{-- Middle Row: Collection Trend Chart & Quick Finance Actions --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Fee Trend Chart --}}
        <div class="rounded-2xl border border-[#E9E9EF] bg-white p-5 shadow-xs lg:col-span-2">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-display text-base font-bold text-[#252633]">Fee Collection Trend (Weekly)</h3>
                    <p class="mt-0.5 text-xs text-[#858795]">Collected amounts in TZS thousands across the academic term</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="flex items-center gap-1.5 text-xs font-medium text-[#169F99]">
                        <span class="h-2 w-2 rounded-full bg-[#169F99]"></span> Collections (k TZS)
                    </span>
                </div>
            </div>
            <div class="mt-5 h-64">
                <canvas id="feeCollectionChart"></canvas>
            </div>
        </div>

        {{-- Payment Methods & Quick Operations --}}
        <div class="rounded-2xl border border-[#E9E9EF] bg-white p-5 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <h3 class="font-display text-base font-bold text-[#252633]">Financial Actions</h3>
                    <span class="rounded-full bg-[#169F99]/10 px-2.5 py-0.5 text-[11px] font-semibold text-[#169F99]">Portal</span>
                </div>
                <p class="mt-0.5 text-xs text-[#858795]">Fast shortcuts for school billing</p>

                <div class="mt-4 space-y-2.5">
                    <a href="{{ route('admin.fees') }}" class="group flex items-center justify-between rounded-xl border border-[#E9E9EF] p-3 transition hover:border-[#169F99] hover:bg-[#169F99]/5">
                        <div class="flex items-center gap-3">
                            <div class="grid h-10 w-10 place-items-center rounded-xl bg-[#169F99]/10 text-[#169F99] transition group-hover:bg-[#169F99] group-hover:text-white">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659 1.171-1.671 1.171 1.671.879-.659m-3.22 0 .879-.659 1.171 1.671 1.171-1.671.879.659m-3.22 0 .879-.659L15 12.372l-1.171 1.671-.879-.659M12 3v3"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold text-[#252633]">Record Fee Receipt</h4>
                                <p class="text-[11px] text-[#858795]">Cash, bank or mobile money</p>
                            </div>
                        </div>
                        <svg class="h-4 w-4 text-[#858795] transition group-hover:translate-x-1 group-hover:text-[#169F99]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
                        </svg>
                    </a>

                    <a href="{{ route('admin.fees.structures') }}" class="group flex items-center justify-between rounded-xl border border-[#E9E9EF] p-3 transition hover:border-[#792B91] hover:bg-[#792B91]/5">
                        <div class="flex items-center gap-3">
                            <div class="grid h-10 w-10 place-items-center rounded-xl bg-[#792B91]/10 text-[#792B91] transition group-hover:bg-[#792B91] group-hover:text-white">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold text-[#252633]">Fee Structures</h4>
                                <p class="text-[11px] text-[#858795]">Tuition, boarding, transport</p>
                            </div>
                        </div>
                        <svg class="h-4 w-4 text-[#858795] transition group-hover:translate-x-1 group-hover:text-[#792B91]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
                        </svg>
                    </a>

                    <a href="{{ route('admin.fees.invoices') }}" class="group flex items-center justify-between rounded-xl border border-[#E9E9EF] p-3 transition hover:border-[#397FD0] hover:bg-[#397FD0]/5">
                        <div class="flex items-center gap-3">
                            <div class="grid h-10 w-10 place-items-center rounded-xl bg-[#397FD0]/10 text-[#397FD0] transition group-hover:bg-[#397FD0] group-hover:text-white">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold text-[#252633]">Issue Invoices</h4>
                                <p class="text-[11px] text-[#858795]">Batch or individual billing</p>
                            </div>
                        </div>
                        <svg class="h-4 w-4 text-[#858795] transition group-hover:translate-x-1 group-hover:text-[#397FD0]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="mt-4 rounded-xl bg-[#F5F5F8] p-3 flex items-center justify-between text-xs text-[#858795]">
                <span>Tanzania Channels</span>
                <span class="font-semibold text-[#252633]">M-Pesa • Airtel • CRDB • NMB</span>
            </div>
        </div>
    </div>

    {{-- Bottom Row: Overdue Invoices Table --}}
    <div class="rounded-2xl border border-[#E9E9EF] bg-white shadow-xs overflow-hidden">
        <div class="flex items-center justify-between border-b border-[#E9E9EF] px-5 py-4">
            <div>
                <h3 class="font-display text-base font-bold text-[#252633]">Overdue Invoices & Defaulters Watchlist</h3>
                <p class="mt-0.5 text-xs text-[#858795]">Students with unpaid fee balances requiring reminder notices</p>
            </div>
            <a href="{{ route('admin.fees.invoices') }}" class="text-xs font-semibold text-[#169F99] hover:underline">
                View All Invoices →
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-[#E9E9EF] bg-[#F8F9FB] font-semibold text-[#858795]">
                        <th class="px-5 py-3">Student Name</th>
                        <th class="px-5 py-3">Class Level</th>
                        <th class="px-5 py-3">Amount Due</th>
                        <th class="px-5 py-3">Days Overdue</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E9E9EF]">
                    @forelse($overdueInvoices as $invoice)
                        <tr class="transition hover:bg-[#F8F9FB]">
                            <td class="px-5 py-3.5 font-semibold text-[#252633]">
                                <div class="flex items-center gap-3">
                                    <div class="grid h-8 w-8 place-items-center rounded-full bg-gradient-to-tr from-[#F0523D] to-[#DE3F2B] text-xs font-bold text-white">
                                        {{ strtoupper(substr($invoice['student'], 0, 1)) }}
                                    </div>
                                    <span>{{ $invoice['student'] }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-[#858795]">{{ $invoice['class'] }}</td>
                            <td class="px-5 py-3.5 font-bold text-[#252633]">TZS {{ $invoice['amount'] }}</td>
                            <td class="px-5 py-3.5 text-[#858795]">
                                <span class="font-medium text-[#F0523D]">{{ $invoice['days'] }} days ago</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-2.5 py-1 text-[11px] font-semibold text-red-600">
                                    <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span> Overdue
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('admin.fees') }}" class="inline-flex items-center gap-1 rounded-lg border border-[#E9E9EF] bg-white px-2.5 py-1 text-[11px] font-semibold text-[#169F99] shadow-xs transition hover:bg-[#169F99] hover:text-white">
                                    Collect Fee
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-xs text-[#858795]">
                                No overdue invoices recorded this term. All accounts are settled!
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
        const ctx = document.getElementById('feeCollectionChart');
        if (!ctx) return;

        const trendData = @json($feeTrend);
        const labels = trendData.map(d => d.week);
        const data = trendData.map(d => d.collected);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Fees Collected (k TZS)',
                    data: data,
                    backgroundColor: '#169F99',
                    borderRadius: 6,
                    barThickness: 24,
                    hoverBackgroundColor: '#0E7772'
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
                        cornerRadius: 8,
                        callbacks: {
                            label: function(ctx) {
                                return ' TZS ' + (ctx.raw * 1000).toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: 'Inter', size: 10 }, color: '#858795' }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#F1F1F5' },
                        ticks: {
                            font: { family: 'Inter', size: 10 },
                            color: '#858795',
                            callback: v => v + 'k'
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection

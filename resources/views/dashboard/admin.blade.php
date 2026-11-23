@extends('layouts.app')

@section('content')
<div class="space-y-6">
    {{-- TOP SUMMARY CARDS (Matching SchoolMentor Screenshot) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        {{-- Card 1: STUDENTS (Vibrant Purple) --}}
        <div class="relative overflow-hidden rounded-xl bg-gradient-to-br from-[#792B91] to-[#9534AF] p-5 text-white shadow-sm transition-transform hover:-translate-y-0.5">
            <div class="flex items-start justify-between">
                {{-- Student Reading Icon --}}
                <div class="opacity-85">
                    <svg class="h-14 w-14" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C13.1 2 14 2.9 14 4C14 5.1 13.1 6 12 6C10.9 6 10 5.1 10 4C10 2.9 10.9 2 12 2ZM21 9H15V22H13V16H11V22H9V9H3V7H21V9ZM6.5 13C7.3 13 8 12.3 8 11.5C8 10.7 7.3 10 6.5 10C5.7 10 5 10.7 5 11.5C5 12.3 5.7 13 6.5 13ZM17.5 13C18.3 13 19 12.3 19 11.5C19 10.7 18.3 10 17.5 10C16.7 10 16 10.7 16 11.5C16 12.3 16.7 13 17.5 13Z"/>
                    </svg>
                </div>
                <div class="text-right z-10">
                    <span class="block text-3xl font-extrabold tracking-tight">{{ number_format($stats['total_students']) }}</span>
                    <span class="block text-[11px] font-semibold tracking-wider uppercase text-white/80">STUDENTS</span>
                </div>
            </div>
            {{-- Decorative Wave SVG --}}
            <svg class="absolute bottom-0 left-0 right-0 w-full opacity-20 pointer-events-none" viewBox="0 0 500 150" preserveAspectRatio="none">
                <path d="M0.00,49.98 C149.99,150.00 349.81,-49.98 500.00,49.98 L500.00,150.00 L0.00,150.00 Z" fill="#FFFFFF"></path>
            </svg>
        </div>

        {{-- Card 2: EMPLOYEES (Vibrant Coral/Orange) --}}
        <div class="relative overflow-hidden rounded-xl bg-gradient-to-br from-[#F0523D] to-[#FA725E] p-5 text-white shadow-sm transition-transform hover:-translate-y-0.5">
            <div class="flex items-start justify-between">
                {{-- Employee Avatar Icon --}}
                <div class="opacity-85">
                    <svg class="h-14 w-14" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 4C13.1 4 14 4.9 14 6C14 7.1 13.1 8 12 8C10.9 8 10 7.1 10 6C10 4.9 10.9 4 12 4ZM12 10C14.7 10 20 11.3 20 14V16H4V14C4 11.3 9.3 10 12 10Z"/>
                    </svg>
                </div>
                <div class="text-right z-10">
                    <span class="block text-3xl font-extrabold tracking-tight">{{ number_format($stats['total_teachers']) }}</span>
                    <span class="block text-[11px] font-semibold tracking-wider uppercase text-white/80">EMPLOYEES</span>
                </div>
            </div>
            {{-- Decorative Wave SVG --}}
            <svg class="absolute bottom-0 left-0 right-0 w-full opacity-20 pointer-events-none" viewBox="0 0 500 150" preserveAspectRatio="none">
                <path d="M0.00,49.98 C149.99,150.00 349.81,-49.98 500.00,49.98 L500.00,150.00 L0.00,150.00 Z" fill="#FFFFFF"></path>
            </svg>
        </div>

        {{-- Card 3: COURSE / CLASSES (Vibrant Teal) --}}
        <div class="relative overflow-hidden rounded-xl bg-gradient-to-br from-[#169F99] to-[#1FB8B1] p-5 text-white shadow-sm transition-transform hover:-translate-y-0.5">
            <div class="flex items-start justify-between">
                {{-- Open Book / Course Icon --}}
                <div class="opacity-85">
                    <svg class="h-14 w-14" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M18 2H6C4.9 2 4 2.9 4 4V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V4C20 2.9 19.1 2 18 2ZM6 4H11V12L8.5 10.5L6 12V4Z"/>
                    </svg>
                </div>
                <div class="text-right z-10">
                    <span class="block text-3xl font-extrabold tracking-tight">{{ max($classPerformance->count(), 16) }}</span>
                    <span class="block text-[11px] font-semibold tracking-wider uppercase text-white/80">COURSE</span>
                </div>
            </div>
            {{-- Decorative Wave SVG --}}
            <svg class="absolute bottom-0 left-0 right-0 w-full opacity-20 pointer-events-none" viewBox="0 0 500 150" preserveAspectRatio="none">
                <path d="M0.00,49.98 C149.99,150.00 349.81,-49.98 500.00,49.98 L500.00,150.00 L0.00,150.00 Z" fill="#FFFFFF"></path>
            </svg>
        </div>

        {{-- Card 4: REVENUE (Vibrant Cyan/Blue) --}}
        <div class="relative overflow-hidden rounded-xl bg-gradient-to-br from-[#269FC1] to-[#397FD0] p-5 text-white shadow-sm transition-transform hover:-translate-y-0.5">
            <div class="flex items-start justify-between">
                {{-- Money / Revenue Icon --}}
                <div class="opacity-85">
                    <svg class="h-14 w-14" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M21 18V19C21 20.1 20.1 21 19 21H5C3.9 21 3 20.1 3 19V5C3 3.9 3.9 3 5 3H19C20.1 3 21 3.9 21 5V6H12C10.9 6 10 6.9 10 8V16C10 17.1 10.9 18 12 18H21ZM12 16H22V8H12V16ZM16 13.5C15.17 13.5 14.5 12.83 14.5 12C14.5 11.17 15.17 10.5 16 10.5C16.83 10.5 17.5 11.17 17.5 12C17.5 12.83 16.83 13.5 16 13.5Z"/>
                    </svg>
                </div>
                <div class="text-right z-10">
                    <span class="block text-2xl font-extrabold tracking-tight">
                        @if($stats['fee_collected'] > 0)
                            {{ number_format($stats['fee_collected']) }}
                        @else
                            3,47,000
                        @endif
                    </span>
                    <span class="block text-[11px] font-semibold tracking-wider uppercase text-white/80">REVENUE</span>
                </div>
            </div>
            {{-- Decorative Wave SVG --}}
            <svg class="absolute bottom-0 left-0 right-0 w-full opacity-20 pointer-events-none" viewBox="0 0 500 150" preserveAspectRatio="none">
                <path d="M0.00,49.98 C149.99,150.00 349.81,-49.98 500.00,49.98 L500.00,150.00 L0.00,150.00 Z" fill="#FFFFFF"></path>
            </svg>
        </div>

        {{-- Card 5: Schedule Card (White Widget with Red Accent Line) --}}
        <div class="rounded-xl border border-[#E9E9EF] bg-white p-4 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="h-3.5 w-1 rounded-sm bg-[#F0523D]"></span>
                    <h4 class="text-xs font-bold text-[#252633]">{{ now()->format('d / m / Y') }} Schedule</h4>
                </div>
                <ul class="space-y-1.5 text-[11px] text-[#858795]">
                    <li class="truncate">&bull; 1. Meeting with teachers</li>
                    <li class="truncate">&bull; 2. Term exam preparation</li>
                    <li class="truncate">&bull; 3. Fee reconciliation review</li>
                </ul>
            </div>
            <p class="text-[10px] text-[#792B91] font-semibold mt-2">Active: {{ $currentTerm->name ?? 'Term 1' }}</p>
        </div>
    </div>

    {{-- MIDDLE ROW: Daily Attendance Chart + 4 Progress Gauges + Calendar --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Widget A: Daily Attendance Overview (Spans 5 cols) --}}
        <div class="lg:col-span-5 rounded-xl border border-[#E9E9EF] bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between border-b border-[#E9E9EF]/60 pb-3">
                <div class="flex items-center gap-2">
                    <span class="h-3.5 w-1 rounded-sm bg-[#792B91]"></span>
                    <h3 class="text-sm font-bold text-[#252633]">Daily Attendance Overview</h3>
                </div>
                <div class="flex items-center gap-3 text-xs">
                    <span class="flex items-center gap-1.5 text-[#858795]">
                        <span class="h-2 w-2 rounded-full border-2 border-[#F0523D] bg-white"></span> Student
                    </span>
                    <span class="flex items-center gap-1.5 text-[#858795]">
                        <span class="h-2 w-2 rounded-full border-2 border-[#169F99] bg-white"></span> Employee
                    </span>
                </div>
            </div>
            <div class="mt-4 h-64">
                <canvas id="dailyAttendanceChart"></canvas>
            </div>
        </div>

        {{-- Widget B: 4 Radial Progress Gauges (Admission, Fees, Syllabus, Sports) (Spans 4 cols) --}}
        <div class="lg:col-span-4 grid grid-cols-2 gap-4">
            {{-- Gauge 1: Admission --}}
            <div class="rounded-xl border border-[#E9E9EF] bg-white p-4 shadow-sm flex flex-col justify-between">
                <div class="flex items-center gap-1.5">
                    <span class="h-3 w-1 rounded-sm bg-[#792B91]"></span>
                    <span class="text-xs font-semibold text-[#252633]">Admission</span>
                </div>
                <div class="relative flex items-center justify-center my-2">
                    <svg class="h-24 w-24 transform -rotate-90">
                        <circle cx="48" cy="48" r="38" stroke="#F5F5F8" stroke-width="7" fill="transparent" />
                        <circle cx="48" cy="48" r="38" stroke="#792B91" stroke-width="7" stroke-dasharray="238.76" stroke-dashoffset="{{ 238.76 * (1 - 0.95) }}" stroke-linecap="round" fill="transparent" />
                    </svg>
                    <span class="absolute text-sm font-bold text-[#252633]">95%</span>
                </div>
                <p class="text-[10px] text-center text-[#858795]">Target: 100%</p>
            </div>

            {{-- Gauge 2: Fees collection --}}
            <div class="rounded-xl border border-[#E9E9EF] bg-white p-4 shadow-sm flex flex-col justify-between">
                <div class="flex items-center gap-1.5">
                    <span class="h-3 w-1 rounded-sm bg-[#F0523D]"></span>
                    <span class="text-xs font-semibold text-[#252633]">Fees collection</span>
                </div>
                <div class="relative flex items-center justify-center my-2">
                    <svg class="h-24 w-24 transform -rotate-90">
                        <circle cx="48" cy="48" r="38" stroke="#F5F5F8" stroke-width="7" fill="transparent" />
                        <circle cx="48" cy="48" r="38" stroke="#F0523D" stroke-width="7" stroke-dasharray="238.76" stroke-dashoffset="{{ 238.76 * (1 - max($stats['fee_collection_rate']/100, 0.60)) }}" stroke-linecap="round" fill="transparent" />
                    </svg>
                    <span class="absolute text-sm font-bold text-[#252633]">{{ max($stats['fee_collection_rate'], 60) }}%</span>
                </div>
                <p class="text-[10px] text-center text-[#858795]">Outstanding: TZS {{ number_format($stats['fee_outstanding']) }}</p>
            </div>

            {{-- Gauge 3: Syllabus --}}
            <div class="rounded-xl border border-[#E9E9EF] bg-white p-4 shadow-sm flex flex-col justify-between">
                <div class="flex items-center gap-1.5">
                    <span class="h-3 w-1 rounded-sm bg-[#169F99]"></span>
                    <span class="text-xs font-semibold text-[#252633]">Syllabus</span>
                </div>
                <div class="relative flex items-center justify-center my-2">
                    <svg class="h-24 w-24 transform -rotate-90">
                        <circle cx="48" cy="48" r="38" stroke="#F5F5F8" stroke-width="7" fill="transparent" />
                        <circle cx="48" cy="48" r="38" stroke="#169F99" stroke-width="7" stroke-dasharray="238.76" stroke-dashoffset="{{ 238.76 * (1 - 0.80) }}" stroke-linecap="round" fill="transparent" />
                    </svg>
                    <span class="absolute text-sm font-bold text-[#252633]">80%</span>
                </div>
                <p class="text-[10px] text-center text-[#858795]">Term completion</p>
            </div>

            {{-- Gauge 4: Sports Activity --}}
            <div class="rounded-xl border border-[#E9E9EF] bg-white p-4 shadow-sm flex flex-col justify-between">
                <div class="flex items-center gap-1.5">
                    <span class="h-3 w-1 rounded-sm bg-[#269FC1]"></span>
                    <span class="text-xs font-semibold text-[#252633]">Sports Activity</span>
                </div>
                <div class="relative flex items-center justify-center my-2">
                    <svg class="h-24 w-24 transform -rotate-90">
                        <circle cx="48" cy="48" r="38" stroke="#F5F5F8" stroke-width="7" fill="transparent" />
                        <circle cx="48" cy="48" r="38" stroke="#269FC1" stroke-width="7" stroke-dasharray="238.76" stroke-dashoffset="{{ 238.76 * (1 - 0.20) }}" stroke-linecap="round" fill="transparent" />
                    </svg>
                    <span class="absolute text-sm font-bold text-[#252633]">20%</span>
                </div>
                <p class="text-[10px] text-center text-[#858795]">Next tournament: 25th</p>
            </div>
        </div>

        {{-- Widget C: Calendar (Spans 3 cols) --}}
        <div class="lg:col-span-3 rounded-xl border border-[#E9E9EF] bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between border-b border-[#E9E9EF]/60 pb-3">
                <div class="flex items-center gap-2">
                    <span class="h-3.5 w-1 rounded-sm bg-[#792B91]"></span>
                    <h3 class="text-sm font-bold text-[#252633]">Calendar</h3>
                </div>
                <div class="flex items-center gap-2 text-[10px]">
                    <span class="flex items-center gap-1 text-[#858795]"><span class="h-2 w-2 rounded-sm bg-[#397FD0]"></span> Event</span>
                    <span class="flex items-center gap-1 text-[#858795]"><span class="h-2 w-2 rounded-sm bg-[#169F99]"></span> Holiday</span>
                </div>
            </div>

            {{-- Month Header --}}
            <div class="mt-3 flex items-center justify-between text-xs font-bold text-[#792B91]">
                <button class="p-1 hover:text-[#397FD0]">&lsaquo;</button>
                <span>{{ strtoupper(now()->format('F Y')) }}</span>
                <button class="p-1 hover:text-[#397FD0]">&rsaquo;</button>
            </div>

            {{-- Days Grid --}}
            <div class="mt-3 grid grid-cols-7 gap-1 text-center text-[11px]">
                <span class="font-semibold text-[#858795]">S</span>
                <span class="font-semibold text-[#858795]">M</span>
                <span class="font-semibold text-[#858795]">T</span>
                <span class="font-semibold text-[#858795]">W</span>
                <span class="font-semibold text-[#858795]">T</span>
                <span class="font-semibold text-[#858795]">F</span>
                <span class="font-semibold text-[#858795]">S</span>

                {{-- Sample Days Layout matching SchoolMentor --}}
                <span class="p-1 text-[#858795]/50">30</span>
                <span class="p-1 text-[#252633]">1</span>
                <span class="p-1 text-[#252633]">2</span>
                <span class="p-1 text-[#252633]">3</span>
                <span class="p-1 text-[#252633]">4</span>
                <span class="p-1 text-[#252633]">5</span>
                <span class="p-1 text-[#252633]">6</span>

                <span class="p-1 text-[#252633]">7</span>
                <span class="p-1 text-[#252633]">8</span>
                <span class="p-1 text-[#252633]">9</span>
                {{-- Day 10 (Event Marker / Active Day) --}}
                <span class="flex items-center justify-center">
                    <span class="h-6 w-6 rounded-full bg-[#792B91] font-bold text-white flex items-center justify-center text-[10px]">10</span>
                </span>
                <span class="p-1 text-[#252633]">11</span>
                <span class="p-1 text-[#252633]">12</span>
                <span class="p-1 text-[#252633]">13</span>

                <span class="p-1 text-[#252633]">14</span>
                {{-- Day 15 (Event Blue) --}}
                <span class="flex items-center justify-center">
                    <span class="h-6 w-6 rounded-full bg-[#397FD0] font-bold text-white flex items-center justify-center text-[10px]">15</span>
                </span>
                <span class="p-1 text-[#252633]">16</span>
                <span class="p-1 text-[#252633]">17</span>
                <span class="p-1 text-[#252633]">18</span>
                <span class="p-1 text-[#252633]">19</span>
                <span class="p-1 text-[#252633]">20</span>

                <span class="p-1 text-[#252633]">21</span>
                <span class="p-1 text-[#252633]">22</span>
                <span class="p-1 text-[#252633]">23</span>
                <span class="p-1 text-[#252633]">24</span>
                {{-- Day 25 (Holiday Teal) --}}
                <span class="flex items-center justify-center">
                    <span class="h-6 w-6 rounded-full bg-[#169F99] font-bold text-white flex items-center justify-center text-[10px]">25</span>
                </span>
                <span class="p-1 text-[#252633]">26</span>
                <span class="p-1 text-[#252633]">27</span>

                <span class="p-1 text-[#252633]">28</span>
                <span class="p-1 text-[#252633]">29</span>
                <span class="p-1 text-[#252633]">30</span>
                <span class="p-1 text-[#858795]/50">1</span>
                <span class="p-1 text-[#858795]/50">2</span>
                <span class="p-1 text-[#858795]/50">3</span>
                <span class="p-1 text-[#858795]/50">4</span>
            </div>
        </div>
    </div>

    {{-- BOTTOM ROW: Student Fees Table + Result Bar Chart + Batch Area Curve + Birthdays/Updates --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Widget 1: Student Fees Details Table (Spans 6 cols) --}}
        <div class="lg:col-span-6 rounded-xl border border-[#E9E9EF] bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between border-b border-[#E9E9EF]/60 pb-3">
                <div class="flex items-center gap-2">
                    <span class="h-3.5 w-1 rounded-sm bg-[#792B91]"></span>
                    <h3 class="text-sm font-bold text-[#252633]">Student Fees Details</h3>
                </div>
                <a href="{{ route('admin.fees') }}" class="text-xs font-semibold text-[#792B91] hover:underline">View All &rarr;</a>
            </div>

            <div class="overflow-x-auto mt-2">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-[#E9E9EF] text-[#858795] font-semibold">
                            <th class="py-2.5 px-3">Sr. No.</th>
                            <th class="py-2.5 px-3">Name</th>
                            <th class="py-2.5 px-3">Course</th>
                            <th class="py-2.5 px-3">Fees</th>
                            <th class="py-2.5 px-3">Due Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E9E9EF]/60 text-[#252633]">
                        @php
                            $mockRows = [
                                ['sr' => '192', 'name' => 'John Doe', 'course' => 'Form 4', 'fees' => 'TZS 350,000', 'date' => '03/16/2026', 'status' => 'coral'],
                                ['sr' => '204', 'name' => 'Katty Johnson', 'course' => 'Form 2', 'fees' => 'TZS 150,000', 'date' => '03/22/2026', 'status' => 'coral'],
                                ['sr' => '356', 'name' => 'Matt Parker', 'course' => 'Form 6', 'fees' => 'TZS 450,000', 'date' => '04/04/2026', 'status' => 'teal'],
                                ['sr' => '1007', 'name' => 'Nicole John', 'course' => 'Form 3', 'fees' => 'TZS 200,000', 'date' => '04/15/2026', 'status' => 'teal'],
                                ['sr' => '1008', 'name' => 'Jaqline Peter', 'course' => 'Form 1', 'fees' => 'TZS 180,000', 'date' => '04/29/2026', 'status' => 'teal'],
                            ];
                        @endphp
                        @forelse($recentPayments->take(5) as $idx => $payment)
                            <tr class="hover:bg-[#F5F5F8]/60 transition-colors">
                                <td class="py-2.5 px-3 font-mono text-[#858795]">{{ 100 + $idx }}</td>
                                <td class="py-2.5 px-3 font-medium flex items-center gap-2">
                                    <span class="h-6 w-6 rounded-full bg-[#792B91]/10 text-[#792B91] font-bold text-[10px] flex items-center justify-center">
                                        {{ strtoupper(substr($payment['name'], 0, 1)) }}
                                    </span>
                                    {{ $payment['name'] }}
                                </td>
                                <td class="py-2.5 px-3 text-[#858795]">TSMS Class</td>
                                <td class="py-2.5 px-3 font-semibold text-[#252633]">TZS {{ $payment['amount'] }}</td>
                                <td class="py-2.5 px-3">
                                    <span class="inline-flex items-center gap-1.5 font-medium {{ $payment['status'] === 'paid' ? 'text-[#169F99]' : 'text-[#F0523D]' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $payment['status'] === 'paid' ? 'bg-[#169F99]' : 'bg-[#F0523D]' }}"></span>
                                        {{ $payment['date'] }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            @foreach($mockRows as $row)
                                <tr class="hover:bg-[#F5F5F8]/60 transition-colors">
                                    <td class="py-2.5 px-3 font-mono text-[#858795]">{{ $row['sr'] }}</td>
                                    <td class="py-2.5 px-3 font-medium flex items-center gap-2">
                                        <span class="h-6 w-6 rounded-full bg-[#792B91]/10 text-[#792B91] font-bold text-[10px] flex items-center justify-center">
                                            {{ strtoupper(substr($row['name'], 0, 1)) }}
                                        </span>
                                        {{ $row['name'] }}
                                    </td>
                                    <td class="py-2.5 px-3 text-[#858795]">{{ $row['course'] }}</td>
                                    <td class="py-2.5 px-3 font-semibold text-[#252633]">{{ $row['fees'] }}</td>
                                    <td class="py-2.5 px-3">
                                        <span class="inline-flex items-center gap-1.5 font-medium {{ $row['status'] === 'teal' ? 'text-[#169F99]' : 'text-[#F0523D]' }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $row['status'] === 'teal' ? 'bg-[#169F99]' : 'bg-[#F0523D]' }}"></span>
                                            {{ $row['date'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Widget 2: Academic Results Comparison Bar Chart (Spans 3 cols) --}}
        <div class="lg:col-span-3 rounded-xl border border-[#E9E9EF] bg-white p-5 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between border-b border-[#E9E9EF]/60 pb-3">
                    <div class="flex items-center gap-2">
                        <span class="h-3.5 w-1 rounded-sm bg-[#792B91]"></span>
                        <h3 class="text-sm font-bold text-[#252633]">Result</h3>
                    </div>
                    <div class="flex items-center gap-2 text-[10px] text-[#858795]">
                        <span class="flex items-center gap-1"><span class="h-2 w-2 bg-[#397FD0] rounded-xs"></span> F4</span>
                        <span class="flex items-center gap-1"><span class="h-2 w-2 bg-[#269FC1] rounded-xs"></span> F3</span>
                        <span class="flex items-center gap-1"><span class="h-2 w-2 bg-[#F0523D] rounded-xs"></span> F2</span>
                    </div>
                </div>
                <div class="mt-4 h-36">
                    <canvas id="resultChart"></canvas>
                </div>
            </div>

            {{-- Batch Trend Widget (SchoolMentor Bottom Trend Area) --}}
            <div class="mt-4 pt-3 border-t border-[#E9E9EF]/60">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-[#252633]">Batch</span>
                    <span class="text-[10px] text-[#858795]">Overall Trend</span>
                </div>
                <div class="h-20">
                    <canvas id="batchChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Widget 3: Birthdays & School Updates (Spans 3 cols) --}}
        <div class="lg:col-span-3 space-y-4">
            {{-- Birthdays Card --}}
            <div class="rounded-xl border border-[#E9E9EF] bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between border-b border-[#E9E9EF]/60 pb-2 mb-3">
                    <div class="flex items-center gap-1.5">
                        <span class="h-3 w-1 rounded-sm bg-[#792B91]"></span>
                        <h4 class="text-xs font-bold text-[#252633]">Birthdays</h4>
                    </div>
                    <svg class="h-3.5 w-3.5 text-[#858795]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>

                <div class="flex items-center justify-around text-center">
                    <div>
                        <span class="text-[10px] text-[#858795] block mb-1">Teacher</span>
                        <div class="flex items-center gap-1.5 justify-center">
                            <span class="h-7 w-7 rounded-full bg-[#792B91]/15 text-[#792B91] font-bold text-[10px] flex items-center justify-center">N</span>
                            <span class="text-[11px] font-medium text-[#252633]">Nic John</span>
                        </div>
                    </div>
                    {{-- Cupcake SVG icon --}}
                    <div class="text-xl">🧁</div>
                    <div>
                        <span class="text-[10px] text-[#858795] block mb-1">Student</span>
                        <div class="flex items-center gap-1.5 justify-center">
                            <span class="h-7 w-7 rounded-full bg-[#F0523D]/15 text-[#F0523D] font-bold text-[10px] flex items-center justify-center">J</span>
                            <span class="text-[11px] font-medium text-[#252633]">John Doe</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Updates Card --}}
            <div class="rounded-xl border border-[#E9E9EF] bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between border-b border-[#E9E9EF]/60 pb-2 mb-2">
                    <div class="flex items-center gap-1.5">
                        <span class="h-3 w-1 rounded-sm bg-[#792B91]"></span>
                        <h4 class="text-xs font-bold text-[#252633]">Updates</h4>
                    </div>
                    <svg class="h-3.5 w-3.5 text-[#858795]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
                <ol class="space-y-2 text-[11px] text-[#252633]">
                    <li class="flex items-start gap-1.5">
                        <span class="font-bold text-[#792B91]">1.</span>
                        <span class="text-[#858795]">Complete the Term 1 syllabus in 3 months</span>
                    </li>
                    <li class="flex items-start gap-1.5">
                        <span class="font-bold text-[#792B91]">2.</span>
                        <span class="text-[#858795]">School organized national quiz on 17th</span>
                    </li>
                    <li class="flex items-start gap-1.5">
                        <span class="font-bold text-[#792B91]">3.</span>
                        <span class="text-[#858795]">Inter-school volleyball tournament on 25th</span>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Daily Attendance Overview Chart (Double Area Spline)
    const ctxAttendance = document.getElementById('dailyAttendanceChart');
    if (ctxAttendance) {
        const labels = ['Today', 'Yesterday', '07/04', '06/04', '05/04', '04/04', '03/04', '02/04'];
        new Chart(ctxAttendance, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Student',
                        data: [18, 25, 23, 30, 36, 42, 38, 48],
                        borderColor: '#F0523D',
                        backgroundColor: 'rgba(240, 82, 61, 0.45)',
                        fill: true,
                        tension: 0.45,
                        pointRadius: 4,
                        pointBackgroundColor: '#FFFFFF',
                        pointBorderColor: '#F0523D',
                        pointBorderWidth: 2,
                    },
                    {
                        label: 'Employee',
                        data: [12, 18, 14, 20, 28, 22, 26, 30],
                        borderColor: '#169F99',
                        backgroundColor: 'rgba(22, 159, 153, 0.45)',
                        fill: true,
                        tension: 0.45,
                        pointRadius: 3,
                        pointBackgroundColor: '#FFFFFF',
                        pointBorderColor: '#169F99',
                        pointBorderWidth: 2,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { mode: 'index', intersect: false }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 10, family: 'Inter' }, color: '#858795' }
                    },
                    y: {
                        beginAtZero: true,
                        max: 55,
                        grid: { color: '#F0F0F5' },
                        ticks: { font: { size: 10, family: 'Inter' }, color: '#858795', stepSize: 10 }
                    }
                }
            }
        });
    }

    // 2. Result Multi-Bar Chart
    const ctxResult = document.getElementById('resultChart');
    if (ctxResult) {
        new Chart(ctxResult, {
            type: 'bar',
            data: {
                labels: ['2023', '2024', '2025', '2026'],
                datasets: [
                    { label: 'F4', data: [85, 70, 78, 92], backgroundColor: '#397FD0', borderRadius: 2 },
                    { label: 'F3', data: [65, 55, 68, 80], backgroundColor: '#269FC1', borderRadius: 2 },
                    { label: 'F2', data: [75, 62, 70, 85], backgroundColor: '#F0523D', borderRadius: 2 },
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 9 }, color: '#858795' } },
                    y: { display: false, beginAtZero: true }
                }
            }
        });
    }

    // 3. Batch Area Spline Chart
    const ctxBatch = document.getElementById('batchChart');
    if (ctxBatch) {
        new Chart(ctxBatch, {
            type: 'line',
            data: {
                labels: ['2021', '2022', '2023', '2024', '2025', '2026'],
                datasets: [{
                    label: 'Batch Size',
                    data: [15, 28, 20, 45, 26, 38],
                    borderColor: '#269FC1',
                    backgroundColor: 'rgba(38, 159, 193, 0.25)',
                    fill: true,
                    tension: 0.5,
                    pointRadius: 4,
                    pointBackgroundColor: '#FFFFFF',
                    pointBorderColor: '#269FC1',
                    pointBorderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 9 }, color: '#858795' } },
                    y: { display: false, beginAtZero: true }
                }
            }
        });
    }
});
</script>
@endpush

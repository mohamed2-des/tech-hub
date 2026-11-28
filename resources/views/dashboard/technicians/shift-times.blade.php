@php
    $record = $getRecord();
    $user = $record->user ?? null;
    
    $shifts = $user && $user->shiftTimes 
        ? $user->shiftTimes()
            ->orderBy('day_week')
            ->get()
        : collect();
    
    $days = [
        1 => __('dashboard.technician.saturday'),
        2 => __('dashboard.technician.sunday'),
        3 => __('dashboard.technician.monday'),
        4 => __('dashboard.technician.tuesday'),
        5 => __('dashboard.technician.wednesday'),
        6 => __('dashboard.technician.thursday'),
        7 => __('dashboard.technician.friday'),
    ];
@endphp

@if($shifts->isEmpty())
    <div class="text-center py-12">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-800 mb-4">
            <svg class="w-8 h-8 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('dashboard.technician.no_shift_times') }}</p>
    </div>
@else
    <div class="space-y-3">
        @php
            $colors = [
                1 => ['bg' => 'bg-blue-50 dark:bg-blue-900/20', 'text' => 'text-blue-700 dark:text-blue-300', 'badge' => 'bg-blue-100 dark:bg-blue-900/40'],
                2 => ['bg' => 'bg-purple-50 dark:bg-purple-900/20', 'text' => 'text-purple-700 dark:text-purple-300', 'badge' => 'bg-purple-100 dark:bg-purple-900/40'],
                3 => ['bg' => 'bg-pink-50 dark:bg-pink-900/20', 'text' => 'text-pink-700 dark:text-pink-300', 'badge' => 'bg-pink-100 dark:bg-pink-900/40'],
                4 => ['bg' => 'bg-orange-50 dark:bg-orange-900/20', 'text' => 'text-orange-700 dark:text-orange-300', 'badge' => 'bg-orange-100 dark:bg-orange-900/40'],
                5 => ['bg' => 'bg-teal-50 dark:bg-teal-900/20', 'text' => 'text-teal-700 dark:text-teal-300', 'badge' => 'bg-teal-100 dark:bg-teal-900/40'],
                6 => ['bg' => 'bg-indigo-50 dark:bg-indigo-900/20', 'text' => 'text-indigo-700 dark:text-indigo-300', 'badge' => 'bg-indigo-100 dark:bg-indigo-900/40'],
                7 => ['bg' => 'bg-green-50 dark:bg-green-900/20', 'text' => 'text-green-700 dark:text-green-300', 'badge' => 'bg-green-100 dark:bg-green-900/40'],
            ];
        @endphp
        
        @foreach($shifts as $shift)
            @php
                $dayColor = $colors[$shift->day_week] ?? $colors[1];
            @endphp
            <div class="flex items-center justify-between gap-4 p-4 rounded-xl border-2 {{ $shift->is_active ? 'border-gray-300 dark:border-gray-600' : 'border-gray-200 dark:border-gray-700 opacity-50' }} {{ $dayColor['bg'] }} transition-all hover:shadow-lg">
                <!-- Day -->
                <div class="flex-shrink-0 min-w-[120px]">
                    <span class="text-base font-bold {{ $dayColor['text'] }}">
                        {{ $days[$shift->day_week] ?? '' }}
                    </span>
                </div>
                
                <!-- Time Range -->
                <div class="flex items-center gap-3 flex-1 flex-wrap sm:flex-nowrap">
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-mono font-semibold {{ $dayColor['text'] }} {{ $dayColor['badge'] }}">
                        <span class="text-xs opacity-75">{{ trans('dashboard.technician.from') }}</span>
                        @php
                            $fromTime = is_string($shift->from) ? substr($shift->from, 0, 5) : ($shift->from ? date('H:i', strtotime($shift->from)) : '--:--');
                        @endphp
                        {{ $fromTime }}
                    </span>
                    
                    <svg class="w-4 h-4 flex-shrink-0 {{ $dayColor['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                    
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-mono font-semibold {{ $dayColor['text'] }} {{ $dayColor['badge'] }}">
                        <span class="text-xs opacity-75">{{ trans('dashboard.technician.to') }}</span>
                        @php
                            $toTime = is_string($shift->to) ? substr($shift->to, 0, 5) : ($shift->to ? date('H:i', strtotime($shift->to)) : '--:--');
                        @endphp
                        {{ $toTime }}
                    </span>
                </div>
                
                <!-- Status -->
                <div class="flex-shrink-0">
                    @if($shift->is_active)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300 font-medium text-xs">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="hidden sm:inline">{{ __('dashboard.technician.active') }}</span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300 font-medium text-xs">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                            <span class="hidden sm:inline">{{ __('dashboard.technician.inactive') }}</span>
                        </span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endif

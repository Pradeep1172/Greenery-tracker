@extends('layouts.dashboard')
@section('title', 'Admin Dashboard')
@section('content')
<div class="space-y-6" x-data="dashboardAdmin()">

    {{-- Toast --}}
    <div x-show="toast.show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed top-6 right-6 z-[100] max-w-sm" x-cloak>
        <div class="bg-green-50 border border-green-200 text-green-800 dark:bg-green-900/40 dark:border-green-700 dark:text-green-300 rounded-2xl px-4 py-3.5 shadow-xl flex items-center gap-3">
            <i data-lucide="check-circle-2" class="w-5 h-5 text-green-500 shrink-0"></i>
            <span class="text-sm font-medium" x-text="toast.message"></span>
            <button @click="toast.show=false" class="ml-auto opacity-60 hover:opacity-100"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
    </div>

    {{-- Reject Modal (for dashboard) --}}
    <div x-show="rejectModal.open" class="fixed inset-0 z-50 flex items-center justify-center p-4" x-cloak>
        <div class="fixed inset-0 bg-gray-900/70 backdrop-blur-sm" @click="rejectModal.open = false"></div>
        <div x-show="rejectModal.open"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="relative bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full border border-gray-200 dark:border-gray-700 overflow-hidden z-10">
            <div class="h-1 bg-gradient-to-r from-red-500 to-rose-500"></div>
            <form :action="rejectModal.formAction" method="POST">
                @csrf
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Reject Registration</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Rejecting <span class="font-semibold" x-text="rejectModal.userName"></span>. Provide a reason:</p>
                    <textarea name="rejection_reason" rows="3" required placeholder="Reason for rejection..."
                        class="w-full px-3 py-2.5 text-sm border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent bg-white dark:bg-gray-700/50 text-gray-900 dark:text-white placeholder-gray-400 resize-none"></textarea>
                </div>
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700/40 flex justify-end gap-3 border-t border-gray-100 dark:border-gray-700">
                    <button type="button" @click="rejectModal.open=false" class="px-4 py-2 border border-gray-200 dark:border-gray-600 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 transition-colors">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl text-sm font-bold text-white bg-red-600 hover:bg-red-700 transition-colors">Confirm Rejection</button>
                </div>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div id="flash-msg" data-msg="{{ session('success') }}" class="hidden"></div>
    @endif
    {{-- Stats Grid --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
        <a href="{{ route('admin.users', ['status' => 'pending']) }}" class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 transform hover:-translate-y-1 transition-all duration-300 group cursor-pointer" data-aos="fade-up">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 p-3 rounded-xl"><i data-lucide="clock" class="w-5 h-5"></i></div>
                @if($stats['pending_users'] > 0)
                <span class="w-2.5 h-2.5 bg-amber-500 rounded-full animate-pulse"></span>
                @endif
            </div>
            <h3 class="text-3xl font-bold text-gray-900 dark:text-white mb-1">{{ $stats['pending_users'] }}</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Pending Approvals</p>
            <p class="text-xs text-amber-500 dark:text-amber-400 mt-2 font-medium group-hover:underline">Review now →</p>
        </a>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 transform hover:-translate-y-1 transition-all duration-300" data-aos="fade-up" data-aos-delay="100">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 p-3 rounded-xl"><i data-lucide="users" class="w-5 h-5"></i></div>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 dark:text-white mb-1">{{ $stats['approved_users'] }}</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Approved Users</p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 transform hover:-translate-y-1 transition-all duration-300" data-aos="fade-up" data-aos-delay="200">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 p-3 rounded-xl"><i data-lucide="calendar" class="w-5 h-5"></i></div>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 dark:text-white mb-1">{{ $stats['total_events'] }}</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Total Events</p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 transform hover:-translate-y-1 transition-all duration-300" data-aos="fade-up" data-aos-delay="300">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 p-3 rounded-xl"><i data-lucide="check-circle" class="w-5 h-5"></i></div>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 dark:text-white mb-1">{{ $stats['published_events'] }}</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Published Events</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6" data-aos="fade-up">
            <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Platform Overview</h4>
            <div class="relative h-64 w-full">
                <canvas id="overviewChart"></canvas>
            </div>
        </div>
        
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 flex flex-col" data-aos="fade-up" data-delay="100">
            <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Quick Actions</h4>
            <div class="space-y-3 flex-1 flex flex-col justify-center">
                <a href="{{ route('admin.users') }}" class="w-full flex items-center justify-between px-4 py-3 bg-gray-50 hover:bg-greenery-50 dark:bg-gray-700/50 dark:hover:bg-greenery-900/30 rounded-xl transition-colors border border-gray-200 dark:border-gray-600 hover:border-greenery-300 dark:hover:border-greenery-700">
                    <div class="flex items-center gap-3">
                        <i data-lucide="user-check" class="w-5 h-5 text-greenery-600 dark:text-greenery-400"></i>
                        <span class="font-medium text-gray-700 dark:text-gray-200">Review Registrations</span>
                    </div>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>
                </a>
                <a href="{{ route('admin.events') }}" class="w-full flex items-center justify-between px-4 py-3 bg-gray-50 hover:bg-greenery-50 dark:bg-gray-700/50 dark:hover:bg-greenery-900/30 rounded-xl transition-colors border border-gray-200 dark:border-gray-600 hover:border-greenery-300 dark:hover:border-greenery-700">
                    <div class="flex items-center gap-3">
                        <i data-lucide="list-tree" class="w-5 h-5 text-greenery-600 dark:text-greenery-400"></i>
                        <span class="font-medium text-gray-700 dark:text-gray-200">Manage Events</span>
                    </div>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden" data-aos="fade-up">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
            <h4 class="text-lg font-bold text-gray-900 dark:text-white">Pending Registrations</h4>
            @if($pendingUsers->isNotEmpty())
            <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400">{{ $pendingUsers->count() }} action required</span>
            @endif
        </div>
        
        @if($pendingUsers->isEmpty())
            <div class="p-12 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-700 mb-4 text-gray-400">
                    <i data-lucide="check-circle-2" class="w-8 h-8"></i>
                </div>
                <h5 class="text-lg font-medium text-gray-900 dark:text-white mb-1">All caught up!</h5>
                <p class="text-gray-500 dark:text-gray-400">There are no pending user registrations to review.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-700/50">
                            <th class="py-3 px-6 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">User</th>
                            <th class="py-3 px-6 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Role</th>
                            <th class="py-3 px-6 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Location</th>
                            <th class="py-3 px-6 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach($pendingUsers as $user)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <img class="h-8 w-8 rounded-full border border-gray-200 dark:border-gray-600 object-cover"
                                             src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=dcfce7&color=166534&bold=true" alt="">
                                        <div>
                                            <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $user->name }}</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium {{ $user->isProposer() ? 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }}">
                                        {{ $user->roleLabel() }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-sm text-gray-500 dark:text-gray-400">
                                    {{ $user->city }}, {{ $user->state }}
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <form action="{{ route('admin.users.approve', $user) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white text-xs font-bold rounded-lg shadow-sm transition-all hover:-translate-y-0.5">
                                                <i data-lucide="check" class="w-3.5 h-3.5"></i> Approve
                                            </button>
                                        </form>
                                        <button type="button"
                                                @click="openRejectModal('{{ route('admin.users.reject', $user) }}', '{{ addslashes($user->name) }}')"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/30 text-xs font-bold rounded-lg transition-all hover:-translate-y-0.5">
                                            <i data-lucide="x" class="w-3.5 h-3.5"></i> Reject
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                </table>
            </div>
        @endif
    </div>
</div>


<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('dashboardAdmin', () => ({
        toast: { show: false, message: '' },
        rejectModal: { open: false, formAction: '', userName: '' },
        init() {
            const flash = document.getElementById('flash-msg');
            if (flash) {
                this.toast.message = flash.dataset.msg;
                this.toast.show = true;
                setTimeout(() => { this.toast.show = false; }, 5000);
            }
            this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
        },
        openRejectModal(url, name) {
            this.rejectModal.formAction = url;
            this.rejectModal.userName = name;
            this.rejectModal.open = true;
        }
    }));
});
</script>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('overviewChart').getContext('2d');
    const isDark = document.documentElement.classList.contains('dark');
    
    Chart.defaults.color = isDark ? '#9ca3af' : '#6b7280';
    Chart.defaults.font.family = "'Inter', sans-serif";

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Pending', 'Approved', 'Events', 'Published'],
            datasets: [{
                label: 'Platform Metrics',
                data: [{{ $stats['pending_users'] }}, {{ $stats['approved_users'] }}, {{ $stats['total_events'] }}, {{ $stats['published_events'] }}],
                backgroundColor: [
                    'rgba(245, 158, 11, 0.6)',
                    'rgba(16, 185, 129, 0.6)',
                    'rgba(59, 130, 246, 0.6)',
                    'rgba(22, 163, 74, 0.6)'
                ],
                borderColor: [
                    'rgb(245, 158, 11)',
                    'rgb(16, 185, 129)',
                    'rgb(59, 130, 246)',
                    'rgb(22, 163, 74)'
                ],
                borderWidth: 1,
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { 
                    beginAtZero: true,
                    grid: { color: isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)' }
                },
                x: {
                    grid: { display: false }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
});
</script>
@endpush

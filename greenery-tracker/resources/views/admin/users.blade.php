@extends('layouts.dashboard')
@section('title', 'Manage Users')

@section('content')
<div class="space-y-6" x-data="userManager()">

    {{-- Toast Notification --}}
    <div x-show="toast.show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-[-16px]"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed top-6 right-6 z-[100] max-w-sm"
         x-cloak>
        <div :class="{
                'bg-green-50 border-green-200 text-green-800 dark:bg-green-900/40 dark:border-green-700 dark:text-green-300': toast.type === 'success',
                'bg-red-50 border-red-200 text-red-800 dark:bg-red-900/40 dark:border-red-700 dark:text-red-300': toast.type === 'error'
             }"
             class="border rounded-2xl px-4 py-3.5 shadow-xl flex items-start gap-3">
            <div :class="{ 'text-green-500': toast.type === 'success', 'text-red-500': toast.type === 'error' }" class="mt-0.5 shrink-0">
                <template x-if="toast.type === 'success'"><i data-lucide="check-circle-2" class="w-5 h-5"></i></template>
                <template x-if="toast.type === 'error'"><i data-lucide="alert-circle" class="w-5 h-5"></i></template>
            </div>
            <div>
                <p class="font-semibold text-sm" x-text="toast.title"></p>
                <p class="text-xs mt-0.5 opacity-80" x-text="toast.message"></p>
            </div>
            <button @click="toast.show = false" class="ml-auto -mt-0.5 opacity-60 hover:opacity-100 transition-opacity">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    </div>

    {{-- Reject Modal --}}
    <div x-show="rejectModal.open" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="flex items-center justify-center min-h-screen p-4">
            <div x-show="rejectModal.open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 class="fixed inset-0 bg-gray-900/70 backdrop-blur-sm" @click="rejectModal.open = false"></div>
            <div x-show="rejectModal.open"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="relative bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full border border-gray-200 dark:border-gray-700 overflow-hidden z-10">
                <div class="h-1 w-full bg-gradient-to-r from-red-500 to-rose-500"></div>
                <form :action="rejectModal.formAction" method="POST">
                    @csrf
                    <div class="p-6">
                        <div class="flex items-start gap-4 mb-5">
                            <div class="p-2.5 bg-red-100 dark:bg-red-900/30 rounded-xl text-red-600 dark:text-red-400 shrink-0">
                                <i data-lucide="user-x" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Reject Registration</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Provide a reason for rejecting <span class="font-medium text-gray-700 dark:text-gray-300" x-text="rejectModal.userName"></span>'s registration.</p>
                            </div>
                        </div>
                        <textarea name="rejection_reason" rows="3"
                            class="w-full px-3 py-2.5 text-sm border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent bg-white dark:bg-gray-700/50 text-gray-900 dark:text-white placeholder-gray-400 resize-none transition-all"
                            required placeholder="e.g. Insufficient verification information provided..."></textarea>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700/40 flex justify-end gap-3 border-t border-gray-100 dark:border-gray-700">
                        <button type="button" @click="rejectModal.open = false"
                            class="px-4 py-2 border border-gray-200 dark:border-gray-600 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-5 py-2 border border-transparent rounded-xl text-sm font-bold text-white bg-red-600 hover:bg-red-700 transition-colors shadow-sm shadow-red-200 dark:shadow-red-900/30">
                            Confirm Rejection
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Manage Users</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Approve, reject and monitor all registered users</p>
        </div>
        <div class="flex items-center gap-2">
            @php $pending = $users->where('status', 'pending')->count(); @endphp
            @if($pending > 0)
            <a href="{{ route('admin.users', ['status' => 'pending']) }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-700 rounded-xl text-sm font-semibold hover:bg-amber-100 dark:hover:bg-amber-900/50 transition-colors">
                <i data-lucide="bell" class="w-4 h-4"></i>
                {{ $pending }} pending
            </a>
            @endif
        </div>
    </div>

    {{-- Server Flash Messages --}}
    @if(session('success'))
        <div id="flash-success" data-msg="{{ session('success') }}" class="hidden"></div>
    @endif

    {{-- Search & Filter Bar --}}
    <form method="GET" action="{{ route('admin.users') }}" class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-4 flex flex-col sm:flex-row gap-3 shadow-sm">
        <div class="relative flex-1">
            <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search by name or email..."
                   class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700/50 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-green-500 focus:border-transparent focus:bg-white dark:focus:bg-gray-700 transition-all">
        </div>
        <select name="status" class="px-3 py-2.5 text-sm border border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700/50 text-gray-700 dark:text-gray-300 focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
            <option value="">All Status</option>
            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
            <option value="approved" @selected(request('status') === 'approved')>Approved</option>
            <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
        </select>
        <select name="role" class="px-3 py-2.5 text-sm border border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700/50 text-gray-700 dark:text-gray-300 focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
            <option value="">All Roles</option>
            <option value="citizen" @selected(request('role') === 'citizen')>Volunteer</option>
            <option value="proposer" @selected(request('role') === 'proposer')>Event Proposer</option>
        </select>
        <button type="submit" class="px-5 py-2.5 bg-gray-900 dark:bg-white text-white dark:text-gray-900 text-sm font-semibold rounded-xl hover:bg-gray-700 dark:hover:bg-gray-100 transition-colors shrink-0">
            Filter
        </button>
        @if(request()->hasAny(['search', 'status', 'role']))
            <a href="{{ route('admin.users') }}" class="px-4 py-2.5 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition-colors shrink-0">
                Clear
            </a>
        @endif
    </form>

    {{-- Users Table --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50 border-b border-gray-100 dark:border-gray-700">
                        <th class="py-3.5 px-6 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">User</th>
                        <th class="py-3.5 px-6 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Role</th>
                        <th class="py-3.5 px-6 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider hidden md:table-cell">Location</th>
                        <th class="py-3.5 px-6 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="py-3.5 px-6 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50/60 dark:hover:bg-gray-700/30 transition-colors group">
                            {{-- User --}}
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img class="h-9 w-9 rounded-full object-cover border-2 border-gray-100 dark:border-gray-600 shadow-sm"
                                         src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=dcfce7&color=166534&bold=true" alt="">
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $user->name }}</p>
                                        <p class="text-xs text-gray-400 dark:text-gray-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            {{-- Role --}}
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium
                                    {{ $user->isProposer()
                                        ? 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400'
                                        : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }}">
                                    <i data-lucide="{{ $user->isProposer() ? 'building-2' : 'user' }}" class="w-3 h-3"></i>
                                    {{ $user->roleLabel() }}
                                </span>
                            </td>
                            {{-- Location --}}
                            <td class="py-4 px-6 text-sm text-gray-500 dark:text-gray-400 hidden md:table-cell">
                                {{ $user->city }}, {{ $user->state }}
                            </td>
                            {{-- Status --}}
                            <td class="py-4 px-6">
                                @if($user->status === 'approved')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-green-50 text-green-700 dark:bg-green-900/30 dark:text-green-400">
                                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Approved
                                    </span>
                                @elseif($user->status === 'pending')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400">
                                        <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span> Pending
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-red-50 text-red-700 dark:bg-red-900/30 dark:text-red-400">
                                        <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span> Rejected
                                    </span>
                                @endif
                            </td>
                            {{-- Actions --}}
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-end gap-2">
                                    @if($user->status === 'pending')
                                        <form action="{{ route('admin.users.approve', $user) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white text-xs font-bold rounded-lg shadow-sm shadow-green-200 dark:shadow-green-900/30 transition-all hover:-translate-y-0.5">
                                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                                Approve
                                            </button>
                                        </form>
                                        <button type="button"
                                                @click="openRejectModal('{{ route('admin.users.reject', $user) }}', '{{ $user->name }}')"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/30 text-xs font-bold rounded-lg transition-all hover:-translate-y-0.5">
                                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                            Reject
                                        </button>
                                    @elseif($user->status === 'approved')
                                        <span class="text-xs text-gray-400 dark:text-gray-500 italic flex items-center gap-1">
                                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-green-400"></i> Active
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-400 dark:text-gray-500 italic flex items-center gap-1">
                                            <i data-lucide="ban" class="w-3.5 h-3.5 text-red-400"></i> Rejected
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-gray-400">
                                        <i data-lucide="users" class="w-7 h-7"></i>
                                    </div>
                                    <p class="text-gray-500 dark:text-gray-400 font-medium">No users found</p>
                                    <p class="text-sm text-gray-400 dark:text-gray-500">Try adjusting your search or filter criteria</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">
            {{ $users->links('pagination::tailwind') }}
        </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('userManager', () => ({
        toast: { show: false, title: '', message: '', type: 'success' },
        rejectModal: { open: false, formAction: '', userName: '' },

        init() {
            // Check for server-side flash
            const flash = document.getElementById('flash-success');
            if (flash) {
                this.showToast('Action Successful', flash.dataset.msg, 'success');
            }
            // Re-init icons after Alpine renders
            this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
        },

        openRejectModal(url, name) {
            this.rejectModal.formAction = url;
            this.rejectModal.userName = name;
            this.rejectModal.open = true;
        },

        showToast(title, message, type = 'success') {
            this.toast = { show: true, title, message, type };
            setTimeout(() => { this.toast.show = false; }, 5000);
        }
    }));
});
</script>
@endsection

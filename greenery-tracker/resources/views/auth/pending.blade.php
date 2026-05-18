@extends('layouts.auth')
@section('title', 'Pending Approval')

@section('content')
<div class="premium-glass glass-sweep rounded-3xl overflow-hidden flex flex-col w-full max-w-xl shadow-[0_30px_100px_-10px_rgba(0,0,0,0.8)] animate-fade-up my-auto h-auto relative border border-greenery-500/20">
    
    <!-- Top Green Highlight -->
    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-greenery-500 via-emerald-400 to-greenery-600"></div>

    <div class="p-10 text-center relative z-10 flex flex-col items-center">
        
        <!-- Animated Success/Pending Badge -->
        <div class="relative mb-8 mt-4 group">
            <div class="absolute inset-0 bg-greenery-500 rounded-full filter blur-xl opacity-20 animate-pulse"></div>
            <div class="w-24 h-24 bg-white/5 border border-white/10 rounded-full flex items-center justify-center backdrop-blur-md relative z-10 shadow-2xl transition-transform duration-500 group-hover:scale-110">
                <i data-lucide="clock-4" class="w-10 h-10 text-greenery-400"></i>
            </div>
            <!-- Checkmark positioned on edge -->
            <div class="absolute -bottom-1 -right-1 bg-gradient-to-br from-greenery-400 to-emerald-600 rounded-full p-1.5 shadow-[0_0_15px_rgba(34,197,94,0.5)] z-20">
                <i data-lucide="check" class="w-4 h-4 text-white"></i>
            </div>
        </div>

        <h2 class="text-3xl font-heading font-extrabold text-white mb-3 tracking-tight">Account Under Review</h2>
        <p class="text-gray-300 font-light leading-relaxed mb-8">
            Thank you for registering, <span class="font-semibold text-white">{{ Auth::user()->name ?? 'User' }}</span>. Your account creation was successful and is currently pending administrator approval.
        </p>

        <!-- Information Card -->
        <div class="w-full bg-black/40 border border-white/5 rounded-2xl p-6 text-left space-y-5 mb-8 shadow-inner">
            <div class="flex items-start gap-4">
                <div class="p-2 bg-greenery-500/10 rounded-lg text-greenery-400 shrink-0">
                    <i data-lucide="mail-check" class="w-5 h-5"></i>
                </div>
                <div>
                    <h4 class="text-white text-sm font-semibold mb-1">Approval Notification</h4>
                    <p class="text-xs text-gray-400 leading-relaxed">You will receive an email as soon as your account is verified. This process ensures the authenticity of our community.</p>
                </div>
            </div>
            
            <div class="h-px w-full bg-gradient-to-r from-transparent via-white/10 to-transparent"></div>
            
            <div class="flex items-start gap-4">
                <div class="p-2 bg-blue-500/10 rounded-lg text-blue-400 shrink-0">
                    <i data-lucide="hourglass" class="w-5 h-5"></i>
                </div>
                <div>
                    <h4 class="text-white text-sm font-semibold mb-1">Estimated Time</h4>
                    <p class="text-xs text-gray-400 leading-relaxed">Most accounts are reviewed within 1-2 business days. Organizations may take slightly longer.</p>
                </div>
            </div>
        </div>

        <!-- Action / Support -->
        <div class="flex flex-col sm:flex-row items-center gap-4 w-full">
            <a href="{{ route('home') }}" class="w-full relative overflow-hidden bg-white/5 border border-white/10 text-white px-6 py-3.5 rounded-xl font-semibold text-sm hover:bg-white/10 hover:border-white/20 transition-all duration-300 flex justify-center items-center gap-2 group">
                <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform text-gray-400"></i>
                Return Home
            </a>
            <form action="{{ route('logout') }}" method="POST" class="w-full">
                @csrf
                <button type="submit" class="w-full premium-btn text-white px-6 py-3.5 rounded-xl font-bold text-sm shadow-[0_0_15px_rgba(34,197,94,0.3)] hover:shadow-[0_0_25px_rgba(34,197,94,0.5)] transform hover:-translate-y-0.5 transition-all duration-300 flex justify-center items-center gap-2">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                    Sign Out
                </button>
            </form>
        </div>
        
    </div>
</div>
@endsection

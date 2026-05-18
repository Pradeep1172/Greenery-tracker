@extends('layouts.auth')
@section('title', 'Register')

@section('content')
<div class="premium-glass glass-sweep rounded-3xl overflow-hidden flex flex-col md:flex-row w-full max-w-5xl shadow-[0_30px_100px_-10px_rgba(0,0,0,0.8)] animate-fade-up my-auto h-auto md:max-h-[90vh]">
    
    <!-- Left Side: Visual Context (40%) -->
    <div class="w-full md:w-5/12 p-8 lg:p-10 flex flex-col justify-between relative overflow-hidden border-r border-white/5 hidden md:flex bg-gradient-to-br from-greenery-900/60 to-black/80">
        <!-- Parallax Background Effects -->
        <div class="absolute -top-32 -left-32 w-80 h-80 bg-greenery-500 rounded-full mix-blend-screen filter blur-[100px] opacity-20 animate-float" style="animation-duration: 15s;"></div>
        <div class="absolute bottom-0 right-0 w-64 h-64 bg-emerald-600 rounded-full mix-blend-screen filter blur-[80px] opacity-10 animate-float" style="animation-duration: 12s; animation-delay: 2s;"></div>
        
        <div class="relative z-10">
            <div class="bg-white/10 p-2.5 rounded-xl backdrop-blur-md border border-white/10 inline-flex shadow-[0_0_30px_rgba(255,255,255,0.1)] mb-8 transform hover:scale-105 transition-transform duration-500">
                <i data-lucide="leaf" class="w-6 h-6 text-greenery-400 drop-shadow-[0_0_10px_rgba(74,222,128,0.5)]"></i>
            </div>
            
            <h2 class="text-3xl lg:text-4xl font-heading font-extrabold text-white mb-4 leading-tight tracking-tight drop-shadow-lg min-h-[110px]"
                x-data="{ 
                    texts: ['Plant today.', 'Track your impact.', 'Build a legacy.'], 
                    text: '', 
                    i: 0, 
                    j: 0, 
                    isDeleting: false,
                    delay: 150
                }" 
                x-init="
                    const type = () => {
                        let current = texts[i % texts.length];
                        
                        if (!isDeleting && j <= current.length) {
                            text = current.substring(0, j);
                            j++;
                            delay = 100;
                        } else if (isDeleting && j >= 0) {
                            text = current.substring(0, j);
                            j--;
                            delay = 30;
                        }
                        
                        if (j === current.length + 1) {
                            isDeleting = true;
                            delay = 2500;
                        } else if (j === -1) {
                            isDeleting = false;
                            i++;
                            j = 0;
                            delay = 600;
                        }
                        setTimeout(type, delay);
                    };
                    setTimeout(type, 800);
                ">
                Plant a tree.<br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-greenery-400 to-emerald-300" x-text="text"></span><span class="animate-[pulse_1.2s_ease-in-out_infinite] text-greenery-400 opacity-80">|</span>
            </h2>
            <p class="text-gray-300 text-sm leading-relaxed font-light mb-8 max-w-sm mt-4">
                Join a platform dedicated to real environmental change. Organize drives, track growth, and volunteer globally.
            </p>
            
            <div class="space-y-5">
                <div class="flex items-start gap-4 animate-fade-in" style="animation-delay: 0.2s; animation-fill-mode: both;">
                    <div class="bg-greenery-500/10 p-2.5 rounded-lg border border-greenery-500/20 text-greenery-400 shadow-[0_0_15px_rgba(34,197,94,0.1)]">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h4 class="text-white text-sm font-bold mb-0.5">Verified Organizations</h4>
                        <p class="text-gray-400 text-xs font-light leading-relaxed">All proposals are reviewed for authenticity.</p>
                    </div>
                </div>
                <div class="flex items-start gap-4 animate-fade-in" style="animation-delay: 0.3s; animation-fill-mode: both;">
                    <div class="bg-emerald-500/10 p-2.5 rounded-lg border border-emerald-500/20 text-emerald-400 shadow-[0_0_15px_rgba(52,211,153,0.1)]">
                        <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h4 class="text-white text-sm font-bold mb-0.5">Impact Tracking</h4>
                        <p class="text-gray-400 text-xs font-light leading-relaxed">Monitor the survival lifecycle of planted trees.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Side: Form (60%) -->
    <div class="w-full md:w-7/12 p-6 lg:p-10 relative z-10 bg-[#0a0f16]/60 backdrop-blur-2xl overflow-y-auto custom-scrollbar">
        <div class="max-w-xl mx-auto">
            <div class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-2 animate-fade-in border-b border-white/5 pb-4" style="animation-delay: 0.1s; animation-fill-mode: both;">
                <div>
                    <h3 class="text-2xl font-heading font-bold text-white mb-1 tracking-tight">Create an account</h3>
                    <p class="text-gray-400 text-sm">
                        Already registered? 
                        <a href="{{ route('login') }}" class="text-greenery-400 font-medium hover:text-greenery-300 transition-colors drop-shadow-[0_0_8px_rgba(74,222,128,0.2)] hover:drop-shadow-[0_0_12px_rgba(74,222,128,0.5)]">Sign in</a>
                    </p>
                </div>
            </div>

            <form action="{{ route('register.post') }}" method="POST" x-data="{ role: '{{ old('role', 'citizen') }}', isSubmitting: false }" @submit="isSubmitting = true" class="space-y-5">
                @csrf
                
                <!-- Compact Role Selection -->
                <div class="animate-fade-in" style="animation-delay: 0.15s; animation-fill-mode: both;">
                    <label class="block text-[10px] font-bold text-gray-500 mb-2.5 uppercase tracking-widest">Select Account Type</label>
                    <div class="flex gap-3">
                        <label class="relative cursor-pointer group flex-1">
                            <input type="radio" name="role" value="proposer" x-model="role" class="peer sr-only">
                            <div class="p-3 rounded-xl border border-white/10 bg-white/5 transition-all duration-300 peer-checked:bg-greenery-500/10 peer-checked:border-greenery-500/50 hover:bg-white/10">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 rounded-lg bg-black/40 text-gray-400 peer-checked:text-greenery-400 transition-colors duration-300">
                                        <i data-lucide="building-2" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <span class="block text-sm font-bold text-white leading-tight">Organization</span>
                                        <span class="block text-[10px] text-gray-400 font-light">Manage drives</span>
                                    </div>
                                </div>
                            </div>
                            <div class="absolute top-3 right-3 text-greenery-500 opacity-0 peer-checked:opacity-100 transition-opacity duration-300 scale-75 peer-checked:scale-100">
                                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                            </div>
                        </label>

                        <label class="relative cursor-pointer group flex-1">
                            <input type="radio" name="role" value="citizen" x-model="role" class="peer sr-only">
                            <div class="p-3 rounded-xl border border-white/10 bg-white/5 transition-all duration-300 peer-checked:bg-greenery-500/10 peer-checked:border-greenery-500/50 hover:bg-white/10">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 rounded-lg bg-black/40 text-gray-400 peer-checked:text-greenery-400 transition-colors duration-300">
                                        <i data-lucide="user" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <span class="block text-sm font-bold text-white leading-tight">Volunteer</span>
                                        <span class="block text-[10px] text-gray-400 font-light">Join events</span>
                                    </div>
                                </div>
                            </div>
                            <div class="absolute top-3 right-3 text-greenery-500 opacity-0 peer-checked:opacity-100 transition-opacity duration-300 scale-75 peer-checked:scale-100">
                                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                            </div>
                        </label>
                    </div>
                    @error('role')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                <!-- Proposer Fields -->
                <div x-show="role === 'proposer'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform -translate-y-2" x-transition:enter-end="opacity-100 transform translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 transform translate-y-0" x-transition:leave-end="opacity-0 transform -translate-y-2" x-cloak>
                    <div class="p-4 bg-black/30 rounded-xl border border-white/5 space-y-4 shadow-inner mb-2">
                        <div class="flex items-center gap-2 mb-1">
                            <i data-lucide="building" class="w-4 h-4 text-greenery-400"></i>
                            <h4 class="text-white font-medium text-sm">Organization Details</h4>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="relative group">
                                <select name="organization_type" id="org_type" class="peer block w-full px-3 pt-5 pb-2 text-sm text-white bg-white/5 border border-white/10 rounded-lg appearance-none focus:outline-none focus:ring-1 focus:ring-greenery-500 focus:border-greenery-500 focus:bg-white/10 transition-all shadow-inner hover:border-white/20">
                                    <option value="" class="bg-gray-900">Select type</option>
                                    @foreach($organizationTypes as $value => $label)
                                        <option value="{{ $value }}" @selected(old('organization_type') === $value) class="bg-gray-900">{{ $label }}</option>
                                    @endforeach
                                </select>
                                <label for="org_type" class="absolute text-[10px] text-greenery-400 transform -translate-y-2.5 top-3 z-10 left-3 font-medium pointer-events-none">Org Type</label>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-400">
                                    <i data-lucide="chevron-down" class="w-3 h-3"></i>
                                </div>
                                @error('organization_type')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                            </div>
                            
                            <div class="relative group">
                                <input type="text" id="org_name" name="organization_name" value="{{ old('organization_name') }}" class="peer block w-full px-3 pt-5 pb-2 text-sm text-white bg-white/5 border border-white/10 rounded-lg appearance-none focus:outline-none focus:ring-1 focus:ring-greenery-500 focus:border-greenery-500 focus:bg-white/10 transition-all shadow-inner hover:border-white/20" placeholder=" " />
                                <label for="org_name" class="absolute text-gray-400 duration-300 transform -translate-y-2.5 scale-75 top-4 z-10 origin-[0] left-3 peer-focus:text-greenery-400 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-2.5 font-medium pointer-events-none text-sm">Organization Name</label>
                                @error('organization_name')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Form Grid (Compact) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 animate-fade-in" style="animation-delay: 0.2s; animation-fill-mode: both;">
                    
                    <div class="relative group">
                        <input type="text" id="name" name="name" required value="{{ old('name') }}" class="peer block w-full px-3 pt-5 pb-2 text-sm text-white bg-white/5 border border-white/10 rounded-lg appearance-none focus:outline-none focus:ring-1 focus:ring-greenery-500 focus:border-greenery-500 focus:bg-white/10 transition-all shadow-inner hover:border-white/20" placeholder=" " />
                        <label for="name" class="absolute text-gray-400 duration-300 transform -translate-y-2.5 scale-75 top-4 z-10 origin-[0] left-3 peer-focus:text-greenery-400 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-2.5 font-medium pointer-events-none text-sm">Full Name</label>
                        @error('name')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <div class="relative group">
                        <input type="email" id="email" name="email" required value="{{ old('email') }}" class="peer block w-full px-3 pt-5 pb-2 text-sm text-white bg-white/5 border border-white/10 rounded-lg appearance-none focus:outline-none focus:ring-1 focus:ring-greenery-500 focus:border-greenery-500 focus:bg-white/10 transition-all shadow-inner hover:border-white/20" placeholder=" " />
                        <label for="email" class="absolute text-gray-400 duration-300 transform -translate-y-2.5 scale-75 top-4 z-10 origin-[0] left-3 peer-focus:text-greenery-400 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-2.5 font-medium pointer-events-none text-sm">Email Address</label>
                        @error('email')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <div class="relative group">
                        <input type="password" id="password" name="password" required class="peer block w-full px-3 pt-5 pb-2 text-sm text-white bg-white/5 border border-white/10 rounded-lg appearance-none focus:outline-none focus:ring-1 focus:ring-greenery-500 focus:border-greenery-500 focus:bg-white/10 transition-all shadow-inner hover:border-white/20" placeholder=" " />
                        <label for="password" class="absolute text-gray-400 duration-300 transform -translate-y-2.5 scale-75 top-4 z-10 origin-[0] left-3 peer-focus:text-greenery-400 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-2.5 font-medium pointer-events-none text-sm">Password</label>
                        @error('password')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <div class="relative group">
                        <input type="password" id="password_confirmation" name="password_confirmation" required class="peer block w-full px-3 pt-5 pb-2 text-sm text-white bg-white/5 border border-white/10 rounded-lg appearance-none focus:outline-none focus:ring-1 focus:ring-greenery-500 focus:border-greenery-500 focus:bg-white/10 transition-all shadow-inner hover:border-white/20" placeholder=" " />
                        <label for="password_confirmation" class="absolute text-gray-400 duration-300 transform -translate-y-2.5 scale-75 top-4 z-10 origin-[0] left-3 peer-focus:text-greenery-400 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-2.5 font-medium pointer-events-none text-sm">Confirm Password</label>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 animate-fade-in" style="animation-delay: 0.25s; animation-fill-mode: both;">
                    <div class="relative group">
                        <input type="text" id="phone" name="phone" required value="{{ old('phone') }}" class="peer block w-full px-3 pt-5 pb-2 text-sm text-white bg-white/5 border border-white/10 rounded-lg appearance-none focus:outline-none focus:ring-1 focus:ring-greenery-500 focus:border-greenery-500 focus:bg-white/10 transition-all shadow-inner hover:border-white/20" placeholder=" " />
                        <label for="phone" class="absolute text-gray-400 duration-300 transform -translate-y-2.5 scale-75 top-4 z-10 origin-[0] left-3 peer-focus:text-greenery-400 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-2.5 font-medium pointer-events-none text-sm">Phone</label>
                        @error('phone')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div class="relative group">
                        <input type="text" id="city" name="city" required value="{{ old('city') }}" class="peer block w-full px-3 pt-5 pb-2 text-sm text-white bg-white/5 border border-white/10 rounded-lg appearance-none focus:outline-none focus:ring-1 focus:ring-greenery-500 focus:border-greenery-500 focus:bg-white/10 transition-all shadow-inner hover:border-white/20" placeholder=" " />
                        <label for="city" class="absolute text-gray-400 duration-300 transform -translate-y-2.5 scale-75 top-4 z-10 origin-[0] left-3 peer-focus:text-greenery-400 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-2.5 font-medium pointer-events-none text-sm">City</label>
                        @error('city')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div class="relative group">
                        <input type="text" id="state" name="state" required value="{{ old('state') }}" class="peer block w-full px-3 pt-5 pb-2 text-sm text-white bg-white/5 border border-white/10 rounded-lg appearance-none focus:outline-none focus:ring-1 focus:ring-greenery-500 focus:border-greenery-500 focus:bg-white/10 transition-all shadow-inner hover:border-white/20" placeholder=" " />
                        <label for="state" class="absolute text-gray-400 duration-300 transform -translate-y-2.5 scale-75 top-4 z-10 origin-[0] left-3 peer-focus:text-greenery-400 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-2.5 font-medium pointer-events-none text-sm">State</label>
                        @error('state')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="mt-6 pt-5 border-t border-white/10 flex items-center justify-between gap-4 animate-fade-in" style="animation-delay: 0.3s; animation-fill-mode: both;">
                    <p class="text-[11px] text-gray-400 max-w-[200px] hidden sm:block leading-tight">
                        By registering, you agree to our <a href="#" class="text-greenery-400 hover:underline">Terms</a> and <a href="#" class="text-greenery-400 hover:underline">Privacy Policy</a>.
                    </p>
                    <button type="submit" :disabled="isSubmitting" :class="{ 'opacity-80 cursor-wait': isSubmitting }" class="w-full sm:w-auto relative overflow-hidden bg-gradient-to-br from-greenery-500 to-emerald-700 text-white px-8 py-3 rounded-xl font-bold text-sm shadow-[0_0_15px_rgba(34,197,94,0.3)] hover:shadow-[0_0_25px_rgba(34,197,94,0.5)] transform hover:-translate-y-0.5 transition-all duration-300 group ml-auto">
                        <span x-show="!isSubmitting" class="relative z-10 flex items-center justify-center gap-2">
                            Create Account
                            <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                        </span>
                        <span x-show="isSubmitting" class="relative z-10 flex items-center justify-center gap-2" x-cloak>
                            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            Creating Account & Sending OTP...
                        </span>
                        <div class="absolute inset-0 h-full w-full bg-gradient-to-br from-emerald-400 to-greenery-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Custom scrollbar for form area if needed on small screens */
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.02);
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.2);
    }
</style>
@endsection

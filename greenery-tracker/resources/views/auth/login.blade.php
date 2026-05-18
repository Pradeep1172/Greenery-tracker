@extends('layouts.auth')
@section('title', 'Sign In')

@section('content')
<div class="premium-glass glass-sweep rounded-[2rem] overflow-hidden flex flex-col md:flex-row w-full max-w-4xl shadow-2xl animate-fade-up" style="animation-duration: 0.8s;">
    
    <!-- Left Side: Visual / Brand Context -->
    <div class="w-full md:w-5/12 p-10 md:p-12 flex flex-col justify-between relative overflow-hidden border-r border-white/5">
        <!-- Abstract glowing orb -->
        <div class="absolute -top-24 -left-24 w-64 h-64 bg-greenery-500 rounded-full mix-blend-screen filter blur-[80px] opacity-40"></div>
        <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-emerald-600 rounded-full mix-blend-screen filter blur-[80px] opacity-40"></div>
        
        <div class="relative z-10">
            <div class="bg-white/10 p-3 rounded-2xl backdrop-blur-md border border-white/10 inline-flex shadow-xl mb-10">
                <i data-lucide="leaf" class="w-8 h-8 text-greenery-400"></i>
            </div>
            
            <h2 class="text-4xl lg:text-5xl font-heading font-extrabold text-white mb-6 leading-tight tracking-tight min-h-[120px]"
                x-data="{ 
                    texts: ['Ready to plant?', 'Track your impact.', 'Welcome back.'], 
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
                <span x-text="text"></span><span class="animate-[pulse_1.2s_ease-in-out_infinite] text-greenery-400 opacity-80">|</span>
            </h2>
            <p class="text-gray-300 text-lg leading-relaxed font-light">
                Sign in to continue tracking your impact and connecting with the GreeneryTracker community.
            </p>
        </div>
        
        <div class="relative z-10 mt-12 pt-8 border-t border-white/10">
            <div class="flex items-center gap-4">
                <div class="flex -space-x-3">
                    <img class="w-10 h-10 rounded-full border-2 border-gray-800" src="https://ui-avatars.com/api/?name=Alex&background=111827&color=fff" alt="">
                    <img class="w-10 h-10 rounded-full border-2 border-gray-800" src="https://ui-avatars.com/api/?name=Sarah&background=064e3b&color=fff" alt="">
                    <img class="w-10 h-10 rounded-full border-2 border-gray-800" src="https://ui-avatars.com/api/?name=Mike&background=047857&color=fff" alt="">
                </div>
                <p class="text-sm text-gray-400 font-medium">Join <span class="text-white">2,000+</span> others</p>
            </div>
        </div>
    </div>

    <!-- Right Side: Form -->
    <div class="w-full md:w-7/12 p-8 md:p-14 relative z-10 bg-gray-900/30">
        <div class="max-w-md mx-auto">
            <div class="mb-10">
                <h3 class="text-2xl font-bold text-white mb-2">Sign In</h3>
                <p class="text-gray-400">
                    Don't have an account? 
                    <a href="{{ route('register') }}" class="text-greenery-400 font-semibold hover:text-greenery-300 transition-colors">Create one</a>
                </p>
            </div>

            <form action="{{ route('login.post') }}" method="POST" x-data="{ isSubmitting: false }" @submit="isSubmitting = true" class="space-y-6">
                @csrf
                <div class="space-y-4">
                    <div class="relative group">
                        <input type="email" id="email" name="email" required value="{{ old('email') }}" class="peer block w-full px-4 pt-7 pb-3 text-white bg-white/5 border border-white/10 rounded-xl appearance-none focus:outline-none focus:ring-1 focus:ring-greenery-500 focus:border-greenery-500 focus:bg-white/10 transition-all shadow-inner hover:border-white/20" placeholder=" " />
                        <label for="email" class="absolute text-gray-400 duration-300 transform -translate-y-3 scale-75 top-5 z-10 origin-[0] left-4 peer-focus:text-greenery-400 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-3 font-medium pointer-events-none">Email Address</label>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none opacity-0 peer-focus:opacity-100 transition-opacity text-greenery-500"><i data-lucide="mail" class="w-4 h-4"></i></div>
                        @error('email')<p class="mt-2 text-sm text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <div class="relative group">
                        <input type="password" id="password" name="password" required class="peer block w-full px-4 pt-7 pb-3 text-white bg-white/5 border border-white/10 rounded-xl appearance-none focus:outline-none focus:ring-1 focus:ring-greenery-500 focus:border-greenery-500 focus:bg-white/10 transition-all shadow-inner hover:border-white/20" placeholder=" " />
                        <label for="password" class="absolute text-gray-400 duration-300 transform -translate-y-3 scale-75 top-5 z-10 origin-[0] left-4 peer-focus:text-greenery-400 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-3 font-medium pointer-events-none">Password</label>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none opacity-0 peer-focus:opacity-100 transition-opacity text-greenery-500"><i data-lucide="lock" class="w-4 h-4"></i></div>
                        @error('password')<p class="mt-2 text-sm text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <div class="relative flex items-center justify-center w-5 h-5 border border-white/20 rounded bg-white/5 group-hover:border-greenery-500/50 transition-colors">
                            <input type="checkbox" name="remember" class="peer sr-only">
                            <i data-lucide="check" class="w-3 h-3 text-greenery-400 opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                        </div>
                        <span class="text-gray-400 group-hover:text-gray-300 transition-colors">Remember me</span>
                    </label>
                    <a href="#" class="text-gray-400 hover:text-greenery-400 transition-colors font-medium">Forgot password?</a>
                </div>

                <div class="pt-4">
                    <button type="submit" :disabled="isSubmitting" :class="{ 'opacity-80 cursor-wait': isSubmitting }" class="premium-btn w-full text-white px-8 py-4 rounded-xl font-bold text-lg flex justify-center items-center gap-2 relative overflow-hidden group">
                        <span x-show="!isSubmitting" class="flex justify-center items-center gap-2">
                            Sign In to Dashboard
                            <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                        </span>
                        <span x-show="isSubmitting" class="flex items-center gap-2" x-cloak>
                            <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            Authenticating...
                        </span>
                    </button>
                </div>
            </form>
            
            <div class="mt-8 text-center border-t border-white/10 pt-8">
                <p class="text-xs text-gray-500">By signing in, you agree to our <a href="#" class="text-gray-400 hover:text-white">Terms of Service</a> and <a href="#" class="text-gray-400 hover:text-white">Privacy Policy</a>.</p>
            </div>
        </div>
    </div>
</div>
@endsection

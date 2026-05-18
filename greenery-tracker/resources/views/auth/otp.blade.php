@extends('layouts.auth')
@section('title', 'Verify Your Email (OTP)')

@section('content')
<div x-data="otpComponent()" class="relative w-full max-w-lg mx-auto">
    
    <!-- Top Animated Toast for Notifications -->
    <div x-show="toast.show" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform -translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform translate-y-0"
         x-transition:leave-end="opacity-0 transform -translate-y-4"
         class="absolute -top-16 left-0 right-0 z-50 flex justify-center" x-cloak>
        <div :class="{
                'bg-greenery-500/10 border-greenery-500/30 text-greenery-400': toast.type === 'success',
                'bg-red-500/10 border-red-500/30 text-red-400': toast.type === 'error',
                'bg-blue-500/10 border-blue-500/30 text-blue-400': toast.type === 'info'
             }" 
             class="border backdrop-blur-md rounded-full px-6 py-2.5 text-sm font-medium shadow-lg flex items-center gap-2">
            <i data-lucide="info" class="w-4 h-4"></i>
            <span x-text="toast.message"></span>
        </div>
    </div>

    <!-- Main Card -->
    <div class="premium-glass glass-sweep rounded-3xl overflow-hidden flex flex-col w-full shadow-[0_30px_100px_-10px_rgba(0,0,0,0.8)] animate-fade-up relative border border-greenery-500/20">
        
        <!-- Top Highlight -->
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-greenery-500 via-emerald-400 to-greenery-600"></div>

        <div class="p-8 sm:p-10 text-center relative z-10 flex flex-col items-center">
            
            <!-- Animated OTP Icon -->
            <div class="relative mb-6 sm:mb-8 group">
                <div class="absolute inset-0 bg-greenery-500 rounded-full filter blur-xl opacity-20 animate-[pulse_2s_ease-in-out_infinite]"></div>
                <div class="w-20 h-20 sm:w-24 sm:h-24 bg-white/5 border border-white/10 rounded-full flex items-center justify-center backdrop-blur-md relative z-10 shadow-2xl transition-transform duration-500 group-hover:scale-110">
                    <i data-lucide="shield-check" class="w-10 h-10 text-greenery-400"></i>
                </div>
            </div>

            <h2 class="text-2xl sm:text-3xl font-heading font-extrabold text-white mb-2 tracking-tight">Security Check</h2>
            
            <p class="text-gray-400 text-sm sm:text-base font-light leading-relaxed mb-6">
                We've sent a 6-digit security code to
                <br><span class="font-semibold text-white/90 bg-white/5 px-2 py-0.5 rounded-md border border-white/10">{{ Auth::user()->email }}</span>
                <br>Code expires in <span class="text-greenery-400 font-bold tracking-widest"><span x-text="expiry.min"></span>:<span x-text="expiry.sec.toString().padStart(2, '0')"></span></span>
            </p>

            <!-- OTP Form -->
            <form action="{{ route('otp.verify') }}" method="POST" class="w-full mb-6" @submit="isSubmitting = true">
                @csrf
                <input type="hidden" name="otp" :value="digits.join('')" />
                
                <div class="flex justify-center gap-2 sm:gap-3 mb-8">
                    <template x-for="(digit, index) in digits" :key="index">
                        <input 
                            type="text" 
                            maxlength="1" 
                            inputmode="numeric"
                            autocomplete="one-time-code"
                            x-model="digits[index]"
                            :ref="'input' + index"
                            @input="handleInput(index, $event)"
                            @keydown.backspace="handleBackspace(index, $event)"
                            @paste.prevent="handlePaste($event)"
                            @focus="$event.target.select()"
                            class="w-12 h-14 sm:w-14 sm:h-16 text-center text-2xl sm:text-3xl font-bold text-white bg-black/40 border border-white/10 rounded-xl focus:outline-none focus:ring-2 focus:ring-greenery-500 focus:border-greenery-500 focus:bg-white/10 transition-all shadow-inner hover:border-white/20"
                        />
                    </template>
                </div>

                <button type="submit" 
                        :disabled="isSubmitting || digits.join('').length !== 6" 
                        :class="{ 'opacity-50 cursor-not-allowed': isSubmitting || digits.join('').length !== 6 }" 
                        class="premium-btn w-full text-white px-6 py-4 rounded-xl font-bold text-lg flex justify-center items-center gap-2 relative overflow-hidden group transition-all">
                    
                    <span x-show="!isSubmitting" class="flex items-center gap-2">
                        Verify OTP & Continue
                        <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                    </span>
                    
                    <span x-show="isSubmitting" x-cloak class="flex items-center gap-2">
                        <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        Verifying...
                    </span>
                </button>
            </form>

            <!-- Resend & Logout Actions -->
            <div class="flex flex-col gap-3 w-full">
                <form action="{{ route('otp.resend') }}" method="POST" class="w-full" @submit="if(resend.countdown > 0) $event.preventDefault(); else isResending = true;">
                    @csrf
                    <button type="submit" 
                            :disabled="isResending || resend.countdown > 0" 
                            :class="{ 'text-gray-600 cursor-not-allowed': isResending || resend.countdown > 0, 'text-gray-400 hover:text-white': !isResending && resend.countdown === 0 }"
                            class="w-full px-6 py-2 font-medium text-sm transition-colors flex justify-center items-center gap-2 group">
                        
                        <span x-show="!isResending && resend.countdown === 0" class="flex items-center gap-1">
                            Didn't receive code? <span class="underline underline-offset-2">Resend OTP</span>
                        </span>
                        
                        <span x-show="resend.countdown > 0" x-cloak class="flex items-center gap-2">
                            <i data-lucide="timer" class="w-4 h-4"></i>
                            Resend available in <span x-text="resend.countdown"></span>s
                        </span>
                        
                        <span x-show="isResending" x-cloak class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            Sending new code...
                        </span>
                    </button>
                </form>
                
                <form action="{{ route('logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="w-full text-gray-500 hover:text-gray-300 font-medium text-xs transition-colors flex justify-center items-center gap-1 group">
                        Wrong email address? Sign out
                    </button>
                </form>
            </div>
            
        </div>
    </div>
</div>

<!-- Inline Server Messages to Alpine Component -->
@if(session('message'))
    <div id="server-message" data-type="success" data-msg="{{ session('message') }}" class="hidden"></div>
@endif
@if(session('error') || $errors->any())
    <div id="server-message" data-type="error" data-msg="{{ session('error') ?? $errors->first() }}" class="hidden"></div>
@endif

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('otpComponent', () => ({
            digits: ['', '', '', '', '', ''],
            isSubmitting: false,
            isResending: false,
            expiry: { min: 1, sec: 59 },
            resend: { countdown: 60 },
            toast: { show: false, message: '', type: 'info' },
            
            init() {
                // Focus first input after animation
                setTimeout(() => { this.$refs.input0?.focus(); }, 800);
                
                // Expiry timer
                setInterval(() => {
                    if (this.expiry.sec > 0) this.expiry.sec--;
                    else if (this.expiry.min > 0) { this.expiry.min--; this.expiry.sec = 59; }
                }, 1000);

                // Resend timer
                setInterval(() => {
                    if (this.resend.countdown > 0) this.resend.countdown--;
                }, 1000);

                // Check for server messages
                const serverMsg = document.getElementById('server-message');
                if (serverMsg) {
                    this.showToast(serverMsg.dataset.msg, serverMsg.dataset.type);
                }
            },
            
            handleInput(index, event) {
                const val = event.target.value;
                if (val && !/^\d$/.test(val)) {
                    this.digits[index] = '';
                    return;
                }
                // Auto advance
                if (val && index < 5) {
                    this.$refs['input' + (index + 1)].focus();
                }
            },
            
            handleBackspace(index, event) {
                if (!this.digits[index] && index > 0) {
                    this.$refs['input' + (index - 1)].focus();
                }
            },
            
            handlePaste(event) {
                const paste = (event.clipboardData || window.clipboardData).getData('text');
                const match = paste.match(/^\d{6}$/);
                if (match) {
                    this.digits = paste.split('');
                    setTimeout(() => { this.$refs.input5.focus(); }, 10);
                }
            },

            showToast(message, type = 'info') {
                this.toast.message = message;
                this.toast.type = type;
                this.toast.show = true;
                setTimeout(() => { this.toast.show = false; }, 5000);
            }
        }));
    });
</script>
@endsection

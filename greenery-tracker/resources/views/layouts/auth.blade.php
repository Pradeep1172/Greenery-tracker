<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Authentication') - Greenery Tracker</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        greenery: { 50: '#f0fdf4', 100: '#dcfce7', 200: '#bbf7d0', 300: '#86efac', 400: '#4ade80', 500: '#22c55e', 600: '#16a34a', 700: '#15803d', 800: '#166534', 900: '#14532d', }
                    },
                    animation: {
                        'float': 'float 8s ease-in-out infinite',
                        'fade-in': 'fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                        'fade-up': 'fadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0) scale(1)' },
                            '50%': { transform: 'translateY(-20px) scale(1.05)' },
                        },
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        fadeUp: {
                            '0%': { opacity: '0', transform: 'translateY(30px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        sweep: {
                            '0%': { transform: 'translateX(-100%) skewX(-15deg)' },
                            '50%, 100%': { transform: 'translateX(200%) skewX(-15deg)' },
                        }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        .glass-sweep {
            position: relative;
            overflow: hidden;
        }
        .glass-sweep::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 150%;
            height: 100%;
            background: linear-gradient(90deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.05) 50%, rgba(255,255,255,0) 100%);
            transform: translateX(-100%) skewX(-15deg);
            animation: sweep 8s infinite ease-in-out;
            pointer-events: none;
            z-index: 50;
        }
        .premium-glass {
            background: rgba(17, 24, 39, 0.65);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 30px 60px -10px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }
        
        .premium-input {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .premium-input:focus {
            background: rgba(0, 0, 0, 0.5);
            border-color: #22c55e;
            box-shadow: 0 0 0 1px #22c55e, 0 0 20px rgba(34, 197, 94, 0.25);
            outline: none;
            transform: translateY(-1px);
        }

        .premium-input::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }

        .floating-label {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.5);
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
            font-size: 0.875rem;
        }

        .premium-input:focus ~ .floating-label,
        .premium-input:not(:placeholder-shown) ~ .floating-label {
            top: 0;
            left: 0.75rem;
            transform: translateY(-50%) scale(0.85);
            color: #4ade80;
            background: #0a0f16;
            padding: 0 0.5rem;
            border-radius: 4px;
            letter-spacing: 0.025em;
        }
        
        .premium-btn {
            background: linear-gradient(135deg, #22c55e, #15803d);
            box-shadow: 0 10px 25px -5px rgba(22, 163, 74, 0.4), inset 0 1px 0 rgba(255,255,255,0.2);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .premium-btn:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 20px 40px -10px rgba(34, 197, 94, 0.6), inset 0 1px 0 rgba(255,255,255,0.4);
            background: linear-gradient(135deg, #4ade80, #16a34a);
        }
    </style>
</head>
<body class="antialiased font-sans text-gray-100 min-h-screen flex items-center justify-center relative overflow-x-hidden">

    <!-- Cinematic Background -->
    <div class="fixed inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1511497584788-876760111969?ixlib=rb-4.0.3&auto=format&fit=crop&w=2500&q=80" class="w-full h-full object-cover scale-105 animate-[float_30s_ease-in-out_infinite]" alt="Cinematic Forest">
        <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-[3px]"></div>
        
        <!-- Subtle gradient overlay for depth -->
        <div class="absolute inset-0 bg-gradient-to-t from-black via-gray-900/10 to-black opacity-80"></div>
        <!-- Soft Vignette -->
        <div class="absolute inset-0 shadow-[inset_0_0_120px_rgba(0,0,0,0.8)]"></div>
        
        <!-- Floating Particles (CSS only approximation using radial gradients) -->
        <div class="absolute top-1/4 left-1/4 w-2 h-2 bg-white rounded-full shadow-[0_0_10px_white] animate-float opacity-30" style="animation-duration: 4s;"></div>
        <div class="absolute top-1/2 right-1/4 w-1.5 h-1.5 bg-greenery-300 rounded-full shadow-[0_0_10px_#4ade80] animate-float opacity-40" style="animation-duration: 6s; animation-delay: 1s;"></div>
        <div class="absolute bottom-1/4 left-1/3 w-2.5 h-2.5 bg-emerald-300 rounded-full shadow-[0_0_12px_#34d399] animate-float opacity-20" style="animation-duration: 5s; animation-delay: 2s;"></div>
    </div>

    <!-- Top Navigation Elements -->
    <div class="absolute top-0 w-full p-6 sm:p-8 flex justify-between items-center z-50">
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-white/70 hover:text-white transition-colors font-medium group">
            <i data-lucide="arrow-left" class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform"></i> Return to platform
        </a>
    </div>

    <!-- Main Content Container -->
    <div class="w-full max-w-6xl px-4 py-12 z-10 animate-fade-in flex justify-center">
        @yield('content')
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>

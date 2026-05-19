<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaxiAdmin | Secure Access</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;700&family=JetBrains+Mono&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; background-color: #020617; }
        .mono { font-family: 'JetBrains Mono', monospace; }
        
        .glass-card { 
            background: rgba(15, 23, 42, 0.7); 
            backdrop-filter: blur(20px); 
            border: 1px solid rgba(255, 255, 255, 0.05); 
            box-shadow: 0 0 50px rgba(0, 0, 0, 0.6);
        }

        .input-field {
            background: rgba(2, 6, 23, 0.5);
            border: 1px solid rgba(30, 41, 59, 1);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .input-field:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.15);
            transform: translateY(-2px);
        }

        .glow-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(120px);
            z-index: 0;
            animation: move 15s infinite alternate;
        }

        @keyframes move {
            0% { transform: translate(0, 0); opacity: 0.3; }
            100% { transform: translate(50px, 80px); opacity: 0.5; }
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-6 overflow-hidden relative">

    <div class="glow-orb w-[600px] h-[600px] bg-blue-600/10 -top-64 -right-64"></div>
    <div class="glow-orb w-[400px] h-[400px] bg-blue-500/10 -bottom-32 -left-32" style="animation-delay: -5s;"></div>

    <div class="w-full max-w-[460px] relative z-10">
        
        <div class="text-center mb-10">
            <div class="inline-block p-4 bg-blue-600/10 border border-blue-500/20 rounded-3xl mb-4 shadow-2xl shadow-blue-500/5">
                <svg class="w-10 h-10 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-white tracking-tighter uppercase italic">
                Taxi<span class="text-blue-500">Admin</span>
            </h1>
            <p class="text-slate-500 text-[10px] mt-2 uppercase tracking-[0.6em] mono">Authentication Protocol</p>
        </div>

        <div class="glass-card p-10 rounded-[3rem] border border-white/5 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-blue-500/10 blur-3xl"></div>

            <div class="flex items-center gap-3 mb-8">
                <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse shadow-[0_0_10px_#10b981]"></div>
                <h2 class="text-2xl font-bold text-slate-100 italic tracking-tight">Access Portal</h2>
            </div>
            
            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf
                
                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Access Email</label>
                    <input type="email" name="email" required placeholder="admin@hotel.com"
                        class="input-field w-full rounded-2xl px-6 py-4 text-slate-200 text-sm focus:outline-none placeholder:text-slate-800">
                </div>

                <div class="space-y-2">
                    <div class="flex justify-between items-center ml-1">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Pass-Key</label>
                        <a href="#" class="text-[10px] text-blue-500 uppercase font-black hover:text-blue-400 transition-colors">Emergency Reset?</a>
                    </div>
                    <input type="password" name="password" required placeholder="••••••••"
                        class="input-field w-full rounded-2xl px-6 py-4 text-slate-200 text-sm focus:outline-none placeholder:text-slate-800">
                </div>

                <button type="submit" class="group relative w-full bg-blue-600 hover:bg-blue-500 text-white font-black py-4 rounded-2xl transition-all shadow-2xl shadow-blue-600/30 uppercase text-xs tracking-[0.3em] mt-4">
                    <span class="relative z-10">Authorize Session</span>
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-transparent opacity-0 group-hover:opacity-20 transition-opacity"></div>
                </button>
            </form>

            <div class="mt-10 pt-8 border-t border-slate-800/50">
                <p class="text-center text-slate-500 text-[11px] tracking-wide">
                    New Operator? 
                    <a href="{{ route('register') }}" class="text-blue-400 font-black hover:text-blue-300 transition-colors ml-1 uppercase underline-offset-4 hover:underline">Request Access</a>
                </p>
            </div>
        </div>

        <p class="text-center text-slate-800 text-[9px] mt-8 mono uppercase tracking-[0.4em]">User: Outh — Secure Terminal Connection</p>
    </div>
</body>
</html>
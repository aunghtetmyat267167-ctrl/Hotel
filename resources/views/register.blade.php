<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaxiAdmin | Fleet Registration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;700&family=JetBrains+Mono&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; background-color: #020617; }
        .mono { font-family: 'JetBrains Mono', monospace; }
        
        .glass-card { 
            background: rgba(15, 23, 42, 0.7); 
            backdrop-filter: blur(20px); 
            border: 1px solid rgba(255, 255, 255, 0.05); 
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.5);
        }

        .input-field {
            background: rgba(2, 6, 23, 0.5);
            border: 1px solid rgba(30, 41, 59, 1);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .input-field:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.15);
            transform: translateY(-1px);
        }

        /* Animated Background */
        .glow-sphere {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            z-index: 0;
            animation: pulse 10s infinite alternate;
        }

        @keyframes pulse {
            0% { transform: scale(1) translate(0, 0); opacity: 0.3; }
            100% { transform: scale(1.2) translate(20px, 40px); opacity: 0.5; }
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-6 overflow-hidden relative">

    <div class="glow-sphere w-[500px] h-[500px] bg-blue-600/20 -top-48 -left-48"></div>
    <div class="glow-sphere w-[400px] h-[400px] bg-emerald-600/10 -bottom-40 -right-40"></div>

    <div class="w-full max-w-[480px] relative z-10">
        
        <div class="text-center mb-10">
            <div class="inline-block p-3 bg-blue-600/10 border border-blue-500/20 rounded-2xl mb-4">
                <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-white tracking-tighter uppercase italic">
                Taxi<span class="text-blue-500">Admin</span>
            </h1>
            <p class="text-slate-500 text-[10px] mt-2 uppercase tracking-[0.5em] mono">System Registration</p>
        </div>

        <div class="glass-card p-10 rounded-[2.5rem] border border-white/5">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-1.5 h-6 bg-blue-500 rounded-full shadow-[0_0_15px_rgba(59,130,246,0.6)]"></div>
                <h2 class="text-2xl font-bold text-slate-100 italic">Create Account</h2>
            </div>
            
            <form action="{{ route('register') }}" method="POST" class="space-y-6">
                @csrf
                
                <div class="space-y-2">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Identity Name</label>
                    <input type="text" name="name" required placeholder="Aung Htet Myat"
                        class="input-field w-full rounded-2xl px-5 py-4 text-slate-200 text-sm focus:outline-none placeholder:text-slate-700">
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Network Email</label>
                    <input type="email" name="email" required placeholder="out@hotel.com"
                        class="input-field w-full rounded-2xl px-5 py-4 text-slate-200 text-sm focus:outline-none placeholder:text-slate-700">
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Security Code</label>
                    <input type="password" name="password" required placeholder="••••••••"
                        class="input-field w-full rounded-2xl px-5 py-4 text-slate-200 text-sm focus:outline-none placeholder:text-slate-700">
                </div>

                <button type="submit" class="group relative w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-4 rounded-2xl transition-all shadow-xl shadow-blue-600/20 uppercase text-xs tracking-[0.2em] mt-4 overflow-hidden">
                    <span class="relative z-10">Initialize Account</span>
                    <div class="absolute inset-0 bg-white/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </button>
            </form>

            <div class="mt-10 pt-8 border-t border-slate-800/50">
                <p class="text-center text-slate-500 text-xs">
                    Already registered? 
                    <a href="{{ route('login') }}" class="text-blue-400 font-bold hover:text-blue-300 transition-colors ml-1">Sign In Portal</a>
                </p>
            </div>
        </div>

        <p class="text-center text-slate-700 text-[10px] mt-8 mono uppercase tracking-widest">Aung Htet Myat — Dev Terminal v1.0</p>
    </div>
</body>
</html>
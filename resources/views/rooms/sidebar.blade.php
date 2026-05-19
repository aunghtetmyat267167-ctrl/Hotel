<aside class="fixed left-0 top-0 h-screen w-[280px] bg-[#1e293b] text-white flex flex-col p-6 shadow-2xl z-50">
    <div class="mb-10 px-2">
        <h2 class="text-2xl font-black tracking-tighter">
            HOTEL<span class="text-indigo-400">CMS</span>
        </h2>
    </div>
    
    <nav class="space-y-2 flex-1">
        <a href="{{ route('rooms.index') }}" 
           class="flex items-center gap-4 px-4 py-3 rounded-xl font-bold transition-all {{ Route::is('rooms.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:bg-slate-700/50 hover:text-white' }}">
            <i class="fas fa-bed w-5 text-center"></i>
            <span>Rooms</span>
        </a>

        <a href="{{ route('bookings.index') }}" 
           class="flex items-center gap-4 px-4 py-3 rounded-xl font-bold transition-all {{ Route::is('bookings.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:bg-slate-700/50 hover:text-white' }}">
            <i class="fas fa-calendar-check w-5 text-center"></i>
            <span>Bookings</span>
        </a>

        <a href="{{ route('amenities.index') }}" 
           class="flex items-center gap-4 px-4 py-3 rounded-xl font-bold transition-all {{ Route::is('amenities.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:bg-slate-700/50 hover:text-white' }}">
            <i class="fas fa-concierge-bell w-5 text-center"></i>
            <span>Amenities</span>

        <a href="#" class="flex items-center gap-4 px-4 py-3 text-slate-400 hover:bg-slate-700/50 hover:text-white rounded-xl transition-all">
            <i class="fas fa-users w-5 text-center"></i>
            <span>Guests</span>
        </a>

        <a href="#" class="flex items-center gap-4 px-4 py-3 text-slate-400 hover:bg-slate-700/50 hover:text-white rounded-xl transition-all">
            <i class="fas fa-chart-line w-5 text-center"></i>
            <span>Reports</span>
        </a>
    </nav>

    <div class="mt-auto p-4 bg-slate-800/50 border border-slate-700 rounded-2xl">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-indigo-500 flex items-center justify-center text-xs font-bold shadow-inner">AD</div>
            <div>
                <p class="text-[10px] text-slate-500 uppercase font-bold leading-none mb-1">Role</p>
                <p class="text-sm font-bold text-slate-200">Admin User</p>
            </div>
        </div>
    </div>
</aside>

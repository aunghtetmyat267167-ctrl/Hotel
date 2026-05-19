<script src="https://cdn.tailwindcss.com"></script>

<div class="min-h-screen bg-[#f8faff] p-4 md:p-10">
    <div class="max-w-[1600px] mx-auto">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-12 gap-6">
            <div>
                <nav class="flex mb-3 text-[10px] font-black text-indigo-500 uppercase tracking-[0.2em]">Management System</nav>
                <h1 class="text-5xl font-black text-slate-900 tracking-tighter">Hotel <span class="text-indigo-600">Amenities</span></h1>
                <p class="text-slate-400 text-base mt-2 font-medium">Create and oversee all premium services for your guests.</p>
            </div>
            
            <a href="{{ route('amenities.create') }}" class="group relative inline-flex items-center justify-center px-8 py-4 font-bold text-white transition-all duration-200 bg-indigo-600 font-pj rounded-2xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600 shadow-xl shadow-indigo-100 hover:bg-indigo-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
                </svg>
                Add New Amenity
            </a>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.02)] border border-slate-100 overflow-hidden">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-slate-50/40 border-b border-slate-100">
                        <th class="py-7 px-10 text-[11px] font-black uppercase tracking-[0.15em] text-slate-400">Amenity Details</th>
                        <th class="py-7 px-10 text-[11px] font-black uppercase tracking-[0.15em] text-slate-400">Description</th>
                        <th class="py-7 px-10 text-[11px] font-black uppercase tracking-[0.15em] text-slate-400 text-center">Status</th>
                        <th class="py-7 px-10 text-[11px] font-black uppercase tracking-[0.15em] text-slate-400 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($amenities as $amenity)
                    <tr class="hover:bg-indigo-50/20 transition-all duration-300 group">
                        <td class="py-8 px-10">
                            <div class="flex items-center">
                                <div class="w-16 h-16 rounded-[1.5rem] bg-indigo-50 flex items-center justify-center text-indigo-600 mr-6 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-500 shadow-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="block font-black text-slate-800 text-xl tracking-tight leading-none mb-1">{{ $amenity->name }}</span>
                                    <span class="text-[10px] font-bold text-indigo-400 uppercase tracking-widest">Premium Feature</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-8 px-10">
                            <p class="text-slate-500 font-medium text-base leading-relaxed max-w-sm">
                                {{ $amenity->description ?? 'No description available for this service.' }}
                            </p>
                        </td>
                        <td class="py-8 px-10 text-center">
                            <span class="inline-flex items-center bg-emerald-50 text-emerald-600 text-[10px] font-black px-5 py-2 rounded-full uppercase tracking-widest border border-emerald-100/50">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                                Active
                            </span>
                        </td>
                        <td class="py-8 px-10">
                            <div class="flex items-center justify-end space-x-4">
                                <a href="{{ route('amenities.edit', $amenity->id) }}" class="p-4 bg-slate-50 text-slate-400 hover:bg-indigo-600 hover:text-white rounded-2xl transition-all duration-300 shadow-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </a>
                                <form action="{{ route('amenities.destroy', $amenity->id) }}" method="POST" onsubmit="return confirm('Delete this amenity?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-4 bg-slate-50 text-slate-400 hover:bg-rose-500 hover:text-white rounded-2xl transition-all duration-300 shadow-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
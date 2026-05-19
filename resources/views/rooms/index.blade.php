<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="bg-[#f8faff] p-0 m-0 font-sans">

    @include('rooms.sidebar')

    <main class="ml-[280px] min-h-screen p-12">
        <div class="max-w-[1600px] mx-auto">
            
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-12 gap-6">
                <div>
                    <nav class="flex mb-3 text-[10px] font-black text-indigo-500 uppercase tracking-[0.2em]">Inventory Management</nav>
                    <h1 class="text-5xl font-black text-slate-900 tracking-tighter">Hotel <span class="text-indigo-600">Rooms</span></h1>
                    <p class="text-slate-400 text-base mt-2 font-medium">Manage your room listings, pricing, and guest facilities.</p>
                </div>
                
                <a href="{{ route('rooms.create') }}" class="group inline-flex items-center justify-center px-8 py-4 font-bold text-white transition-all duration-200 bg-indigo-600 rounded-2xl shadow-xl shadow-indigo-100 hover:bg-indigo-700 hover:scale-105 active:scale-95">
                    <i class="fas fa-plus-circle mr-2 text-xl"></i> Add New Room
                </a>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.02)] border border-slate-100 overflow-hidden">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-slate-50/40 border-b border-slate-100">
                            <th class="py-7 px-10 text-[11px] font-black uppercase tracking-[0.15em] text-slate-400">Room Details</th>
                            <th class="py-7 px-10 text-[11px] font-black uppercase tracking-[0.15em] text-slate-400">Price (MMK)</th>
                            <th class="py-7 px-10 text-[11px] font-black uppercase tracking-[0.15em] text-slate-400">Facilities</th>
                            <th class="py-7 px-10 text-[11px] font-black uppercase tracking-[0.15em] text-slate-400 text-center">Status</th>
                            <th class="py-7 px-10 text-[11px] font-black uppercase tracking-[0.15em] text-slate-400 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($rooms as $room)
                        <tr class="hover:bg-indigo-50/20 transition-all duration-300 group">
                            <td class="py-8 px-10">
                                <div class="flex items-center">
                                    <div class="w-16 h-16 rounded-[1.5rem] bg-indigo-50 flex items-center justify-center text-indigo-600 mr-6 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-500 shadow-sm">
                                        <i class="fas fa-door-open text-2xl"></i>
                                    </div>
                                    <div>
                                        <span class="block font-black text-slate-800 text-xl tracking-tight leading-none mb-1">Room #{{ $room->room_number }}</span>
                                        <span class="text-[10px] font-bold text-indigo-400 uppercase tracking-widest">{{ $room->details->bed_type ?? 'Standard Unit' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-8 px-10">
                                <div class="flex items-baseline gap-1">
                                    <span class="text-xl font-black text-slate-800">{{ number_format($room->price) }}</span>
                                    <span class="text-[10px] font-bold text-slate-400">MMK</span>
                                </div>
                            </td>
                            <td class="py-8 px-10">
    <div class="flex flex-wrap gap-2">
        @if($room->amenities)
            @foreach($room->amenities as $amenity)
                <div class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-[10px] font-black border border-indigo-100">
                    {{ strtoupper($amenity) }}
                </div>
            @endforeach
        @else
            <span class="text-gray-300 text-[10px]">No Facilities</span>
        @endif
    </div>
</td>
                            <td class="py-8 px-10 text-center">
                                <span class="inline-flex items-center bg-emerald-50 text-emerald-600 text-[10px] font-black px-5 py-2 rounded-full uppercase tracking-widest border border-emerald-100/50">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                                    Available
                                </span>
                            </td>
                            <td class="py-8 px-10">
                                <div class="flex items-center justify-end space-x-4">
                                    <a href="{{ route('rooms.edit', $room->id) }}" class="p-4 bg-slate-50 text-slate-400 hover:bg-indigo-600 hover:text-white rounded-2xl transition-all duration-300 shadow-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" onsubmit="return confirm('Delete this room?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-4 bg-slate-50 text-slate-400 hover:bg-rose-500 hover:text-white rounded-2xl transition-all duration-300 shadow-sm">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-20 text-center text-slate-300 font-bold italic">No rooms available. Add your first room!</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>
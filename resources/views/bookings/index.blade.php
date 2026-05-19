<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel CMS - Bookings</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F8FAFC] antialiased">

    @include('rooms.sidebar')

    <main class="ml-[280px] min-h-screen p-8 lg:p-12">
        <div class="max-w-[1400px] mx-auto">
            
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
                <div>
                    <span class="text-indigo-600 font-bold tracking-[0.2em] text-[11px] uppercase block mb-1">Reception Hub</span>
                    <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Guest <span class="text-indigo-600">Reservations</span></h1>
                </div>
                <a href="{{ route('bookings.create') }}" class="bg-indigo-600 text-white px-8 py-4 rounded-2xl font-bold shadow-2xl shadow-indigo-200 hover:bg-indigo-700 hover:scale-[1.02] transition-all flex items-center justify-center">
                    <i class="fas fa-plus-circle mr-3"></i> New Reservation
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-5">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600 text-xl">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div>
                        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Total Bookings</p>
                        <h3 class="text-2xl font-black text-slate-800">{{ $booking->count() }}</h3>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-5">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600 text-xl">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <div>
                        <p class="text-emerald-500/70 text-[10px] font-bold uppercase tracking-wider">Confirmed</p>
                        <h3 class="text-2xl font-black text-slate-800">{{ $booking->where('status', 'confirmed')->count() }}</h3>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-5">
                    <div class="w-14 h-14 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-600 text-xl">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div>
                        <p class="text-amber-500/70 text-[10px] font-bold uppercase tracking-wider">Pending</p>
                        <h3 class="text-2xl font-black text-slate-800">{{ $booking->where('status', 'pending')->count() }}</h3>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-5">
                    <div class="w-14 h-14 rounded-2xl bg-rose-50 flex items-center justify-center text-rose-600 text-xl">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div>
                        <p class="text-rose-500/70 text-[10px] font-bold uppercase tracking-wider">Cancelled</p>
                        <h3 class="text-2xl font-black text-slate-800">{{ $booking->where('status', 'cancelled')->count() }}</h3>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-xl shadow-slate-200/50 border border-slate-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/50 border-b border-slate-100">
                                <th class="p-8 text-[11px] font-extrabold text-slate-400 uppercase tracking-widest">Guest Info</th>
                                <th class="p-8 text-[11px] font-extrabold text-slate-400 uppercase tracking-widest">Room Detail</th>
                                <th class="p-8 text-[11px] font-extrabold text-slate-400 uppercase tracking-widest text-center">Stay Duration</th>
                                <th class="p-8 text-[11px] font-extrabold text-slate-400 uppercase tracking-widest text-center">Status</th>
                                <th class="p-8 text-[11px] font-extrabold text-slate-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($booking as $item)
                            <tr class="hover:bg-indigo-50/20 transition-all group">
                                <td class="p-8">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-lg shadow-lg">
                                            {{ substr($item->guest_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="text-md font-bold text-slate-800">{{ $item->guest_name }}</p>
                                            <p class="text-xs text-slate-400 font-semibold">{{ $item->guest_phone }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-8 text-center">
                                    <span class="inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-xl text-xs font-bold ring-1 ring-indigo-100">
                                        Room #{{ $item->room->room_number ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="p-8 text-center">
                                    <div class="flex flex-col items-center">
                                        <span class="text-xs font-bold text-slate-700 bg-slate-100 px-3 py-1 rounded-lg">
                                            {{ $item->check_in }} <i class="fas fa-arrow-right mx-2 text-indigo-300"></i> {{ $item->check_out }}
                                        </span>
                                    </div>
                                </td>
                                <td class="p-8 text-center">
                                    @php
                                        $statusStyles = [
                                            'confirmed' => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
                                            'pending' => 'bg-amber-50 text-amber-600 ring-amber-100',
                                            'cancelled' => 'bg-rose-50 text-rose-600 ring-rose-100',
                                        ];
                                    @endphp
                                    <span class="px-5 py-2 rounded-full text-[10px] font-black uppercase ring-1 {{ $statusStyles[$item->status] ?? 'bg-slate-100 text-slate-600 ring-slate-200' }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td class="p-8">
                                    <div class="flex justify-end items-center gap-3">
                                        <a href="{{ route('bookings.edit', $item->id) }}" class="w-10 h-10 rounded-xl bg-slate-50 text-slate-400 hover:bg-indigo-600 hover:text-white transition-all flex items-center justify-center hover:shadow-lg">
                                            <i class="fas fa-pen-to-square text-sm"></i>
                                        </a>
                                        <form action="{{ route('bookings.destroy', $item->id) }}" method="POST" onsubmit="return confirm('သေချာပါသလား?');">
                                            @csrf 
                                            @method('DELETE')
                                            <button type="submit" class="w-10 h-10 rounded-xl bg-rose-50 text-rose-400 hover:bg-rose-500 hover:text-white transition-all flex items-center justify-center hover:shadow-lg">
                                                <i class="fas fa-trash-can text-sm"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="p-32 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mb-6">
                                            <i class="fas fa-calendar-xmark text-4xl text-slate-200"></i>
                                        </div>
                                        <p class="font-bold text-slate-400 uppercase tracking-widest text-sm">No reservations found today</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel CMS - Edit Reservation</title>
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
        <div class="max-w-[800px] mx-auto">
            
            <div class="mb-10 flex items-center justify-between">
                <div>
                    <a href="{{ route('bookings.index') }}" class="text-slate-400 hover:text-indigo-600 transition-colors flex items-center gap-2 font-bold text-sm mb-4">
                        <i class="fas fa-arrow-left text-xs"></i> Back to Reservations
                    </a>
                    <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Edit <span class="text-indigo-600">Reservation</span></h1>
                    <p class="text-slate-400 mt-2 font-medium">Modifying booking for <span class="text-slate-800 font-bold">{{ $booking->guest_name }}</span></p>
                </div>
                <div class="bg-indigo-50 px-6 py-3 rounded-2xl border border-indigo-100">
                    <span class="block text-[10px] font-black text-indigo-400 uppercase tracking-widest">Booking ID</span>
                    <span class="text-xl font-black text-indigo-600">#{{ $booking->id }}</span>
                </div>
            </div>

            @if ($errors->any())
                <div class="bg-rose-50 border-l-4 border-rose-500 p-6 rounded-2xl mb-8 shadow-sm">
                    <ul class="text-rose-600 text-sm font-medium space-y-1">
                        @foreach ($errors->all() as $error)
                            <li><i class="fas fa-circle-exclamation mr-2"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/40 border border-slate-100 overflow-hidden">
                <form action="{{ route('bookings.update', $booking->id) }}" method="POST" class="p-10 lg:p-14">
                    @csrf
                    @method('PUT') <div class="space-y-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-3">
                                <label class="text-[11px] font-black uppercase tracking-widest text-slate-400 ml-1">Guest Name</label>
                                <input type="text" name="guest_name" value="{{ old('guest_name', $booking->guest_name) }}" required 
                                    class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:bg-white focus:border-indigo-500 transition-all outline-none font-bold text-slate-700 shadow-sm">
                            </div>

                            <div class="space-y-3">
                                <label class="text-[11px] font-black uppercase tracking-widest text-slate-400 ml-1">Phone Number</label>
                                <input type="text" name="guest_phone" value="{{ old('guest_phone', $booking->guest_phone) }}" required 
                                    class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:bg-white focus:border-indigo-500 transition-all outline-none font-bold text-slate-700 shadow-sm">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-3">
                                <label class="text-[11px] font-black uppercase tracking-widest text-slate-400 ml-1">Assigned Room</label>
                                <select name="room_id" required 
                                    class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:bg-white focus:border-indigo-500 transition-all outline-none font-bold text-slate-700 appearance-none shadow-sm cursor-pointer">
                                    @foreach($rooms as $room)
                                        <option value="{{ $room->id }}" {{ $booking->room_id == $room->id ? 'selected' : '' }}>
                                            Room #{{ $room->room_number }} ({{ $room->type }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="space-y-3">
                                <label class="text-[11px] font-black uppercase tracking-widest text-slate-400 ml-1">Reservation Status</label>
                                <select name="status" required 
                                    class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:bg-white focus:border-indigo-500 transition-all outline-none font-bold text-slate-700 appearance-none shadow-sm cursor-pointer">
                                    <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>
                        </div>

                        <div class="bg-indigo-50/40 p-8 rounded-[2rem] border border-indigo-100/50">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-3">
                                    <label class="text-[11px] font-bold text-slate-500 ml-1">Check-In Date</label>
                                    <input type="date" name="check_in" value="{{ old('check_in', $booking->check_in) }}" required 
                                        class="w-full px-6 py-4 rounded-2xl bg-white border-2 border-transparent focus:border-indigo-500 transition-all outline-none font-bold text-slate-700 shadow-sm">
                                </div>

                                <div class="space-y-3">
                                    <label class="text-[11px] font-bold text-slate-500 ml-1">Check-Out Date</label>
                                    <input type="date" name="check_out" value="{{ old('check_out', $booking->check_out) }}" required 
                                        class="w-full px-6 py-4 rounded-2xl bg-white border-2 border-transparent focus:border-indigo-500 transition-all outline-none font-bold text-slate-700 shadow-sm">
                                </div>
                            </div>
                        </div>

                        <div class="pt-8 flex flex-col sm:flex-row gap-4">
                            <button type="submit" class="flex-[2] bg-indigo-600 text-white py-5 rounded-2xl font-black shadow-xl shadow-indigo-200 hover:bg-indigo-700 hover:scale-[1.01] transition-all flex items-center justify-center gap-3">
                                <i class="fas fa-save"></i> SAVE CHANGES
                            </button>
                            <a href="{{ route('bookings.index') }}" class="flex-1 bg-slate-100 text-slate-500 py-5 rounded-2xl font-bold hover:bg-slate-200 transition-all flex items-center justify-center uppercase text-[10px] tracking-widest">
                                Cancel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

</body>
</html>

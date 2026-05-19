<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel CMS - New Reservation</title>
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
            
            <div class="mb-10">
                <a href="{{ route('bookings.index') }}" class="text-slate-400 hover:text-indigo-600 transition-colors flex items-center gap-2 font-bold text-sm mb-4">
                    <i class="fas fa-arrow-left text-xs"></i> Back to Reservations
                </a>
                <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Create New <span class="text-indigo-600">Booking</span></h1>
                <p class="text-slate-400 mt-2 font-medium italic">Fill in the guest details to confirm a new stay.</p>
            </div>

            @if ($errors->any())
                <div class="bg-rose-50 border-l-4 border-rose-500 p-6 rounded-2xl mb-8 shadow-sm">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-exclamation-triangle text-rose-500 mr-2"></i>
                        <h4 class="text-rose-800 font-bold uppercase text-xs tracking-wider">Please fix the following errors:</h4>
                    </div>
                    <ul class="text-rose-600 text-sm font-medium space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/40 border border-slate-100 overflow-hidden">
                <form action="{{ route('bookings.store') }}" method="POST" class="p-10 lg:p-14">
                    @csrf
                    
                    <div class="space-y-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-3">
                                <label class="text-[11px] font-black uppercase tracking-[0.15em] text-slate-400 ml-1">Guest Full Name</label>
                                <div class="relative group">
                                    <i class="fas fa-user absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                                    <input type="text" name="guest_name" value="{{ old('guest_name') }}" required placeholder="e.g. Aung Aung" 
                                        class="w-full pl-12 pr-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:bg-white focus:border-indigo-500 transition-all outline-none font-bold text-slate-700 shadow-sm">
                                </div>
                            </div>

                            <div class="space-y-3">
                                <label class="text-[11px] font-black uppercase tracking-[0.15em] text-slate-400 ml-1">Contact Number</label>
                                <div class="relative group">
                                    <i class="fas fa-phone absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                                    <input type="text" name="guest_phone" value="{{ old('guest_phone') }}" required placeholder="09xxxxxxxxx" 
                                        class="w-full pl-12 pr-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:bg-white focus:border-indigo-500 transition-all outline-none font-bold text-slate-700 shadow-sm">
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <label class="text-[11px] font-black uppercase tracking-[0.15em] text-slate-400 ml-1">Select Available Room</label>
                            <div class="relative group">
                                <i class="fas fa-door-closed absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors pointer-events-none"></i>
                                <select name="room_id" required 
                                    class="w-full pl-12 pr-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:bg-white focus:border-indigo-500 transition-all outline-none font-bold text-slate-700 appearance-none shadow-sm cursor-pointer">
                                    <option value="" disabled selected>Choose a room...</option>
                                    @foreach($rooms as $room)
                                        <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                            Room #{{ $room->room_number }} - {{ $room->type }} ({{ number_format($room->price) }} MMK)
                                        </option>
                                    @endforeach
                                </select>
                                <i class="fas fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                            </div>
                        </div>

                        <div class="bg-indigo-50/40 p-8 rounded-[2rem] border border-indigo-100/50">
                            <h4 class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-6 flex items-center">
                                <i class="far fa-calendar-alt mr-2"></i> STAY DURATION
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-3">
                                    <label class="text-[11px] font-bold text-slate-500 ml-1">Check-In Date</label>
                                    <input type="date" name="check_in" value="{{ old('check_in') }}" required 
                                        class="w-full px-6 py-4 rounded-2xl bg-white border-2 border-transparent focus:border-indigo-500 transition-all outline-none font-bold text-slate-700 shadow-sm">
                                </div>

                                <div class="space-y-3">
                                    <label class="text-[11px] font-bold text-slate-500 ml-1">Check-Out Date</label>
                                    <input type="date" name="check_out" value="{{ old('check_out') }}" required 
                                        class="w-full px-6 py-4 rounded-2xl bg-white border-2 border-transparent focus:border-indigo-500 transition-all outline-none font-bold text-slate-700 shadow-sm">
                                </div>
                            </div>
                        </div>

                        <div class="pt-8 flex flex-col sm:flex-row gap-4">
                            <button type="submit" class="flex-[2] bg-indigo-600 text-white py-5 rounded-2xl font-black shadow-xl shadow-indigo-200 hover:bg-indigo-700 hover:scale-[1.01] active:scale-[0.98] transition-all flex items-center justify-center gap-3">
                                <i class="fas fa-check-circle"></i> CONFIRM RESERVATION
                            </button>
                            <button type="reset" class="flex-1 bg-slate-100 text-slate-500 py-5 rounded-2xl font-bold hover:bg-slate-200 transition-all uppercase text-xs tracking-widest">
                                Reset Form
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

</body>
</html>

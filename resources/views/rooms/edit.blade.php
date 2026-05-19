<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Room #{{ $room->room_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="p-0">
    <div class="page-container max-w-2xl">
        <div class="mb-10 text-center">
            <h1 class="text-4xl font-black text-slate-900 mb-2">Edit <span class="text-indigo-600">Room Info</span></h1>
            <p class="text-slate-500">Updating details for Unit #{{ $room->room_number }}</p>
        </div>

        <div class="room-card p-8 md:p-12">
            <form action="{{ route('rooms.update', $room->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Room Number</label>
                        <input type="text" name="room_number" value="{{ $room->room_number }}" 
                               class="w-full px-5 py-4 rounded-2xl bg-slate-50 border border-slate-100 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all font-bold text-slate-700">
                    </div>

                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Price per Night (MMK)</label>
                        <input type="number" name="price" value="{{ $room->price }}" 
                               class="w-full px-5 py-4 rounded-2xl bg-slate-50 border border-slate-100 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all font-bold text-slate-700">
                    </div>

                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Bed Configuration</label>
                        <select name="bed_type" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border border-slate-100 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all font-bold text-slate-700">
                            <option value="Standard King" {{ ($room->details->bed_type ?? '') == 'Standard King' ? 'selected' : '' }}>Standard King</option>
                            <option value="Double Bed" {{ ($room->details->bed_type ?? '') == 'Double Bed' ? 'selected' : '' }}>Double Bed</option>
                            <option value="Twin Single" {{ ($room->details->bed_type ?? '') == 'Twin Single' ? 'selected' : '' }}>Twin Single</option>
                            <option value="Suite Luxe" {{ ($room->details->bed_type ?? '') == 'Suite Luxe' ? 'selected' : '' }}>Suite Luxe</option>
                        </select>
                    </div>

                    <div class="flex items-center justify-between p-5 bg-indigo-50/50 rounded-2xl border border-indigo-100/50">
                        <div class="flex items-center gap-3">
                            <div class="icon-box bg-white text-indigo-600 shadow-sm"><i class="fas fa-wifi"></i></div>
                            <span class="font-bold text-slate-700">Free High-Speed WiFi</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="has_wifi" value="1" class="sr-only peer" {{ ($room->details->has_wifi ?? false) ? 'checked' : '' }}>
                            <div class="w-14 h-8 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-1 after:left-1 after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-indigo-600"></div>
                        </label>
                    </div>
                </div>

                <div class="mt-12 flex gap-4">
                    <a href="{{ route('rooms.index') }}" class="flex-1 px-8 py-4 rounded-2xl font-bold text-slate-500 bg-slate-100 hover:bg-slate-200 text-center transition-all">
                        Cancel
                    </a>
                    <button type="submit" class="flex-[2] bg-indigo-600 text-white px-8 py-4 rounded-2xl font-bold shadow-xl shadow-indigo-200 hover:bg-indigo-700 hover:scale-[1.02] active:scale-95 transition-all">
                        Update Room Details
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

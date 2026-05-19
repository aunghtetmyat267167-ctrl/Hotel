<script src="https://cdn.tailwindcss.com"></script>

<div class="p-8 bg-slate-50 min-h-screen flex justify-center items-center">
    <div class="bg-white p-10 rounded-[2.5rem] shadow-2xl shadow-indigo-100 w-full max-w-lg border border-slate-100">
        <h2 class="text-3xl font-black text-slate-900 mb-2">Edit <span class="text-indigo-600">Amenity</span></h2>
        <p class="text-slate-500 mb-8 font-medium">Update the details for this service.</p>

        <form action="{{ route('amenities.update', $amenity->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT') <div>
                <label class="block text-xs font-black text-slate-400 mb-2 uppercase tracking-widest">Amenity Name</label>
                <input type="text" name="name" value="{{ $amenity->name }}" class="w-full px-6 py-4 rounded-2xl border-2 border-slate-100 focus:border-indigo-500 focus:ring-0 transition-all outline-none font-bold text-slate-700 bg-slate-50">
            </div>

            <div>
                <label class="block text-xs font-black text-slate-400 mb-2 uppercase tracking-widest">Description</label>
                <textarea name="description" rows="4" class="w-full px-6 py-4 rounded-2xl border-2 border-slate-100 focus:border-indigo-500 focus:ring-0 transition-all outline-none font-bold text-slate-700 bg-slate-50">{{ $amenity->description }}</textarea>
            </div>

            <div class="flex space-x-4 pt-4">
                <a href="{{ route('amenities.index') }}" class="flex-1 text-center py-4 rounded-2xl font-bold text-slate-400 bg-slate-100 hover:bg-slate-200 transition-all">Cancel</a>
                <button type="submit" class="flex-1 py-4 rounded-2xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-xl shadow-indigo-200 transition-all transform hover:-translate-y-1">Update Amenity</button>
            </div>
        </form>
    </div>
</div>
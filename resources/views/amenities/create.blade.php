<script src="https://cdn.tailwindcss.com"></script>

<div class="p-8 bg-gray-50 min-h-screen flex justify-center items-center">
    <div class="bg-white p-10 rounded-3xl shadow-2xl shadow-indigo-100 w-full max-w-lg border border-gray-100">
        <h2 class="text-3xl font-black text-gray-900 mb-2">Add New <span class="text-indigo-600">Amenity</span></h2>
        <p class="text-gray-500 mb-8 font-medium">Enter details for the new hotel service.</p>

        <form action="{{ route('amenities.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Amenity Name</label>
                <input type="text" name="name" placeholder="e.g. High-Speed WiFi" class="w-full px-5 py-4 rounded-2xl border-2 border-gray-100 focus:border-indigo-500 focus:ring-0 transition-all outline-none font-medium text-gray-700 bg-gray-50">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Description</label>
                <textarea name="description" rows="4" placeholder="Briefly describe this service..." class="w-full px-5 py-4 rounded-2xl border-2 border-gray-100 focus:border-indigo-500 focus:ring-0 transition-all outline-none font-medium text-gray-700 bg-gray-50"></textarea>
            </div>

            <div class="flex space-x-4 pt-4">
                <a href="{{ route('amenities.index') }}" class="flex-1 text-center py-4 rounded-2xl font-bold text-gray-400 bg-gray-100 hover:bg-gray-200 transition-all">Cancel</a>
                <button type="submit" class="flex-1 py-4 rounded-2xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-1">Save Amenity</button>
            </div>
        </form>
    </div>
</div>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create New Room</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-xl shadow">
        <h2 class="text-2xl font-bold mb-6">Register New Room</h2>

        <form action="{{ route('rooms.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold mb-1">Room Number</label>
                <input type="text" name="room_number" required class="w-full border p-2 rounded">
            </div>

            <div>
                <label class="block text-sm font-bold mb-1">Price</label>
                <input type="number" name="price" required class="w-full border p-2 rounded">
            </div>

            <div>
                <label class="block text-sm font-bold mb-1">Room Image</label>
                <input type="file" name="image" class="w-full">
            </div>

            <div>
                <label class="block text-sm font-bold mb-1">Bed Type</label>
                <select name="bed_type" class="w-full border p-2 rounded bg-white">
                    <option value="Single">Single</option>
                    <option value="Double">Double</option>
                    <option value="King">King</option>
                </select>
            </div>

            {{-- Amenities Checkboxes --}}
            <div class="p-4 bg-gray-50 rounded-lg">
                <label class="block text-sm font-bold mb-2 text-indigo-600">Room Amenities</label>
                <div class="grid grid-cols-2 gap-2">
                    <label class="flex items-center space-x-2 text-sm">
                        <input type="checkbox" name="amenities[]" value="WiFi"> <span>Free WiFi</span>
                    </label>
                    <label class="flex items-center space-x-2 text-sm">
                        <input type="checkbox" name="amenities[]" value="Aircon"> <span>Aircon</span>
                    </label>
                    <label class="flex items-center space-x-2 text-sm">
                        <input type="checkbox" name="amenities[]" value="TV"> <span>Smart TV</span>
                    </label>
                    <label class="flex items-center space-x-2 text-sm">
                        <input type="checkbox" name="amenities[]" value="MiniBar"> <span>Mini Bar</span>
                    </label>
                </div>
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded font-bold">Save Room</button>
        </form>
    </div>
</body>
</html>
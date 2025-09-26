<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Add Certificate</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex items-center justify-center px-4 py-12 bg-primary text-white">
    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
        class="fixed top-20 left-1/2 transform -translate-x-1/2 z-50 bg-[#101010] border-l-4 border-[#FFA500] text-[#FFA500] px-6 py-4 rounded-xl shadow-lg w-[90%] max-w-md transition duration-300 ease-in-out">
        <div class="flex items-start justify-between">
            <div class="flex items-center space-x-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12l2 2l4 -4m6 2a9 9 0 1 1 -18 0a9 9 0 0 1 18 0z" />
                </svg>
                <p class="text-sm sm:text-md font-semibold">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="text-white text-lg ml-3 hover:text-gray-300">&times;</button>
        </div>
    </div>
    @endif
    <x-side-menu />

    <div class="max-w-3xl w-full p-8 rounded-xl shadow-xl bg-primary border-2 border-customOrange">

        <h1 class="text-4xl font-extrabold mb-8 text-center text-customOrange">Add New Certificate</h1>

        <form action="{{ route('certificates.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label class="block mb-2 font-semibold text-customOrange">Title</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="Certificate Title"
                    class="w-full p-3 rounded-lg border-2 border-customOrange bg-primary text-white placeholder-orange-400 focus:outline-none focus:ring-2 focus:ring-customOrange" />
            </div>

            <div>
                <label class="block mb-2 font-semibold text-customOrange">Description</label>
                <textarea name="description" rows="4" placeholder="Description (optional)"
                    class="w-full p-3 rounded-lg border-2 border-customOrange bg-primary text-white placeholder-orange-400 focus:outline-none focus:ring-2 focus:ring-customOrange">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block mb-2 font-semibold text-customOrange">Upload Image (optional)</label>
                <input type="file" name="image_url"
                    class="w-full p-2 rounded-lg border-2 border-customOrange file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-customOrange file:text-primary hover:file:opacity-90 transition bg-primary text-white" />
            </div>

            <div class="text-center">
                <button type="submit"
                    class="bg-customOrange text-primary px-8 py-3 rounded-xl font-bold hover:opacity-90 transition">
                    Add Certificate
                </button>
            </div>
        </form>
    </div>
</body>

</html>

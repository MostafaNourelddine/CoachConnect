<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Create Expert</title>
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

    <div class="max-w-3xl w-full p-8 rounded-xl shadow-lg bg-primary border-2 border-customOrange">
        <h1 class="text-4xl font-extrabold mb-8 text-center text-customOrange">
            Add New Expert
        </h1>

        <form action="{{ route('experts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Name"
                    class="w-full p-3 rounded border-2 border-customOrange bg-primary text-white placeholder-customOrange focus:outline-none focus:border-customOrange" />

                <input type="text" name="sex" value="{{ old('sex') }}" required placeholder="Sex"
                    class="w-full p-3 rounded border-2 border-customOrange bg-primary text-white placeholder-customOrange focus:outline-none focus:border-customOrange" />

                <input type="number" name="age" value="{{ old('age') }}" required placeholder="Age"
                    class="w-full p-3 rounded border-2 border-customOrange bg-primary text-white placeholder-customOrange focus:outline-none focus:border-customOrange" />

                <input type="text" name="phone_number" value="{{ old('phone_number') }}" placeholder="Phone Number"
                    class="w-full p-3 rounded border-2 border-customOrange bg-primary text-white placeholder-customOrange focus:outline-none focus:border-customOrange" />

                <input type="url" name="facebook_link" value="{{ old('facebook_link') }}" placeholder="Facebook Link"
                    class="w-full p-3 rounded border-2 border-customOrange bg-primary text-white placeholder-customOrange focus:outline-none focus:border-customOrange" />

                <input type="url" name="instagram_link" value="{{ old('instagram_link') }}" placeholder="Instagram Link"
                    class="w-full p-3 rounded border-2 border-customOrange bg-primary text-white placeholder-customOrange focus:outline-none focus:border-customOrange" />

                <input type="url" name="whatsapp_link" value="{{ old('whatsapp_link') }}" placeholder="WhatsApp Link"
                    class="w-full p-3 rounded border-2 border-customOrange bg-primary text-white placeholder-customOrange focus:outline-none focus:border-customOrange" />

                <input type="url" name="tiktok_link" value="{{ old('tiktok_link') }}" placeholder="TikTok Link"
                    class="w-full p-3 rounded border-2 border-customOrange bg-primary text-white placeholder-customOrange focus:outline-none focus:border-customOrange" />
            </div>

            <div>
                <label class="block mb-2 text-customOrange">Upload Expert Image (optional)</label>
                <input type="file" name="expert_image_url"
                    class="w-full p-2 rounded border-2 border-customOrange file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-customOrange file:text-primary hover:file:bg-orange-600 bg-primary text-customOrange" />
            </div>

            <div class="text-center">
                <button type="submit"
                    class="px-8 py-3 font-bold rounded-lg bg-customOrange text-primary transition hover:bg-orange-600">
                    Add Expert
                </button>
            </div>
        </form>
    </div>
</body>
@if ($errors->any())
<div class="bg-red-100 text-red-800 p-4 rounded mb-4">
    <ul class="list-disc ml-5">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

</html>

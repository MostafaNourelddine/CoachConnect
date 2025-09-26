<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Expert Profile</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-primary text-white p-8">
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
    <div class="max-w-2xl mx-auto bg-gray-800 p-6 rounded-lg shadow-lg">
        <h2 class="text-2xl font-bold text-orange-400 mb-4">{{ $expert->name }}</h2>

        @if($expert->expert_image_url)
        <img src="{{ asset($expert->expert_image_url) }}" alt="Expert Image"
            class="w-32 h-32 object-cover rounded-full">

        @endif

        <div class="space-y-2">
            <p><strong>Sex:</strong> {{ $expert->sex }}</p>
            <p><strong>Age:</strong> {{ $expert->age }}</p>
            <p><strong>Phone:</strong> {{ $expert->phone_number }}</p>

            <div class="flex gap-3 flex-wrap mt-3">
                @if($expert->facebook_link)
                <a href="{{ $expert->facebook_link }}" target="_blank"
                    class="text-orange-400 hover:underline">Facebook</a>
                @endif
                @if($expert->instagram_link)
                <a href="{{ $expert->instagram_link }}" target="_blank"
                    class="text-orange-400 hover:underline">Instagram</a>
                @endif
                @if($expert->whatsapp_link)
                <a href="{{ $expert->whatsapp_link }}" target="_blank"
                    class="text-orange-400 hover:underline">WhatsApp</a>
                @endif
                @if($expert->tiktok_link)
                <a href="{{ $expert->tiktok_link }}" target="_blank" class="text-orange-400 hover:underline">TikTok</a>
                @endif
            </div>
        </div>
    </div>
</body>

</html>

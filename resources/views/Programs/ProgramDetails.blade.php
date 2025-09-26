<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-primary px-4">
    <x-side-menu />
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
    <div id="Block1" class="flex items-center justify-center px-8 mt-16 relative min-h-[500px]">

        <div
            class="bg-zinc-900 bg-opacity-80 border border-customOrange rounded-2xl shadow-xl p-12 sm:p-16 w-full max-w-3xl text-center text-white animate-fade-in-up transition duration-1000 ease-out relative z-10">
            <h1 class="text-3xl md:text-5xl font-extrabold text-white mb-6 drop-shadow-xl tracking-wider">
                CoachConnect
            </h1>
            <span class="text-xl text-gray-300">
                Home > Programs > <span class="font-semibold animate-pulse text-[#FFA500]"> {{$program->title}}</span>
            </span>
        </div>
    </div>
    <div class="flex justify-center items-center py-12 px-4 sm:px-6 lg:px-8 animate-fadeIn">
        <div
            class="relative bg-neutral-900 text-white rounded-3xl shadow-2xl border-2 border-[#FFA500] w-full max-w-sm overflow-hidden transform transition-all hover:scale-105 duration-500 ease-in-out">

            <div
                class="absolute top-0 left-1/2 transform -translate-x-1/2 w-28 h-1.5 bg-gradient-to-r from-orange-400 to-orange-600 rounded-b">
            </div>

            <div class="p-8 flex flex-col justify-between h-full space-y-6">
                <div class="text-center">
                    <h3 class="text-2xl font-extrabold text-[#FFA500] mb-2">{{$program->title}}</h3>
                    <p class="text-sm text-gray-300">Designed to get you in shape with top-tier workouts and nutrition
                        guidance.</p>
                </div>

                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-400">Duration:</span>
                        <span class="font-semibold">{{$program->duration_weeks}} Weeks</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-400">Price:</span>
                        <span class="font-semibold text-green-400">${{$program->price}}</span>
                    </div>
                    <div class="text-gray-300 text-sm break-words whitespace-normal">
                        <p>{{ $program->description }}</p>
                    </div>

                </div>

                <div class="pt-4">
                    <a href="{{ route('ProgramRegisterView', ['Program_id' => $program->id]) }}"
                        class="block w-full text-center bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-bold py-3 rounded-full shadow-lg transition duration-300 ease-in-out transform hover:scale-105">
                        Register Now
                    </a>
                </div>
            </div>

            <div class="absolute inset-0 rounded-3xl border-2 border-orange-500 animate-pulse pointer-events-none">
            </div>
        </div>
    </div>

    <style>

    </style>
    <x-footer />

</body>

</html>

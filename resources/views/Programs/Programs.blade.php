<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
            <h1 class="md:text-5xl sm:text-3xl font-extrabold text-white mb-6 drop-shadow-xl tracking-wider">
                CoachConnect
            </h1>
            <span class="text-xl text-gray-300">
                Home > <span class="font-semibold animate-pulse text-[#FFA500]">Programs</span>
            </span>
        </div>
    </div>
    <!-- Divider -->
    <div class="my-16 border-t border-gray-600 w-full max-w-6xl mx-auto"></div>
    <div id="Block2"
        class="flex flex-col items-center justify-center px-4 sm:px-6 lg:px-8 animate-fadeIn lg:mx-10 xl:mx-20 2xl:mx-40">
        <div class="text-center">
            <h2 class="text-3xl sm:text-4xl font-bold text-white mb-2 tracking-tight">Our Programs</h2>
            <p class="text-gray-300 max-w-xl mx-auto">Fitness centers, gyms, personal trainers, and others expand your
                reach and grow your business over and beyond.</p>
        </div>

        <div class="mt-10 w-full max-w-4xl">
            @foreach($programs as $program)
            <div class="bg-neutral-900 text-white p-6 rounded-xl shadow-lg border border-customOrange relative mt-10">
                <div class="absolute -top-3 left-1/2 transform -translate-x-1/2 w-24 h-1 bg-[#FFA500] rounded"></div>
                <p class="text-lg font-semibold text-center mb-6 text-[#FFA500]">{{$program->title}}</p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-center text-sm">
                    <div>
                        <p class="text-xs text-gray-400 mb-1">Duration</p>
                        <p class="font-semibold">{{$program->duration_weeks}} Weeks</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 mb-1">Price</p>
                        <p class="font-semibold">${{$program->price}}</p>
                    </div>
                    <div class="cursor-pointer">
                        <p class="hover:text-[#FFA500] text-xs text-gray-400 mb-1 hover:cursor-pointer"><a
                                href="{{ route('program.view', ['id' => $program->id]) }}">More Details</a></p>
                        <p class="hover:text-[#FFA500] font-semibold hover:cursor-pointer">
                            <a href="/program/{{$program->id}}/view">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </p>

                    </div>
                </div>
            </div>
            @endforeach

        </div>
    </div>

    <x-footer />

</body>

</html>

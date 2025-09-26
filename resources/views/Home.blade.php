<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>


    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-primary px-4" x-data="{ menuOpen: false }">
    <x-side-menu />
    @if($finished)
    <!-- Modal Backdrop + Centered Form -->
    <div x-data="{ open: true }" x-show="open" x-transition.opacity
        class="fixed inset-0 bg-primary bg-opacity-90 flex items-center justify-center z-50" style="display: none;">
        <div @click.away="open = false" x-transition
            class="bg-primary rounded-3xl shadow-xl max-w-md w-full p-8 relative text-white">
            <!-- Close button -->
            <button @click="open = false" aria-label="Close form"
                class="absolute top-4 right-4 text-gray-400 hover:text-white transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <h2 class="text-3xl font-extrabold mb-4 text-customOrange text-center drop-shadow-lg">
                🎉 Congrats, you have finished the program!
            </h2>
            <p class="mb-6 text-center text-gray-300 text-lg font-semibold">
                Add your after image
            </p>

            <form action="{{ route('client.upload.after.image') }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">
                @csrf
                <input type="hidden" name="finished_id" value="{{ $finished->id }}">

                <label for="after_image" class="block text-sm font-semibold mb-2">
                    Choose your photo:
                </label>
                <input id="after_image" type="file" name="after_image" accept="image/*" required
                    class="w-full rounded-lg border border-customOrange bg-primary px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-customOrange" />

                <button type="submit"
                    class="w-full bg-customOrange font-bold py-3 rounded-xl shadow-lg hover:brightness-110 transition duration-300">
                    Upload Image
                </button>
            </form>
        </div>
    </div>


    @endif

    {{-- REJECTED ALERT --}}
    @if (session('Rejected'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 8000)"
        class="fixed top-6 left-1/2 transform -translate-x-1/2 z-50 bg-red-100 border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-xl shadow-lg w-[90%] max-w-md transition duration-300 ease-in-out">
        <div class="flex items-start justify-between">
            <div>
                <strong class="block font-bold text-lg mb-1">Notice:</strong>
                <p class="text-sm sm:text-md">{{ session('Rejected') }}</p>
            </div>
            <button @click="show = false" class="ml-4 text-xl text-red-700 hover:text-red-900">&times;</button>
        </div>
        {{-- Update Button --}}
        <div class="mt-4 text-right">
            <a href="/application/editpage"
                class="inline-block bg-red-600 hover:bg-red-700 text-white font-semibold py-1.5 px-4 rounded transition duration-300">
                Update Info
            </a>
        </div>
    </div>
    @endif

    {{-- SUCCESS ALERT --}}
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

    {{-- ERROR ALERT --}}
    @if(session('error'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
        class="fixed top-36 left-1/2 transform -translate-x-1/2 z-50 bg-[#1a1a1a] border-l-4 border-red-500 text-red-500 px-6 py-4 rounded-xl shadow-lg w-[90%] max-w-md transition duration-300 ease-in-out">
        <div class="flex items-start justify-between">
            <div class="flex items-center space-x-3">
                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <p class="text-sm sm:text-md font-semibold">{{ session('error') }}</p>
            </div>
            <button @click="show = false"
                class="text-white text-xl ml-3 hover:text-gray-300 leading-none">&times;</button>
        </div>
    </div>
    @endif



    <div class="header"></div>

    <!-- Welcome Block with Background -->
    <div id="Block1" class="flex items-center justify-center px-8 mt-16 relative min-h-[500px]">
        <img src="https://i.pinimg.com/736x/4a/b3/a8/4ab3a8c24558bcc9c78ddb0b92861260.jpg" alt="Gym"
            class="absolute inset-0 w-full h-full object-cover opacity-30 rounded-2xl" />
        <div
            class="bg-zinc-900 bg-opacity-80 border border-customOrange rounded-2xl shadow-xl p-12 sm:p-16 w-full max-w-3xl text-center text-white animate-fade-in-up transition duration-1000 ease-out relative z-10">
            <h1 class="text-5xl font-extrabold text-white mb-6 drop-shadow-xl tracking-wider">Welcome</h1>
            <span class="text-xl text-gray-300">
                to <span class="font-semibold animate-pulse text-[#FFA500]">CoachConnect</span>
            </span>
        </div>
    </div>

    <!-- Divider -->
    <div class="my-16 border-t border-gray-600 w-full max-w-6xl mx-auto"></div>

    <!-- Our Programs -->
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

                        <a href="/program/{{$program->id}}/view">
                            <p class="hover:text-[#FFA500] text-xs text-gray-400 mb-1 hover:cursor-pointer">More Details
                            </p>
                            <p class="hover:text-[#FFA500] font-semibold hover:cursor-pointer">
                                <i class="fas fa-chevron-right"></i>
                            </p>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
            <div class="text-center mt-6 cursor-pointer">
                <a href="/programs"
                    class="mt-8 inline-block px-8 py-4 bg-gradient-to-r from-[#FFA500] to-[#FF4500] text-white font-bold rounded-full shadow-lg transform transition-all duration-500 ease-in-out hover:scale-105 hover:shadow-2xl hover:bg-gradient-to-l from-[#FF4500] to-[#FFA500] hover:text-yellow-100 hover:cursor-pointer hover:bounce">
                    See More Programs
                </a>

            </div>
        </div>
    </div>

    <!-- Gym Corner Image -->
    <div class="flex justify-center my-16">
        <img src="https://i.pinimg.com/736x/58/33/ac/5833ac0c066a34fc0ba67f3627c4a56d.jpg" alt="Gym Corner"
            class="w-full max-w-3xl rounded-lg shadow-lg border border-[#FFA500] h-[60rem]">
    </div>

    <!-- Divider -->
    <div class="my-16 border-t border-gray-600 w-full max-w-6xl mx-auto"></div>

    <!-- Our Experts -->
    @if ($experts->count())
    <div
        class="flex flex-col items-center justify-center px-4 sm:px-6 lg:px-8 animate-fadeIn lg:mx-10 xl:mx-20 2xl:mx-40">
        <div class="text-center">
            <h2 class="text-3xl sm:text-4xl font-bold text-white mb-2 tracking-tight">Our Experts</h2>
            <p class="text-gray-300 max-w-xl mx-auto">
                Train with the best. Connect with certified professionals committed to your success.
            </p>
        </div>

        <div class="flex flex-wrap justify-center gap-10 mt-10">
            @foreach($experts as $expert)
            <div
                class="bg-neutral-900 text-white p-6 rounded-xl shadow-lg border border-customOrange w-64 flex flex-col items-center justify-between text-center">
                <img src="{{ $expert->expert_image_url }}" alt="Trainer"
                    class="w-20 h-20 object-cover rounded-full mb-4 border border-[#FFA500]">
                <p class="text-sm mb-4">Follow us for the latest updates and fitness tips!</p>

                @if ($expert->facebook_link || $expert->whatsapp_link || $expert->instagram_link ||
                $expert->tiktok_link)
                <div class="flex space-x-4 text-xl">
                    @if ($expert->facebook_link)
                    <a href="{{ $expert->facebook_link }}" class="hover:text-[#FFA500] transition">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    @endif

                    @if ($expert->whatsapp_link)
                    <a href="{{ $expert->whatsapp_link }}" class="hover:text-[#FFA500] transition">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    @endif

                    @if ($expert->instagram_link)
                    <a href="{{ $expert->instagram_link }}" class="hover:text-[#FFA500] transition">
                        <i class="fab fa-instagram"></i>
                    </a>
                    @endif

                    @if ($expert->tiktok_link)
                    <a href="{{ $expert->tiktok_link }}" class="hover:text-[#FFA500] transition">
                        <i class="fab fa-tiktok"></i>
                    </a>
                    @endif
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif



    @php
    $reviewsArray = $reviews->toArray();
    @endphp

    @if ($reviews->count())
    <div x-data="{ reviews: @js($reviewsArray), current: 0 }" ...
        class="flex flex-col items-center justify-center px-4 sm:px-6 lg:px-8 animate-fadeIn lg:mx-10 xl:mx-20 2xl:mx-40">
        <div class="text-center">
            <h2 class="text-4xl font-bold mb-2 text-white">Reviews</h2>
            <p class="text-gray-300 max-w-xl mx-auto">See what our clients are saying about their journey with
                CoachConnect.</p>
        </div>

        <div class="bg-zinc-900 p-8 rounded-2xl shadow-xl border border-[#FFA500] max-w-xl w-full mt-10 text-center">
            <h3 class="text-sm text-[#FFA500] font-semibold mb-3">From Our Clients</h3>
            <p class="text-base text-gray-200 italic mb-6">
                <span x-text="'« ' + reviews[current].content + ' »'"></span>
            </p>
            <h4 class="text-white font-semibold" x-text="reviews[current].user.name"></h4>

            <div class="flex justify-center gap-6 text-2xl mt-4">
                <button class=" text-white hover:text-[#FFA500]"
                    @click="current = (current - 1 + reviews.length) % reviews.length">
                    <i class="fas fa-chevron-left "></i>
                </button>
                <button class=" text-white hover:text-[#FFA500]" @click="current = (current + 1) % reviews.length">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
    @endif


    <x-footer />


</body>







</html>

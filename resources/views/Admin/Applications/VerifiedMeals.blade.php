<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Client Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Tailwind CDN -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
    :root {
        --orange: #FFA500;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(15px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fadeIn {
        animation: fadeIn 0.7s ease forwards;
    }

    ul::-webkit-scrollbar {
        width: 6px;
    }

    ul::-webkit-scrollbar-thumb {
        background-color: var(--orange);
        border-radius: 9999px;
    }
    </style>
</head>

<body class="bg-[#111111] text-[#FFA500] font-sans p-6 min-h-screen flex flex-col items-center gap-10">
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

    <h1 class="text-4xl font-extrabold uppercase tracking-widest drop-shadow-lg animate-fadeIn">
        {{ $registration->user->name }}'s Personalized Dashboard
    </h1>


    <!-- Meals Section -->
    <section class="w-full max-w-6xl">
        <h2 class="text-center text-3xl font-semibold mb-6 border-b-4 border-[#FFA500] pb-2">
            Meals
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($meals as $meal)
            <article
                class="bg-[#1a1a1a] rounded-xl p-6 shadow-lg hover:shadow-orange-400/50 transition transform hover:-translate-y-1 animate-fadeIn"
                style="animation-delay: {{ $loop->index * 0.15 }}s">
                <h3 class="text-xl font-bold mb-4 border-b border-[#FFA500] pb-1">
                    Meal {{ $meal->meal_order }}: {{ $meal->name }}
                </h3>
                <ul class="max-h-64 overflow-y-auto space-y-3 scrollbar-thin scrollbar-thumb-[#FFA500]">
                    @foreach ($meal->options as $option)
                    <li class="bg-[#222222] p-3 rounded-lg hover:bg-[#333333] transition cursor-default">
                        <p class="font-semibold">{{ $option->description }}</p>
                        <div class="text-sm text-[#cccccc] mt-1 pl-3 border-l-4 border-[#FFA500] leading-relaxed">
                            Proteins: {{ $option->proteins }} g<br />
                            Calories: {{ $option->calories }} kcal<br />
                            Grams: {{ $option->gram }} g
                        </div>
                    </li>
                    @endforeach
                </ul>
            </article>
            @endforeach
        </div>
    </section>

    <!-- Workout Days Section -->
    <section class="w-full max-w-6xl">
        <h2 class="text-center text-3xl font-semibold mb-6 border-b-4 border-[#FFA500] pb-2">
            Workout Days
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($workoutDays as $day)
            <article
                class="bg-[#1a1a1a] rounded-xl p-6 shadow-lg hover:shadow-orange-400/50 transition transform hover:-translate-y-1 animate-fadeIn"
                style="animation-delay: {{ ($loop->index + $meals->count()) * 0.15 }}s">
                <h3 class="text-xl font-bold mb-4 border-b border-[#FFA500] pb-1">
                    {{ $day->day_name }}
                </h3>
                <ul class="max-h-64 overflow-y-auto space-y-3 scrollbar-thin scrollbar-thumb-[#FFA500]">
                    @foreach ($day->moves as $move)
                    <li class="bg-[#222222] p-3 rounded-lg hover:bg-[#333333] transition cursor-default">
                        <p class="font-semibold">{{ $move->name }}</p>
                        <div class="text-sm text-[#cccccc] mt-1 pl-3 border-l-4 border-[#FFA500] leading-relaxed">
                            Sets: {{ $move->sets }}<br />
                            Reps: {{ $move->reps }}<br />
                            @if ($move->video_url)
                            <a href="{{ $move->video_url }}" target="_blank"
                                class="inline-block mt-1 text-[#FFA500] font-semibold hover:text-[#ffb732] transition">
                                ▶ Watch Video
                            </a>
                            @endif
                        </div>
                    </li>
                    @endforeach
                </ul>
            </article>
            @endforeach
        </div>
    </section>

</body>

</html>

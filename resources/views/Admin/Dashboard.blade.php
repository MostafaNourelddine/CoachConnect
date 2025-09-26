<!-- resources/views/admin/dashboard.blade.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin Dashboard</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-primary min-h-screen text-white">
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

    <div class="max-w-7xl mx-auto px-6 py-12">
        <h1 class="text-4xl font-extrabold text-customOrange mb-8">Admin Dashboard</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            {{-- Pending Applications --}}
            <a href="{{ route('admin.applications') }}?tab=pending"
                class="block bg-primary border-2 border-customOrange rounded-lg p-6 hover:bg-opacity-90 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold">Pending Apps</h2>
                        <p class="text-3xl font-bold mt-2">{{ $pendingCount }}</p>
                    </div>
                    <i class="fa-solid fa-hourglass-half text-4xl text-customOrange"></i>
                </div>
            </a>

            {{-- Verified Applications --}}
            <a href="{{ route('admin.applications') }}?tab=verified"
                class="block bg-primary border-2 border-customOrange rounded-lg p-6 hover:bg-opacity-90 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold">Verified Apps</h2>
                        <p class="text-3xl font-bold mt-2">{{ $verifiedCount }}</p>
                    </div>
                    <i class="fa-solid fa-user-check text-4xl text-customOrange"></i>
                </div>
            </a>

            {{-- Rejected Applications --}}
            <a href="{{ route('admin.applications.rejected') }}"
                class="block bg-primary border-2 border-customOrange rounded-lg p-6 hover:bg-opacity-90 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold">Rejected Apps</h2>
                        <p class="text-3xl font-bold mt-2">{{ $rejectedCount }}</p>
                    </div>
                    <i class="fa-solid fa-user-xmark text-4xl text-customOrange"></i>
                </div>
            </a>

            {{-- Programs --}}
            <a href="{{ route('programs.index') }}"
                class="block bg-primary border-2 border-customOrange rounded-lg p-6 hover:bg-opacity-90 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold">Programs</h2>
                        <p class="text-3xl font-bold mt-2">{{ $programCount }}</p>
                    </div>
                    <i class="fa-solid fa-dumbbell text-4xl text-customOrange"></i>
                </div>
            </a>

            {{-- Experts --}}
            <a href="{{ route('experts.index') }}"
                class="block bg-primary border-2 border-customOrange rounded-lg p-6 hover:bg-opacity-90 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold">Experts</h2>
                        <p class="text-3xl font-bold mt-2">{{ $expertCount }}</p>
                    </div>
                    <i class="fa-solid fa-user-tie text-4xl text-customOrange"></i>
                </div>
            </a>

            {{-- Meals --}}
            <a href="{{ route('admin.meals.index') }}"
                class="block bg-primary border-2 border-customOrange rounded-lg p-6 hover:bg-opacity-90 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold">Meals</h2>
                        <p class="text-3xl font-bold mt-2">{{ $mealCount }}</p>
                    </div>
                    <i class="fa-solid fa-utensils text-4xl text-customOrange"></i>
                </div>
            </a>

            {{-- Verified Reviews --}}
            <a href="{{ route('admin.review.index') }}?tab=verified"
                class="block bg-primary border-2 border-customOrange rounded-lg p-6 hover:bg-opacity-90 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold">Verified Reviews</h2>
                        <p class="text-3xl font-bold mt-2">{{ $verifiedReviewCount }}</p>
                    </div>
                    <i class="fa-solid fa-star text-4xl text-customOrange"></i>
                </div>
            </a>

            {{-- Unverified Reviews --}}
            <a href="{{ route('admin.review.index') }}?tab=unverified"
                class="block bg-primary border-2 border-customOrange rounded-lg p-6 hover:bg-opacity-90 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold">Unverified Reviews</h2>
                        <p class="text-3xl font-bold mt-2">{{ $unverifiedReviewCount }}</p>
                    </div>
                    <i class="fa-regular fa-star text-4xl text-customOrange"></i>
                </div>
            </a>

        </div>
    </div>

</body>

</html>

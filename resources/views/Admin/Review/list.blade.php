<!DOCTYPE html>
<html lang="en" x-data="{ tab: 'unverified' }">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Reviews Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-primary px-4 sm:px-8">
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

    <section class="flex flex-col items-center justify-center mt-12 min-h-[400px] max-w-3xl mx-auto text-center">
        <div
            class="bg-zinc-900 bg-opacity-80 border border-customOrange rounded-2xl shadow-xl px-6 py-10 sm:px-16 w-full animate-fade-in-up transition duration-1000 ease-out">
            <h1 class="text-3xl sm:text-5xl font-extrabold text-white mb-3 drop-shadow-xl tracking-wider">
                CoachConnect
            </h1>
            <p class="text-md sm:text-lg text-gray-300">
                Admin &gt; <span class="text-[#FFA500] font-semibold animate-pulse">Reviews</span>
            </p>
        </div>
    </section>

    <div class="my-12 border-t border-gray-600 w-full max-w-6xl mx-auto mb-14"></div>

    <!-- Search Form -->
    <form method="GET" action="{{ route('admin.review.index') }}"
        class="max-w-4xl mx-auto mb-8 flex flex-col sm:flex-row gap-3 sm:gap-4">
        <input type="text" name="search" value="{{ old('search', $search) }}"
            placeholder="Search reviews or user name..."
            class="flex-grow rounded-lg border border-customOrange bg-zinc-900 px-4 py-2 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-customOrange" />
        <button type="submit" class="bg-customOrange px-6 py-2 rounded-lg font-semibold hover:bg-orange-600 transition">
            Search
        </button>
    </form>

    <div class="max-w-4xl mx-auto mb-20">

        <!-- Tab Buttons -->
        <div class="flex justify-center gap-6 flex-wrap mb-10">
            <button @click="tab = 'unverified'"
                :class="tab === 'unverified' ? 'border-b-4 border-customOrange text-customOrange' : 'text-gray-300 hover:text-white'"
                class="uppercase text-base sm:text-lg font-semibold tracking-wider px-4 py-2 transition-all duration-300"
                aria-controls="unverified-reviews" :aria-selected="tab === 'unverified'" role="tab">
                Reviews ({{ $totalReviewsCount }})
            </button>

            <button @click="tab = 'verified'"
                :class="tab === 'verified' ? 'border-b-4 border-customOrange text-customOrange' : 'text-gray-300 hover:text-white'"
                class="uppercase text-base sm:text-lg font-semibold tracking-wider px-4 py-2 transition-all duration-300"
                aria-controls="verified-reviews" :aria-selected="tab === 'verified'" role="tab">
                Verified Reviews ({{ $verifiedReviewsCount }})
            </button>
        </div>

        <!-- Unverified Reviews -->
        <div x-show="tab === 'unverified'" x-transition class="space-y-6" id="unverified-reviews" role="tabpanel">
            @forelse($unverifiedReviews as $review)
            <div
                class="flex flex-col sm:flex-row gap-4 sm:gap-6 justify-between items-center text-white bg-zinc-900 bg-opacity-80 border border-customOrange rounded-2xl px-6 py-4 hover:bg-zinc-800 transition">
                <div class="flex items-center gap-2 font-semibold flex-grow text-left break-words">
                    <span class="text-customOrange font-bold">|</span>
                    <span class="capitalize">{{ $review->user->name }}</span>
                    <span
                        class="ml-3 text-gray-400 text-sm sm:text-base lowercase font-normal">{{ $review->content }}</span>
                </div>

                <div class="flex flex-col sm:flex-row gap-2 items-center sm:items-end">
                    <form method="POST" action="{{ route('admin.review.toggleVerify', $review->id) }}">
                        @csrf
                        <button type="submit"
                            class="text-customOrange font-bold hover:underline whitespace-nowrap">Verify</button>
                    </form>

                    <form method="POST" action="{{ route('admin.review.destroy', $review->id) }}"
                        onsubmit="return confirm('Are you sure you want to delete this review?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="text-red-500 font-bold hover:underline whitespace-nowrap">Delete</button>
                    </form>
                </div>
            </div>
            @empty
            <p class="text-center text-gray-400 text-base sm:text-lg">No unverified reviews found.</p>
            @endforelse
        </div>

        <!-- Verified Reviews -->
        <div x-show="tab === 'verified'" x-transition class="space-y-6" id="verified-reviews" role="tabpanel">

            @forelse($verifiedReviews as $review)
            <div
                class="flex flex-col sm:flex-row gap-4 sm:gap-6 justify-between items-center text-white bg-zinc-900 bg-opacity-80 border border-customOrange rounded-2xl px-6 py-4 hover:bg-zinc-800 transition">
                <div class="flex items-center gap-2 font-semibold flex-grow text-left break-words">
                    <span class="text-customOrange font-bold">|</span>
                    <span class="capitalize">{{ $review->user->name }}</span>
                    <span
                        class="ml-3 text-gray-400 text-sm sm:text-base lowercase font-normal">{{ $review->content }}</span>
                </div>

                <div class="flex flex-col sm:flex-row gap-2 items-center sm:items-end">
                    <form method="POST" action="{{ route('admin.review.toggleVerify', $review->id) }}">
                        @csrf
                        <button type="submit"
                            class="text-gray-400 font-bold hover:underline whitespace-nowrap">Unverify</button>
                    </form>

                    <form method="POST" action="{{ route('admin.review.destroy', $review->id) }}"
                        onsubmit="return confirm('Are you sure you want to delete this review?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="text-red-500 font-bold hover:underline whitespace-nowrap">Delete</button>
                    </form>
                </div>
            </div>
            @empty
            <p class="text-center text-gray-400 text-base sm:text-lg">No verified reviews found.</p>
            @endforelse
        </div>

    </div>
</body>

</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-primary px-8">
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
    <section id="Block1" class="flex items-center justify-center mt-16 min-h-[500px]">
        <div
            class="bg-zinc-900 bg-opacity-80 border border-customOrange rounded-2xl shadow-xl px-8 py-12 sm:px-16 text-center w-full max-w-3xl animate-fade-in-up transition duration-1000 ease-out">
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 drop-shadow-xl tracking-wider">
                CoachConnect
            </h1>
            <p class="text-lg text-gray-300">Admin > <span
                    class="text-[#FFA500] font-semibold animate-pulse">Applications</span></p>
        </div>

    </section>
    <!-- Divider -->
    <div class="my-16 border-t border-gray-600 w-full max-w-6xl mx-auto mb-20"></div>



    <div x-data="{ tab: 'pending' }" class="w-full max-w-4xl mx-auto mb-20">
        <!-- Tab Buttons -->
        <div class="flex justify-center gap-6 flex-wrap">
            <!-- Pending -->
            <button @click="tab = 'pending'"
                :class="tab === 'pending' ? 'border-b-4 border-customOrange text-customOrange' : 'text-gray-300 hover:text-white'"
                class="relative uppercase text-base sm:text-lg font-semibold tracking-wider px-4 py-2 transition-all duration-300">
                Pending
                <span
                    class="absolute -top-2 -right-3 bg-customOrange text-white text-xs rounded-full px-2 py-0.5 shadow-md">
                    {{ $pendingApplications->count() }}
                </span>
            </button>

            <!-- Verified -->
            <button @click="tab = 'verified'"
                :class="tab === 'verified' ? 'border-b-4 border-customOrange text-customOrange' : 'text-gray-300 hover:text-white'"
                class="relative uppercase text-base sm:text-lg font-semibold tracking-wider px-4 py-2 transition-all duration-300">
                Verified
                <span
                    class="absolute -top-2 -right-3 bg-customOrange text-white text-xs rounded-full px-2 py-0.5 shadow-md">
                    {{ $verifiedApplications->count() }}
                </span>
            </button>

            <!-- Rejected -->
            <button @click="tab = 'rejected'"
                :class="tab === 'rejected' ? 'border-b-4 border-customOrange text-customOrange' : 'text-gray-300 hover:text-white'"
                class="relative uppercase text-base sm:text-lg font-semibold tracking-wider px-4 py-2 transition-all duration-300">
                Rejected
                <span
                    class="absolute -top-2 -right-3 bg-customOrange text-white text-xs rounded-full px-2 py-0.5 shadow-md">
                    {{ $rejectedApplications->count() }}
                </span>
            </button>
        </div>

        <!-- TAB CONTENT -->

        <!-- Pending -->
        @if($pendingApplications->count())
        <div x-show="tab === 'pending'" x-transition class="mt-12 space-y-6">
            @foreach ($pendingApplications as $application)
            <a href="/admin/application/{{ $application->id }}/view">
                <div
                    class="flex gap-6 justify-center items-center text-center mb-8 text-white cursor-pointer group text-xl sm:text-2xl">
                    <div class="flex items-center gap-2 font-semibold">
                        <span class="text-customOrange font-bold">|</span>
                        <span class="capitalize">{{ $application->user->name }}</span>
                    </div>
                    <div
                        class="flex items-center gap-1 font-medium transition-transform duration-300 group-hover:translate-x-1">
                        <span>Verify</span>
                        <span class="animate-pulse">&gt;</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        @endif

        <!-- Verified -->
        @if($verifiedApplications->count())
        <div x-show="tab === 'verified'" x-transition class="mt-12 space-y-6">
            @foreach ($verifiedApplications as $application)
            <a href="{{ route('admin.applications.verified.meals', $application->user->id) }}">
                <div
                    class="flex gap-6 justify-center items-center text-center mb-8 text-white cursor-pointer group text-xl sm:text-2xl">
                    <div class="flex items-center gap-2 font-semibold">
                        <span class="text-customOrange font-bold">|</span>
                        <span class="capitalize">{{ $application->user->name }}</span>
                    </div>
                    <div
                        class="flex items-center gap-1 font-medium transition-transform duration-300 group-hover:translate-x-1">
                        <span>View</span>
                        <span class="animate-pulse">&gt;</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        @endif

        <!-- Rejected -->
        @if($rejectedApplications->count())
        <div x-show="tab === 'rejected'" x-transition class="mt-12 space-y-6">

            @foreach ($rejectedApplications as $application)
            <div class="flex gap-6 justify-between items-center mb-8 text-white cursor-pointer group text-xl sm:text-2xl bg-zinc-900 p-4 rounded-lg"
                x-data="{ showRejectInput: false, rejectMessage: '' }">
                <a href="/admin/application/{{ $application->id }}/view"
                    class="flex items-center gap-2 font-semibold flex-grow">
                    <span class="text-customOrange font-bold">|</span>
                    <span class="capitalize">{{ $application->user->name }}</span>
                </a>

                <!-- Actions -->
                <div class="flex items-center gap-4">

                    <!-- Reject button toggles input -->
                    <button @click.prevent="showRejectInput = !showRejectInput"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-1 rounded transition" type="button">
                        Reject
                    </button>

                    <!-- Verify form -->
                    <form method="Get" action="{{ route('admin.rejected.verify', $application->id) }}">
                        @csrf
                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-1 rounded transition">
                            Verify
                        </button>
                    </form>

                    <!-- Unreject form -->
                    <form method="POST" action="{{ route('admin.applications.unreject', $application->id) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-1 rounded transition">
                            Unreject
                        </button>
                    </form>
                </div>

                <!-- Reject message input, shown only when Reject button clicked -->
                <div x-show="showRejectInput" class="w-full mt-4" @click.away="showRejectInput = false">
                    <form method="POST" action="{{ route('admin.rejectapplication', $application->id) }}">
                        @csrf
                        <input type="text" name="reason" placeholder="Enter rejection reason" x-model="rejectMessage"
                            required class="w-full px-3 py-2 rounded border border-gray-600 text-black" />
                        <button type="submit" class="mt-2 bg-red-700 hover:bg-red-800 text-white px-4 py-1 rounded">
                            Submit Reject
                        </button>
                    </form>
                </div>

            </div>
            @endforeach
        </div>
        @endif


    </div>



</body>

</html>

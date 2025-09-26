<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CoachConnect</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

</head>

<body class="bg-primary text-white px-8">
    <x-side-menu />

    <!-- Hero Section -->
    <section id="Block1" class="flex items-center justify-center mt-16 min-h-[500px]">
        <div
            class="bg-zinc-900 bg-opacity-80 border border-customOrange rounded-2xl shadow-xl px-8 py-12 sm:px-16 text-center w-full max-w-3xl animate-fade-in-up transition duration-1000 ease-out">
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 drop-shadow-xl tracking-wider">
                CoachConnect
            </h1>
            <p class="text-lg text-gray-300">Home > <span class="text-[#FFA500] font-semibold animate-pulse">About
                    Us</span></p>
        </div>
    </section>

    <!-- Divider -->
    <div class="my-16 border-t border-gray-600 w-full max-w-6xl mx-auto"></div>

    <!-- Certificates Carousel -->
    <section id="Block2" class="max-w-4xl mx-auto text-center">
        <h2 class="text-3xl sm:text-4xl font-bold mb-6 tracking-tight">Certificates</h2>

        @php $certificatesArray = $certificates->toArray(); @endphp

        <div x-data="{ certificates: @js($certificatesArray), current: 0 }"
            class="bg-neutral-900 p-8 rounded-3xl shadow-2xl border border-customOrange mx-auto">
            <div
                class="bg-white h-[25rem] w-96 rounded-2xl mb-6 shadow-inner overflow-hidden mx-auto flex items-center justify-center">
                <img :src="certificates[current].image_url" alt="" class="h-full w-full object-contain rounded-2xl">
            </div>

            <div class="space-y-2 text-base text-gray-200 leading-relaxed break-words">
                <p class="text-xl text-customOrange font-semibold" x-text="certificates[current].title"></p>
                <p x-text="certificates[current].description"></p>
            </div>

            <div class="flex justify-center mt-6 gap-4 text-2xl">
                <button @click="current = (current - 1 + certificates.length) % certificates.length"
                    class="w-10 h-10 rounded-full bg-orange-500 hover:bg-orange-600 flex items-center justify-center transition hover:scale-110 shadow-md">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button @click="current = (current + 1) % certificates.length"
                    class="w-10 h-10 rounded-full bg-orange-500 hover:bg-orange-600 flex items-center justify-center transition hover:scale-110 shadow-md">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- Divider -->
    <div class="my-16 border-t border-gray-600 w-full max-w-6xl mx-auto"></div>

    <!-- Divider -->
    <div class="my-16 border-t border-gray-600 w-full max-w-6xl mx-auto"></div>

    <!-- Statistics Section -->
    <section id="Block4"
        class="max-w-5xl mx-auto py-12 px-4 sm:px-8 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 text-center">
        <div
            class="bg-neutral-900 p-6 rounded-2xl shadow-xl border border-customOrange transform hover:scale-105 transition duration-300 ease-in-out">
            <h2 class="text-4xl font-bold text-customOrange count-up" data-target="{{$ClientRegistrationCount}}">
                {{$ClientRegistrationCount}}
            </h2>
            <p class="text-gray-300 mt-2">Happy Customer</p>
        </div>
        <div
            class="bg-neutral-900 p-6 rounded-2xl shadow-xl border border-customOrange transform hover:scale-105 transition duration-300 ease-in-out">
            <h2 class="text-4xl font-bold text-customOrange count-up" data-target="{{$ReviewsCount}}">
                {{$ReviewsCount}}
            </h2>
            <p class="text-gray-300 mt-2">Customers Reviews</p>
        </div>
        <div
            class="bg-neutral-900 p-6 rounded-2xl shadow-xl border border-customOrange transform hover:scale-105 transition duration-300 ease-in-out">
            <h2 class="text-4xl font-bold text-customOrange count-up" data-target="{{$certificatesCount}}">
                {{$certificatesCount}}
            </h2>
            <p class="text-gray-300 mt-2">Certificates</p>
        </div>
    </section>

    <!-- Count-Up Script -->
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const counters = document.querySelectorAll('.count-up');

        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const target = +el.getAttribute('data-target');
                    let count = 0;
                    const increment = Math.ceil(target / 60);

                    const update = () => {
                        count += increment;
                        if (count >= target) {
                            el.textContent = target.toLocaleString();
                        } else {
                            el.textContent = count.toLocaleString();
                            requestAnimationFrame(update);
                        }
                    };
                    update();
                    observer.unobserve(el);
                }
            });
        });

        counters.forEach(counter => observer.observe(counter));
    });
    </script>
    <x-footer />

</body>

</html>

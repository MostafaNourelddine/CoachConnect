<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body class="bg-primary">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-side-menu />

    <div id="Block1" class="flex items-center justify-center px-8 mt-16 relative min-h-[500px]">

        <div
            class="bg-zinc-900 bg-opacity-80 border border-customOrange rounded-2xl shadow-xl p-12 sm:p-16 w-full max-w-3xl text-center text-white animate-fade-in-up transition duration-1000 ease-out relative z-10">
            <h1 class="md:text-5xl text-3xl font-extrabold text-white mb-6 drop-shadow-xl tracking-wider">
                CoachConnect
            </h1>
            <span class="text-xl text-gray-300">
                Home > <span class="font-semibold animate-pulse text-[#FFA500]">Edit Application</span>
            </span>
        </div>
    </div>
    <!-- Divider -->
    <div class="my-16 border-t border-gray-600 w-full max-w-6xl mx-auto"></div>
    <div id="Block2" class="flex justify-center mt-10 px-4">
        <div class="bg-zinc-900 border border-customOrange rounded-xl shadow-2xl max-w-2xl w-full p-8 space-y-6">
            <!-- Header Section -->
            <div class="flex items-center space-x-4">
                <div
                    class="bg-customOrange text-zinc-900 rounded-full w-10 h-10 flex items-center justify-center shadow-md">

                </div>
                <h2 class="text-2xl font-extrabold text-customOrange tracking-wide drop-shadow-md">
                    Rejection Reason
                </h2>
            </div>

            <!-- Body Content -->
            <p class="text-lg text-gray-300 leading-relaxed border-l-4 border-customOrange pl-4">
                {{ $registrationData->rejection_reason ?? 'No reason provided.' }}
            </p>


        </div>

    </div>

    <div id="Block3">


        <form action="/application/editpage/update" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="text-center">
                <h2 class="text-3xl sm:text-4xl font-bold text-white mb-2 tracking-tight mt-24">Edit Data</h2>

            </div>
            <div class="text-center mt-16">
                <input type="text" placeholder="Enter your weight In Kg" name="weight_kg" required
                    class="  md:w-3/6 w-5/6  px-4 py-3 rounded-lg border bg-[#101010] text-white placeholder-gray-400 border-gray-600 hover:border-[#FFA500] focus:border-[#FFA500] focus:ring-0 transition-all duration-200 " />
            </div>
            <div class="text-center mt-8">
                <input type="text" placeholder="Enter your Height" name="height_cm" required
                    class="  md:w-3/6 w-5/6  px-4 py-3 rounded-lg border bg-[#101010] text-white placeholder-gray-400 border-gray-600 hover:border-[#FFA500] focus:border-[#FFA500] focus:ring-0 transition-all duration-200" />
            </div>

            <div class="text-center mt-8">
                <input type="text" placeholder="Enter your Gender" name="sex" required
                    class="  md:w-3/6 w-5/6  px-4 py-3 rounded-lg border bg-[#101010] text-white placeholder-gray-400 border-gray-600 hover:border-[#FFA500] focus:border-[#FFA500] focus:ring-0 transition-all duration-200" />
            </div>

            <div class="text-center mt-8">
                <input type="text" placeholder="Enter your Age" name="age" required
                    class="  md:w-3/6 w-5/6  px-4 py-3 rounded-lg border bg-[#101010] text-white placeholder-gray-400 border-gray-600 hover:border-[#FFA500] focus:border-[#FFA500] focus:ring-0 transition-all duration-200" />
            </div>
            <div class="text-center mt-16">
                <h2 class="text-2xl text-4xl font-bold text-white mb-2 tracking-tight">Your Image</h2>

            </div>
            <div class="text-center mt-8">
                <input type="file" placeholder="Enter your Image" name="user_image_url" required
                    class="md:w-3/6 w-5/6  px-4 py-3 rounded-lg border bg-[#101010] text-white placeholder-gray-400 border-gray-600 hover:border-[#FFA500] focus:border-[#FFA500] focus:ring-0 transition-all duration-200" />
            </div>

            <div class="text-center mt-16">
                <h2 class="text-2xl text-4xl font-bold text-white mb-2 tracking-tight">Payment Image</h2>

            </div>
            <div class="text-center mt-8">
                <input type="file" placeholder="Enter your Image" name="payment_proof_url" required
                    class="md:w-3/6 w-5/6  px-4 py-3 rounded-lg border bg-[#101010] text-white placeholder-gray-400 border-gray-600 hover:border-[#FFA500] focus:border-[#FFA500] focus:ring-0 transition-all duration-200" />
            </div>
            <div class="text-center mt-8 mb-10">
                <button type="submit"
                    class="relative inline-block px-6 py-3 font-semibold text-white rounded-lg bg-[#FFA500] shadow-lg transition-all duration-300 hover:shadow-orange-400/50 hover:-translate-y-1 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-[#FFA500] focus:ring-offset-2">
                    <!-- Glowing pulse effect -->
                    <span class="absolute inset-0 bg-[#FFA500] opacity-30 blur-md rounded-lg animate-pulse z-0"></span>

                    <!-- Button label -->
                    <span class="relative z-10 md:text-2xl">Submit</span>
                </button>

            </div>
        </form>
    </div>

</body>

</html>

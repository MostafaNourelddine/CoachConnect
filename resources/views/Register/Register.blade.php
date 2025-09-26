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

    <div id="Block1" class="flex items-center justify-center px-8 mt-16 relative min-h-[500px]">
        <div
            class="bg-zinc-900 bg-opacity-80 border border-customOrange rounded-2xl shadow-xl p-12 sm:p-16 w-full max-w-3xl text-center text-white animate-fade-in-up transition duration-1000 ease-out relative z-10">
            <h1 class="text-3xl md:text-5xl font-extrabold text-white mb-6 drop-shadow-xl tracking-wider">
                CoachConnect
            </h1>
            <span class="text-xl text-gray-300">
                Programs > Register > <span class="font-semibold animate-pulse text-[#FFA500]">
                    {{$program->title}}</span>
            </span>
        </div>
    </div>

    <div class="Block2">
        <form action="{{ route('program.register', ['id' => $program->id]) }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @if ($errors->any())
            <div class="bg-red-100 text-red-800 p-4 rounded mb-4">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            <div class="text-center">
                <h2 class="text-3xl sm:text-4xl font-bold text-white mb-2 tracking-tight">Required Data</h2>
            </div>

            <!-- Weight -->
            <div class="text-center mt-16">
                <input type="text" placeholder="Enter your weight In Kg" name="weight_kg" required
                    class="md:w-3/6 w-5/6 px-4 py-3 rounded-lg border bg-[#101010] text-white placeholder-gray-400 border-gray-600 hover:border-[#FFA500] focus:border-[#FFA500] focus:ring-0 transition-all duration-200" />
            </div>

            <!-- Height -->
            <div class="text-center mt-8">
                <input type="text" placeholder="Enter your Height" name="height_cm" required
                    class="md:w-3/6 w-5/6 px-4 py-3 rounded-lg border bg-[#101010] text-white placeholder-gray-400 border-gray-600 hover:border-[#FFA500] focus:border-[#FFA500] focus:ring-0 transition-all duration-200" />
            </div>

            <!-- Gender Dropdown -->
            <div class="text-center mt-8">
                <select name="sex" required
                    class="md:w-3/6 w-5/6 px-4 py-3 rounded-lg border bg-[#101010] text-white border-gray-600 hover:border-[#FFA500] focus:border-[#FFA500] focus:ring-0 transition-all duration-200">
                    <option value="" disabled selected>Select your Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>

            <!-- Age -->
            <div class="text-center mt-8">
                <input type="text" placeholder="Enter your Age" name="age" required
                    class="md:w-3/6 w-5/6 px-4 py-3 rounded-lg border bg-[#101010] text-white placeholder-gray-400 border-gray-600 hover:border-[#FFA500] focus:border-[#FFA500] focus:ring-0 transition-all duration-200" />
            </div>



            <!-- User Image -->
            <div class="text-center mt-8">
                <label for="user_image_url" class="block text-white mb-2">Enter your Body Image</label>

                <input type="file" placeholder="Enter your Image" name="user_image_url" required
                    class="md:w-3/6 w-5/6 px-4 py-3 rounded-lg border bg-[#101010] text-white border-gray-600 hover:border-[#FFA500] focus:border-[#FFA500] focus:ring-0 transition-all duration-200" />
            </div>

            <!-- Payment Section -->
            <div class="text-center mt-16">
                <h2 class="text-3xl sm:text-4xl font-bold text-white mb-2 tracking-tight">Payment Image</h2>
            </div>

            <!-- Payment Proof -->
            <div class="text-center mt-8">
                <input type="file" placeholder="Enter your Image" name="payment_proof_url" required
                    class="md:w-3/6 w-5/6 px-4 py-3 rounded-lg border bg-[#101010] text-white border-gray-600 hover:border-[#FFA500] focus:border-[#FFA500] focus:ring-0 transition-all duration-200" />
            </div>

            <!-- Submit Button -->
            <div class="text-center mt-8 mb-10">
                <button type="submit"
                    class="relative inline-block px-6 py-3 font-semibold text-white rounded-lg bg-[#FFA500] shadow-lg transition-all duration-300 hover:shadow-orange-400/50 hover:-translate-y-1 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-[#FFA500] focus:ring-offset-2">
                    <span class="absolute inset-0 bg-[#FFA500] opacity-30 blur-md rounded-lg animate-pulse z-0"></span>
                    <span class="relative z-10 md:text-2xl">Submit</span>
                </button>
            </div>
        </form>
    </div>

</body>

</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Expert</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-primary text-white min-h-screen flex items-center justify-center px-4 py-12">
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
    <div class="w-full max-w-3xl bg-primary border-2 border-customOrange p-8 rounded-2xl shadow-xl">
        <h1 class="text-4xl font-extrabold text-customOrange mb-8 text-center">Edit Expert</h1>
        <x-side-menu />

        <form action="{{ route('experts.update', $expert->id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label class="block mb-2 text-customOrange font-semibold">Name</label>
                    <input type="text" name="name" value="{{ $expert->name }}" required
                        class="w-full bg-primary text-white p-3 rounded border-2 border-customOrange focus:outline-none placeholder:text-orange-400" />
                </div>

                <!-- Sex -->
                <div>
                    <label class="block mb-2 text-customOrange font-semibold">Sex</label>
                    <input type="text" name="sex" value="{{ $expert->sex }}" required
                        class="w-full bg-primary text-white p-3 rounded border-2 border-customOrange focus:outline-none placeholder:text-orange-400" />
                </div>

                <!-- Age -->
                <div>
                    <label class="block mb-2 text-customOrange font-semibold">Age</label>
                    <input type="number" name="age" value="{{ $expert->age }}" required
                        class="w-full bg-primary text-white p-3 rounded border-2 border-customOrange focus:outline-none placeholder:text-orange-400" />
                </div>

                <!-- Phone Number -->
                <div>
                    <label class="block mb-2 text-customOrange font-semibold">Phone Number</label>
                    <input type="text" name="phone_number" value="{{ $expert->phone_number }}"
                        class="w-full bg-primary text-white p-3 rounded border-2 border-customOrange focus:outline-none placeholder:text-orange-400" />
                </div>

                <!-- Facebook -->
                <div>
                    <label class="block mb-2 text-customOrange font-semibold">Facebook Link</label>
                    <input type="url" name="facebook_link" value="{{ $expert->facebook_link }}"
                        class="w-full bg-primary text-white p-3 rounded border-2 border-customOrange focus:outline-none placeholder:text-orange-400" />
                </div>

                <!-- Instagram -->
                <div>
                    <label class="block mb-2 text-customOrange font-semibold">Instagram Link</label>
                    <input type="url" name="instagram_link" value="{{ $expert->instagram_link }}"
                        class="w-full bg-primary text-white p-3 rounded border-2 border-customOrange focus:outline-none placeholder:text-orange-400" />
                </div>

                <!-- WhatsApp -->
                <div>
                    <label class="block mb-2 text-customOrange font-semibold">WhatsApp Link</label>
                    <input type="url" name="whatsapp_link" value="{{ $expert->whatsapp_link }}"
                        class="w-full bg-primary text-white p-3 rounded border-2 border-customOrange focus:outline-none placeholder:text-orange-400" />
                </div>

                <!-- TikTok -->
                <div>
                    <label class="block mb-2 text-customOrange font-semibold">TikTok Link</label>
                    <input type="url" name="tiktok_link" value="{{ $expert->tiktok_link }}"
                        class="w-full bg-primary text-white p-3 rounded border-2 border-customOrange focus:outline-none placeholder:text-orange-400" />
                </div>
            </div>

            <!-- File Upload -->
            <div>
                <label class="block mb-2 text-customOrange font-semibold">Change Expert Image (optional)</label>
                <input type="file" name="expert_image_url"
                    class="w-full bg-primary text-white p-2 rounded border-2 border-customOrange file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-customOrange file:text-[#0F172A] hover:file:bg-orange-600 transition" />
            </div>
            <!-- Image Upload -->
            @if ($expert->expert_image_url)
            <div class="mb-4">
                <label class="block mb-2 text-customOrange font-semibold">Current Expert Image</label>
                <img src="{{ asset($expert->expert_image_url) }}" alt="Expert Image"
                    class="w-32 h-32 object-cover rounded-lg border border-customOrange">
            </div>
            @endif


            <div class="flex justify-center space-x-4 mt-6">
                <a href="{{ route('experts.index') }}"
                    class="px-6 py-2 border border-[#f7931e] rounded-md font-semibold hover:bg-[#f7931e] hover:text-black transition">
                    Cancel
                </a>
                <button type="submit"
                    class="px-6 py-2 bg-[#f7931e] text-black font-semibold rounded-md hover:bg-[#ffa94d] transition flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Save Changes
                </button>
            </div>


        </form>
    </div>
</body>

</html>

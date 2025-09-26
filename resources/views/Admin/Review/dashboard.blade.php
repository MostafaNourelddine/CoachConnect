<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Review Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-primary min-h-screen p-6 text-white font-sans">
    <x-side-menu />

    <h1 class="text-4xl font-bold mb-8 text-center">Review Dashboard</h1>

    <div class="grid grid-cols-3 gap-6 max-w-5xl mx-auto">

        <a href="{{ route('admin.review.list') }}"
            class="bg-customOrange hover:bg-orange-600 p-8 rounded-lg shadow-lg text-center transition">
            <h2 class="text-5xl font-extrabold">{{ $totalReviews }}</h2>
            <p class="mt-2 text-lg">Total Reviews</p>
        </a>

        <a href="{{ route('admin.review.list', ['filter' => 'verified']) }}"
            class="bg-green-600 hover:bg-green-700 p-8 rounded-lg shadow-lg text-center transition">
            <h2 class="text-5xl font-extrabold">{{ $verifiedReviews }}</h2>
            <p class="mt-2 text-lg">Verified Reviews</p>
        </a>

        <!-- Removed categories block as you don't have a categories table -->

    </div>

</body>

</html>

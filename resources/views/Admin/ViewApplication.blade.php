<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Client Profile Verification</title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-primary">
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
    <div id="Block2" x-data="{ showModal: false, modalImage: '' }"
        class="min-h-screen flex items-center justify-center p-6">
        <div
            class="bg-[#1a1a1a] text-white rounded-2xl shadow-2xl w-full max-w-3xl p-8 space-y-6 border border-customOrange/60 hover:border-customOrange transition duration-300">

            <h1 class="text-3xl font-bold text-customOrange border-b border-gray-700 pb-4">Client Profile</h1>

            <div class="grid sm:grid-cols-2 gap-6">
                <div class="flex flex-col space-y-1">
                    <span class="text-sm text-gray-400">Name</span>
                    <span class="text-xl font-semibold capitalize">{{ $application->user->name }}</span>
                </div>

                <div class="flex flex-col space-y-1">
                    <span class="text-sm text-gray-400">Email</span>
                    <span class="text-xl font-semibold">{{ $application->user->email }}</span>
                </div>

                <div class="flex flex-col space-y-1">
                    <span class="text-sm text-gray-400">Age</span>
                    <span class="text-xl font-semibold">{{ $application->age }}</span>
                </div>

                <div class="flex flex-col space-y-1">
                    <span class="text-sm text-gray-400">Weight</span>
                    <span class="text-xl font-semibold">{{ $application->weight_kg }} kg</span>
                </div>

                <div class="flex flex-col space-y-1">
                    <span class="text-sm text-gray-400">Height</span>
                    <span class="text-xl font-semibold">{{ $application->height_cm }} cm</span>
                </div>
                <div class="flex flex-col space-y-1">
                    <span class="text-sm text-gray-400">Program</span>
                    <span class="text-xl font-semibold">{{ $programName }} </span>
                </div>
            </div>

            <!-- Image Section -->
            <div class="grid sm:grid-cols-2 gap-6 pt-8">
                <!-- User Image -->
                <div>
                    <p class="text-sm text-gray-400 mb-2">User Image</p>
                    <img @click="showModal = true; modalImage = '{{ asset($application->user_image_url) }}'"
                        src="{{ asset($application->user_image_url) }}" alt="User Image"
                        class="rounded-xl cursor-pointer transition hover:scale-105 duration-300 shadow-lg" />
                </div>

                <!-- Payment Proof Image -->
                <div>
                    <p class="text-sm text-gray-400 mb-2">Payment Proof</p>
                    <img @click="showModal = true; modalImage = '{{ asset($application->payment_proof_url) }}'"
                        src="{{ asset($application->payment_proof_url) }}" alt="Payment Proof"
                        class="rounded-xl cursor-pointer transition hover:scale-105 duration-300 shadow-lg" />
                </div>

            </div>


        </div>

        <!-- Fullscreen Image Modal -->
        <div x-show="showModal" x-transition
            class="fixed inset-0 bg-black bg-opacity-80 z-50 flex items-center justify-center"
            @click.away="showModal = false">
            <img :src="modalImage" class="max-h-[90vh] max-w-[90vw] rounded-xl shadow-2xl" />
            <button @click="showModal = false" class="absolute top-6 right-6 text-white text-4xl">&times;</button>
        </div>
    </div>

    <!-- Reject & Verify Buttons -->
    <div x-data="{ showReject: false, showVerify: false }" class="mt-10 space-y-6">
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <!-- Reject Button -->
            <button @click="showReject = !showReject; showVerify = false"
                class="bg-customOrange text-white text-xl py-3 px-6 rounded-xl shadow-md transition duration-300">
                Reject
            </button>

            <!-- Verify Button -->
            <button @click="showVerify = !showVerify; showReject = false"
                class="bg-customOrange text-white text-xl py-3 px-6 rounded-xl shadow-md transition duration-300">
                Verify
            </button>
        </div>

        <!-- Reject Form -->
        <form x-show="showReject" x-transition method="POST" action="/admin/application/{{ $application->id }}/reject"
            class="bg-[#222] border border-customOrange p-6 rounded-xl shadow-lg max-w-2xl mx-auto space-y-4">
            @csrf
            <label class="block text-gray-300 text-sm">Reason for Rejection</label>
            <textarea name="reason" rows="4" required
                class="w-full p-4 bg-[#1a1a1a] text-white border border-customOrange rounded-lg resize-none focus:ring-2 outline-none"
                placeholder="Type your reason here..."></textarea>
            <button type="submit"
                class="w-full bg-customOrange text-white py-2 px-4 rounded-lg transition duration-300">
                Submit Rejection
            </button>
        </form>

        <!-- Verify Form -->
        <div x-show="showVerify">
            <form x-transition method="POST" action="/admin/application/{{ $application->id }}/meals" x-data="{
                meals: [],
                addMeal() {
                    this.meals.push({ name: '', options: [] });
                },
                removeMeal(index) {
                    this.meals.splice(index, 1);
                },
                addOption(mealIndex) {
                    this.meals[mealIndex].options.push({ description: '', proteins: '', calories: '', grams: '' });
                },
                removeOption(mealIndex, optionIndex) {
                    this.meals[mealIndex].options.splice(optionIndex, 1);
                }
            }"
                class="bg-[#222] border border-customOrange p-6 rounded-xl shadow-lg max-w-4xl mx-auto space-y-6 text-white">
                @csrf
                <!-- Hidden user_id -->
                <input type="hidden" name="user_id" value="{{ $application->user_id }}">

                <h2 class="text-2xl font-bold text-customOrange mb-4">Add Meals & Options</h2>

                <!-- Add Meal Button -->
                <button type="button" @click="addMeal"
                    class="bg-customOrange hover:bg-orange-600 text-white px-4 py-2 rounded-lg shadow transition duration-300">
                    + Add Meal
                </button>

                <!-- Meals Loop -->
                <template x-for="(meal, mealIndex) in meals" :key="mealIndex">
                    <div class="p-4 mt-4 border border-gray-600 rounded-lg bg-[#1a1a1a] animate-fade-in space-y-4">
                        <div class="flex justify-between items-center">
                            <h3 class="text-xl font-semibold">Meal <span x-text="mealIndex + 1"></span></h3>
                            <button type="button" @click="removeMeal(mealIndex)"
                                class="text-red-400 hover:text-red-600 text-sm transition">Remove Meal</button>
                        </div>

                        <input :name="'meals[' + mealIndex + '][name]'" type="text" required placeholder="Meal name..."
                            class="w-full p-3 bg-[#2a2a2a] border border-customOrange rounded-lg focus:ring outline-none" />

                        <!-- Add Option Button -->
                        <button type="button" @click="addOption(mealIndex)"
                            class="bg-gray-700 hover:bg-gray-600 text-white px-3 py-1 rounded transition text-sm">
                            + Add Option
                        </button>

                        <!-- Options Loop -->
                        <template x-for="(option, optionIndex) in meal.options" :key="optionIndex">
                            <div
                                class="mt-3 p-3 rounded-lg border border-gray-500 bg-[#2b2b2b] space-y-3 animate-fade-in-slow">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-semibold text-orange-300">Option <span
                                            x-text="optionIndex + 1"></span></span>
                                    <button type="button" @click="removeOption(mealIndex, optionIndex)"
                                        class="text-red-300 hover:text-red-500 text-xs transition">Remove
                                        Option</button>
                                </div>

                                <input :name="'meals[' + mealIndex + '][options][' + optionIndex + '][description]'"
                                    type="text" required placeholder="Recipe description..."
                                    class="w-full p-2 bg-[#1a1a1a] border border-customOrange rounded-lg text-sm" />

                                <div class="grid grid-cols-3 gap-3">
                                    <input :name="'meals[' + mealIndex + '][options][' + optionIndex + '][proteins]'"
                                        type="number" min="0" required placeholder="Proteins (g)"
                                        class="p-2 bg-[#1a1a1a] border border-customOrange rounded-lg text-sm" />
                                    <input :name="'meals[' + mealIndex + '][options][' + optionIndex + '][calories]'"
                                        type="number" min="0" required placeholder="Calories"
                                        class="p-2 bg-[#1a1a1a] border border-customOrange rounded-lg text-sm" />
                                    <input :name="'meals[' + mealIndex + '][options][' + optionIndex + '][grams]'"
                                        type="number" min="0" required placeholder="Grams"
                                        class="p-2 bg-[#1a1a1a] border border-customOrange rounded-lg text-sm" />
                                </div>
                            </div>
                        </template>
                    </div>
                </template>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full mt-6 bg-customOrange hover:bg-orange-600 text-white text-lg py-3 rounded-lg transition duration-300 shadow-lg">
                    Submit Meals
                </button>
            </form>

            @if ($errors->any())
            <div
                class="bg-red-800/60 border border-red-500 text-white p-4 rounded-xl shadow-md space-y-2 max-w-4xl mx-auto mt-6">
                <div class="flex items-center gap-2 text-red-300 font-semibold text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-400" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v2m0 4h.01M5.64 5.64l12.72 12.72M12 3a9 9 0 100 18 9 9 0 000-18z" />
                    </svg>
                    <span>There were some problems with your submission:</span>
                </div>
                <ul class="text-sm list-disc list-inside text-red-100 space-y-1">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Workout Moves Form -->
            <form x-data="{
    workoutDays: [],
    addDay() {
        this.workoutDays.push({ day_name: '', moves: [] });
    },
    removeDay(index) {
        this.workoutDays.splice(index, 1);
    },
    addMove(dayIndex) {
        this.workoutDays[dayIndex].moves.push({ name: '', sets: '', reps: '', video_url: '' });
    },
    removeMove(dayIndex, moveIndex) {
        this.workoutDays[dayIndex].moves.splice(moveIndex, 1);
    }
}" method="POST" action="/admin/application/{{ $application->id }}/workouts"
                class="bg-[#222] border border-customOrange p-6 rounded-xl shadow-lg max-w-4xl mx-auto space-y-6 text-white mt-10">
                @csrf

                <!-- Hidden registration_id -->
                <input type="hidden" name="registration_id" value="{{ $application->id }}">

                <h2 class="text-2xl font-bold text-customOrange mb-4">Assign Workout Plan</h2>

                <!-- Add Day Button -->
                <button type="button" @click="addDay"
                    class="bg-customOrange hover:bg-orange-600 text-white px-4 py-2 rounded-lg shadow transition duration-300">
                    + Add Workout Day
                </button>

                <!-- Days Loop -->
                <template x-for="(day, dayIndex) in workoutDays" :key="dayIndex">
                    <div class="p-4 mt-4 border border-gray-600 rounded-lg bg-[#1a1a1a] animate-fade-in space-y-4">
                        <div class="flex justify-between items-center">
                            <h3 class="text-xl font-semibold">Day <span x-text="dayIndex + 1"></span></h3>
                            <button type="button" @click="removeDay(dayIndex)"
                                class="text-red-400 hover:text-red-600 text-sm transition">Remove Day</button>
                        </div>

                        <input :name="'workouts[' + dayIndex + '][day_name]'" type="text" required
                            placeholder="e.g. Monday, Chest Day, etc."
                            class="w-full p-3 bg-[#2a2a2a] border border-customOrange rounded-lg focus:ring outline-none" />

                        <!-- Add Move Button -->
                        <button type="button" @click="addMove(dayIndex)"
                            class="bg-gray-700 hover:bg-gray-600 text-white px-3 py-1 rounded transition text-sm">
                            + Add Move
                        </button>

                        <!-- Moves Loop -->
                        <template x-for="(move, moveIndex) in day.moves" :key="moveIndex">
                            <div
                                class="mt-3 p-3 rounded-lg border border-gray-500 bg-[#2b2b2b] space-y-3 animate-fade-in-slow">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-semibold text-orange-300">Move <span
                                            x-text="moveIndex + 1"></span></span>
                                    <button type="button" @click="removeMove(dayIndex, moveIndex)"
                                        class="text-red-300 hover:text-red-500 text-xs transition">Remove Move</button>
                                </div>

                                <input :name="'workouts[' + dayIndex + '][moves][' + moveIndex + '][name]'" type="text"
                                    required placeholder="Exercise name..."
                                    class="w-full p-2 bg-[#1a1a1a] border border-customOrange rounded-lg text-sm" />

                                <div class="grid grid-cols-3 gap-3">
                                    <input :name="'workouts[' + dayIndex + '][moves][' + moveIndex + '][sets]'"
                                        type="number" min="0" required placeholder="Sets"
                                        class="p-2 bg-[#1a1a1a] border border-customOrange rounded-lg text-sm" />

                                    <input :name="'workouts[' + dayIndex + '][moves][' + moveIndex + '][reps]'"
                                        type="number" min="0" required placeholder="Reps"
                                        class="p-2 bg-[#1a1a1a] border border-customOrange rounded-lg text-sm" />

                                    <input :name="'workouts[' + dayIndex + '][moves][' + moveIndex + '][video_url]'"
                                        type="url" placeholder="Video URL (optional)"
                                        class="p-2 bg-[#1a1a1a] border border-customOrange rounded-lg text-sm" />
                                </div>
                            </div>
                        </template>
                    </div>
                </template>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full mt-6 bg-customOrange hover:bg-orange-600 text-white text-lg py-3 rounded-lg transition duration-300 shadow-lg">
                    Submit Workout Plan
                </button>
                <ul class="text-sm list-disc list-inside text-red-100 space-y-1">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </form>

        </div>

    </div>
    <div>a</div>
    <div>a</div>
    <div>a</div>
    <div>a</div>
    <div>a</div>
    <div>a</div>
    <div>a</div>
    <div>a</div>
    <div>a</div>
    <div>a</div>
    <div>a</div>
    <div>a</div>
    <div>a</div>
    <div>a</div>
    <div>a</div>
    <div>a</div>
    <div>a</div>
    <div>a</div>
    <div>a</div>
    <div>a</div>
    <div>a</div>
    <div>a</div>
    <div>a</div>
</body>

</html>

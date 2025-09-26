<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
@vite(['resources/css/app.css', 'resources/js/app.js'])

<body class="bg-primary px-8">
    <x-side-menu />

    <section id="Block1" class="flex items-center justify-center mt-16 min-h-[500px]">
        <div
            class="bg-zinc-900 bg-opacity-80 border border-customOrange rounded-2xl shadow-xl px-8 py-12 sm:px-16 text-center w-full max-w-3xl animate-fade-in-up transition duration-1000 ease-out">
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 drop-shadow-xl tracking-wider">
                CoachConnect
            </h1>
            <p class="text-lg text-gray-300">Home > <span class="text-[#FFA500] font-semibold animate-pulse">Bmi
                    Calculater</span></p>
        </div>
    </section>
    <!-- Divider -->
    <div class="my-16 border-t border-gray-600 w-full max-w-6xl mx-auto"></div>
    <div id="Block2">
        <div class="px-4 overflow-x-auto text-center">
            <h2 class="text-3xl sm:text-4xl font-bold mb-6 tracking-tight text-white">Bmi Calculater Chart</h2>
            <table
                class="table-auto w-full max-w-4xl mx-auto mt-8 text-white text-lg md:text-xl lg:text-2xl rounded-lg border border-white">
                <thead>
                    <tr class="border-b border-white">
                        <th class="px-4 py-2 text-left">BMI</th>
                        <th class="px-4 py-2 text-left">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b border-white">
                        <td class="px-4 py-2">Below 18.5</td>
                        <td class="px-4 py-2">Underweight</td>
                    </tr>
                    <tr class="border-b border-white">
                        <td class="px-4 py-2">18.5 - 24.9</td>
                        <td class="px-4 py-2">Healthy</td>
                    </tr>
                    <tr class="border-b border-white">
                        <td class="px-4 py-2">25.0 - 29.9</td>
                        <td class="px-4 py-2">Overweight</td>
                    </tr>
                    <tr class="border-b border-white">
                        <td class="px-4 py-2">30.0 and Above</td>
                        <td class="px-4 py-2">Obese</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
    <!-- Divider -->
    <div class="my-16 border-t border-gray-600 w-full max-w-6xl mx-auto"></div>
    <div id="Block3">
        <div class="text-center mt-16">
            <input type="text" placeholder="Enter your weight In Kg" name="weight_kg" id="weight" required
                class="  md:w-3/6 w-5/6  px-4 py-3 rounded-lg border bg-[#101010] text-white placeholder-gray-400 border-gray-600 hover:border-[#FFA500] focus:border-[#FFA500] focus:ring-0 transition-all duration-200 " />
        </div>
        <div class="text-center mt-8">
            <input type="text" placeholder="Enter your Height" name="height_cm" id="height" required
                class="  md:w-3/6 w-5/6  px-4 py-3 rounded-lg border bg-[#101010] text-white placeholder-gray-400 border-gray-600 hover:border-[#FFA500] focus:border-[#FFA500] focus:ring-0 transition-all duration-200" />
        </div>

        <div class="text-center mt-8">
            <select name="gender" id="gender" required
                class="md:w-3/6 w-5/6 px-4 py-3 rounded-lg border bg-[#101010] text-white placeholder-gray-400 border-gray-600 hover:border-[#FFA500] focus:border-[#FFA500] focus:ring-0 transition-all duration-200">
                <option value="" disabled selected>Select your Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>

        </div>

        <div class="text-center mt-8">
            <input type="text" placeholder="Enter your Age" name="age" id="genders" required
                class="  md:w-3/6 w-5/6  px-4 py-3 rounded-lg border bg-[#101010] text-white placeholder-gray-400 border-gray-600 hover:border-[#FFA500] focus:border-[#FFA500] focus:ring-0 transition-all duration-200" />
        </div>
        <div class="text-center mt-8 mb-10">
            <button type="submit" id="Button"
                class="relative inline-block px-6 py-3 font-semibold text-white rounded-lg bg-[#FFA500] shadow-lg transition-all duration-300 hover:shadow-orange-400/50 hover:-translate-y-1 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-[#FFA500] focus:ring-offset-2">
                <!-- Glowing pulse effect -->
                <span class="absolute inset-0 bg-[#FFA500] opacity-30 blur-md rounded-lg animate-pulse z-0"></span>

                <!-- Button label -->
                <span class="relative z-10 md:text-2xl">Calculate</span>
            </button>

        </div>

    </div>
    <script>
    const Button = document.getElementById('Button');
    Button.addEventListener('click', function() {
        // Get input values
        const weight = parseFloat(document.getElementById('weight').value);
        const height = parseFloat(document.getElementById('height').value);
        const gender = document.getElementById('gender').value;
        const age = document.getElementById('genders').value;

        // Check if all inputs are valid
        if (isNaN(weight) || isNaN(height) || !gender || !age) {
            alert("Please fill in all fields with valid values.");
            return;
        }

        // Ensure height is converted to meters (divided by 100 if entered in cm)
        const heightInMeters = height / 100;

        // BMI Formula: BMI = weight (kg) / (height (m) * height (m))
        const bmi = (weight / (heightInMeters * heightInMeters)).toFixed(1);
        let status = '';

        // Define BMI status
        if (bmi < 18.5) status = 'Underweight';
        else if (bmi >= 18.5 && bmi <= 24.9) status = 'Healthy';
        else if (bmi >= 25 && bmi <= 29.9) status = 'Overweight';
        else status = 'Obese';

        // Display BMI result in alert box
        const alertBox = document.getElementById('bmiAlert');
        document.getElementById('bmiAlertValue').textContent = bmi;
        document.getElementById('bmiAlertStatus').textContent = status;

        // Show the alert and make it visible
        alertBox.classList.remove('hidden');
        alertBox.classList.add('opacity-100');

        // Hide the alert after 5 seconds
        setTimeout(() => {
            alertBox.classList.add('hidden');
        }, 5000);
    });
    </script>



    <div id="bmiAlert"
        class="fixed top-6 right-6 z-50 hidden bg-[#FFA500] text-white text-lg font-semibold px-6 py-4 rounded-lg shadow-lg transition-opacity duration-300">
        BMI: <span id="bmiAlertValue">0.0</span> - <span id="bmiAlertStatus">Status</span>
    </div>
    <x-footer />

</body>

</html>

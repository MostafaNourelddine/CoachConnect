<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

<footer class="bg-primary text-white py-10 border-t border-zinc-700 mt-20">
    <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-10 text-center md:text-left">
        <!-- Logo + Description -->
        <div>
            <h2 class="text-2xl font-bold text-customOrange mb-2 tracking-wide">CoachConnect</h2>
            <p class="text-gray-400 text-sm">Empowering transformations through personalized programs and expert
                guidance.</p>
        </div>

        <!-- Quick Links -->
        <div>
            <h3 class="text-xl font-semibold mb-3 text-customOrange">Quick Links</h3>
            <ul class="space-y-2 text-sm text-gray-300">
                <li><a href="/" class="hover:text-white transition">Home</a></li>
                <li><a href="/programs" class="hover:text-white transition">Programs</a></li>
                <li><a href="/aboutus" class="hover:text-white transition">About Us</a></li>
                <li><a href="/contact" class="hover:text-white transition">Contact Us</a></li>
            </ul>
        </div>

        <!-- Contact / Socials -->
        <div>
            <h3 class="text-xl font-semibold mb-3 text-customOrange">Connect</h3>
            <ul class="space-y-2 text-sm text-gray-300">
                <li>Email: <a href="mailto:support@coachconnect.com"
                        class="hover:text-white transition">support@coachconnect.com</a></li>
                <li>Phone: <a href="tel:+1234567890" class="hover:text-white transition">+1 234 567 890</a></li>

            </ul>
        </div>
    </div>

    <div class="mt-10 text-center text-sm text-gray-500 border-t border-zinc-700 pt-6">
        &copy; {{ date('Y') }} CoachConnect. All rights reserved.
    </div>
</footer>

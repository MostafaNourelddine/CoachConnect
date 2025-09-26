<!-- Burger Menu Sidebar with Admin Dropdown -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<div x-data="{ open: false, openAdmin: false, openData: false, openMessages: false }" class="relative z-50">
    <!-- Toggle Button -->
    <button @click="open = !open"
        class="fixed top-4 left-4 z-50 px-3 py-2 bg-[#101010] rounded-md shadow-lg border border-customOrange text-customOrange text-xl focus:outline-none">
        <i :class="open ? 'fas fa-times' : 'fas fa-bars'"></i>
    </button>

    <!-- Overlay -->
    <div x-show="open" class="fixed inset-0 bg-black bg-opacity-50 z-40"></div>

    <!-- Sidebar -->
    <div x-show="open" @click.away="open = false"
        class="fixed inset-y-0 left-0 w-72 bg-[#101010] shadow-2xl transform transition-transform duration-300 ease-in-out z-50"
        :class="open ? 'translate-x-0' : '-translate-x-full'">
        <div class="p-6">
            <!-- Sidebar Title -->
            <h2 class="text-customOrange text-2xl font-bold mb-6">Menu</h2>

            <!-- Menu List -->
            <ul class="space-y-4 text-white text-lg">
                <li><a href="/" class="hover:text-customOrange transition">Home</a></li>
                <li><a href="/programs" class="hover:text-customOrange transition">Programs</a></li>
                <li><a href="/bmi" class="hover:text-customOrange transition">BMI Calculator</a></li>
                <li><a href="/aboutus" class="hover:text-customOrange transition">About</a></li>
                @cannot('view-admin-section')
                <li><a href="/clientdashboard" class="hover:text-customOrange transition">My Page</a></li> @endcannot
                <li><a href="/contactus" class="hover:text-customOrange transition">Contact</a></li>
                <li><a href="/profile" class="hover:text-customOrange transition flex items-center gap-2">My Profile</a>
                </li>
                </li>
                @cannot('view-admin-section')

                <li><a href="{{ route('client.messages') }}"
                        class="hover:text-customOrange transition flex items-center gap-2">My Messages</a></li>
                @endcannot
                @can('view-admin-section')
                <!-- Admin Section -->
                <li>
                    <div @click="openAdmin = !openAdmin"
                        class="cursor-pointer flex items-center justify-between text-customOrange font-semibold">
                        <span><i class="fas fa-user-shield mr-2"></i>Admin</span>
                        <i :class="openAdmin ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
                    </div>

                    <!-- Admin Submenu -->
                    <ul x-show="openAdmin" x-transition
                        class="ml-4 mt-2 space-y-2 text-customOrange text-base font-medium">

                        <li>
                            <a href="/admin/applications" class="hover:underline flex items-center gap-2">
                                <i class="fas fa-user-check"></i> Verify Users
                            </a>
                        </li>
                        <li>
                            <a href="/admin/dashboard" class="hover:underline flex items-center gap-2">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <nav class="space-y-2">
                            <!-- Other menu items -->



                            <!-- Other menu items -->
                        </nav>


                        <!-- Manage Data Dropdown -->
                        <li>
                            <div @click="openData = !openData"
                                class="cursor-pointer flex items-center justify-between mt-2 text-customOrange font-semibold">
                                <span><i class="fas fa-database mr-2"></i>Manage Data</span>
                                <i :class="openData ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
                            </div>
                            <ul x-show="openData" x-transition
                                class="ml-4 mt-2 space-y-2 text-orange-300 text-sm font-medium">
                                <li><a href="{{ route('certificates.index') }}"
                                        class="hover:underline flex items-center gap-2"><i
                                            class="fas fa-certificate"></i> Certificates</a></li>
                                <li><a href="{{ route('admin.review.index') }}"
                                        class="hover:underline flex items-center gap-2"><i class="fas fa-star"></i>
                                        Reviews</a></li>
                                <li><a href="{{ route('admin.meals.index') }}"
                                        class="hover:underline flex items-center gap-2"><i class="fas fa-utensils"></i>
                                        Meals</a></li>
                                <li><a href="{{ route('experts.index') }}"
                                        class="hover:underline flex items-center gap-2"><i class="fas fa-user-tie"></i>
                                        Experts</a></li>
                                <li><a href="{{ route('programs.index') }}"
                                        class="hover:underline flex items-center gap-2"><i class="fas fa-dumbbell"></i>
                                        Programs</a></li>
                            </ul>
                        </li>

                        <!-- Messages Dropdown -->
                        <li>
                            <div @click="openMessages = !openMessages"
                                class="cursor-pointer flex items-center justify-between mt-2 text-customOrange font-semibold">
                                <span><i class="fas fa-envelope mr-2"></i>Messages</span>
                                <i :class="openMessages ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
                            </div>
                            <ul x-show="openMessages" x-transition
                                class="ml-4 mt-2 space-y-2 text-orange-300 text-sm font-medium">
                                <li><a href="{{ route('admin.contacts.index') }}"
                                        class="hover:underline flex items-center gap-2"><i class="fas fa-inbox"></i> All
                                        Messages</a></li>
                                <li><a href="{{ route('admin.contacts.index', ['filter' => 'registered']) }}"
                                        class="hover:underline flex items-center gap-2"><i
                                            class="fas fa-user-check"></i> Registered</a></li>
                                <li><a href="{{ route('admin.contacts.index', ['filter' => 'unregistered']) }}"
                                        class="hover:underline flex items-center gap-2"><i
                                            class="fas fa-user-times"></i> Unregistered</a></li>
                            </ul>
                        </li>

                    </ul>
                </li>
                @endcan
            </ul>
        </div>
    </div>
</div>
